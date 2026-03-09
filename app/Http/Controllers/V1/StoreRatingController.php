<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Services\V1\StoreRateService;
use App\Http\Requests\V1\StoreRate\CreateStoreRateRequest;
use App\Http\Requests\V1\StoreRate\UpdateStoreRateRequest;
use App\Events\StoreRated;
use App\Support\ApiResponse;
use App\Exceptions\Store\StoreNotFoundException;
use App\Exceptions\StoreRating\StoreRatingNotFoundException;
use App\Exceptions\StoreRating\StoreRatingAlreadyExistsException;
use App\Exceptions\JWT\JWTAuthenticationException;
use App\Attributes\RequirePermission;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StoreRatingController extends Controller
{
    protected StoreRateService $service;

    public function __construct(StoreRateService $service)
    {
        $this->service = $service;
    }

    /**
     * Display store ratings.
     */
    #[RequirePermission('store_ratings.view')]
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'store_id' => 'nullable|string|exists:stores,id',
            'rating' => 'nullable|integer|between:1,5',
            'user_id' => 'nullable|integer|exists:users,id',
            'per_page' => 'nullable|integer|min:1|max:100'
        ]);

        $perPage = $validated['per_page'] ?? 15;
        $filters = $request->only(['rating', 'user_id']);

        // Check if store_id is provided
        if (isset($validated['store_id'])) {
            // Store-specific request - proceed normally
            $ratings = $this->service->getStoreRatings($validated['store_id'], $filters, $perPage);
        } else {
            // No store_id provided - check if user has admin permissions
            if (!Auth::user()->hasPermission('*') && !Auth::user()->hasPermission('store_ratings.view_all')) {
                throw new JWTAuthenticationException('Admin access required to view all store ratings.');
            }

            // Admin request - get all ratings from all stores
            $ratings = $this->service->getAllRatings($filters, $perPage);
        }

        return ApiResponse::fromPaginator(
            $ratings,
            message: 'Store ratings retrieved successfully'
        )->toResponse();
    }

    /**
     * Rating details.
     */
    #[RequirePermission('store_ratings.view')]
    public function show(string $id): JsonResponse
    {
        try {
            $rating = $this->service->getRatingById($id);

            return ApiResponse::success(
                data: $rating->toArray(),
                message: 'Store rating retrieved successfully'
            )->toResponse();
        } catch (StoreRatingNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \Exception('Failed to retrieve store rating: ' . $e->getMessage());
        }
    }

    /**
     * Add new rating.
     */
    #[RequirePermission('store_ratings.create')]
    public function create(CreateStoreRateRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();

            // Check if user already rated this store
            $existingRating = $this->service->findByUserAndStore(Auth::id(), $validated['store_id']);
            if ($existingRating) {
                return ApiResponse::validationError([
                    'store_id' => ['You have already rated this store']
                ])->toResponse();
            }

            $data = array_merge($validated, ['user_id' => Auth::id()]);
            $rating = $this->service->createRating($data);

            // Calculate new average rating
            $newAverageRating = $this->service->calculateAverageRating($validated['store_id']);

            // Fire StoreRated event
            event(new StoreRated(
                $rating->store_id,
                $rating->store->title,
                $rating->user_id,
                $rating->rate,
                $rating->comment,
                $newAverageRating
            ));

            return ApiResponse::created(
                data: [
                    'rating' => $rating->load('user:id,name', 'store:id,title')->toArray(),
                    'new_average_rating' => round($newAverageRating, 2)
                ],
                message: 'Rating added successfully'
            )->toResponse();
        } catch (StoreNotFoundException | StoreRatingAlreadyExistsException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \Exception('Failed to add rating: ' . $e->getMessage());
        }
    }

    /**
     * Update rating.
     */
    #[RequirePermission('store_ratings.update')]
    public function update(UpdateStoreRateRequest $request, string $id): JsonResponse
    {
        try {
            $rating = $this->service->getRatingById($id);

            $oldRate = $rating->rate;
            $updatedRating = $this->service->updateRating($id, $request->validated());

            // Calculate new average rating
            $newAverageRating = $this->service->calculateAverageRating($rating->store_id);

            // Fire StoreRated event
            event(new StoreRated(
                $rating->store_id,
                $rating->store->title,
                $rating->user_id,
                $request->validated()['rate'],
                $request->validated()['comment'] ?? null,
                $newAverageRating
            ));

            return ApiResponse::success(
                data: [
                    'rating' => $updatedRating->toArray(),
                    'new_average_rating' => round($newAverageRating, 2)
                ],
                message: 'Rating updated successfully'
            )->toResponse();
        } catch (StoreRatingNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \Exception('Failed to update rating: ' . $e->getMessage());
        }
    }

    /**
     * Delete rating (soft delete).
     */
    #[RequirePermission('store_ratings.delete')]
    public function delete(string $id): JsonResponse
    {
        try {
            $rating = $this->service->getRatingById($id);

            $this->service->deleteRating($id);

            // Calculate new average rating
            $newAverageRating = $this->service->calculateAverageRating($rating->store_id);

            return ApiResponse::noContent(
                message: 'Rating deleted successfully'
            )->toResponse();
        } catch (StoreRatingNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \Exception('Failed to delete rating: ' . $e->getMessage());
        }
    }

    /**
     * Permanently delete rating.
     */
    #[RequirePermission('store_ratings.force_delete')]
    public function forceDelete(string $id): JsonResponse
    {
        try {
            $this->service->forceDeleteRating($id);

            return ApiResponse::success(
                message: 'Rating permanently deleted'
            )->toResponse();
        } catch (StoreRatingNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \Exception('Failed to permanently delete rating: ' . $e->getMessage());
        }
    }

    /**
     * Restore deleted rating.
     */
    #[RequirePermission('store_ratings.restore')]
    public function restore(string $id): JsonResponse
    {
        try {
            $rating = $this->service->restoreRating($id);

            return ApiResponse::success(
                data: $rating->toArray(),
                message: 'Rating restored successfully'
            )->toResponse();
        } catch (StoreRatingNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new \Exception('Failed to restore rating: ' . $e->getMessage());
        }
    }

    /**
     * Delete multiple ratings.
     */
    #[RequirePermission('store_ratings.delete')]
    public function deleteMany(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'required|string'
            ]);

            $ids = $request->input('ids');
            $result = $this->service->deleteManyRatings($ids);

            return ApiResponse::success(
                data: [
                    'deleted_count' => $result['deleted_count'],
                    'failed_count' => $result['failed_count'],
                    'deleted_ids' => $result['deleted_ids'],
                    'failed_ids' => $result['failed_ids']
                ],
                message: 'Ratings bulk delete operation completed'
            )->toResponse();
        } catch (\Exception $e) {
            throw new \Exception('Failed to delete ratings: ' . $e->getMessage());
        }
    }
}
