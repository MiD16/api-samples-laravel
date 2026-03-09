<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Store\CreateStoreRequest;
use App\Http\Requests\V1\Store\UpdateStoreRequest;
use App\Services\V1\StoreService;
use App\Events\StoreCreated;
use App\Events\StoreUpdated;
use App\Events\StoreDeleted;
use App\Support\ApiResponse;
use App\Exceptions\Store\StoreNotFoundException;
use App\Exceptions\Server\InternalServerErrorException;
use App\Attributes\RequirePermission;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StoreController extends Controller
{
    protected StoreService $storeService;

    public function __construct(
        StoreService $storeService
    ) {
        $this->storeService = $storeService;
    }

    /**
     * Display a listing of stores with filtering and pagination.
     */
    #[RequirePermission('stores.view')]
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = $request->only(['status', 'city', 'category', 'search']);
            $perPage = $request->input('per_page', 15);

            $stores = $this->storeService->searchStores($filters, $perPage);

            return ApiResponse::fromPaginator($stores, message: 'Stores retrieved successfully')->toResponse();
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to retrieve stores: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified store.
     */
    #[RequirePermission('stores.view')]
    public function show(string $id): JsonResponse
    {
        try {
            $store = $this->storeService->findById($id);

            if (!$store) {
                throw new StoreNotFoundException();
            }

            return ApiResponse::success(data: $store->toArray(), message: 'Store retrieved successfully')->toResponse();
        } catch (StoreNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to retrieve store: ' . $e->getMessage());
        }
    }

    /**
     * Create a new store (with file uploads).
     */
    #[RequirePermission('stores.create')]
    public function store(CreateStoreRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            $store = $this->storeService->createStore($data);

            // Fire StoreCreated event
            event(new StoreCreated($store->id, $store->owner_id, $store->title));

            return ApiResponse::created(data: $store->toArray(), message: 'Store created successfully')->toResponse();
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to create store: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified store (with file uploads).
     */
    #[RequirePermission('stores.update')]
    public function update(UpdateStoreRequest $request, string $id): JsonResponse
    {
        try {
            $data = $request->validated();

            $updated = $this->storeService->updateStore($id, $data);

            if (!$updated) {
                throw new StoreNotFoundException();
            }

            $store = $this->storeService->findById($id);

            // Fire StoreUpdated event
            event(new StoreUpdated($store->id, $store->title, $data, Auth::id()));

            return ApiResponse::success(data: $store->toArray(), message: 'Store updated successfully')->toResponse();
        } catch (StoreNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to update store: ' . $e->getMessage());
        }
    }

    /**
     * Delete store (soft delete).
     */
    #[RequirePermission('stores.delete')]
    public function delete(string $id): JsonResponse
    {
        try {
            $deleted = $this->storeService->deleteStore($id);

            if (!$deleted) {
                throw new StoreNotFoundException();
            }

            // Get store info before deletion for event
            $store = $this->storeService->findById($id);
            if ($store) {
                // Fire StoreDeleted event
                event(new StoreDeleted($store->id, $store->title, Auth::id()));
            }

            return ApiResponse::noContent(message: 'Store deleted successfully')->toResponse();
        } catch (StoreNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to delete store: ' . $e->getMessage());
        }
    }


    /**
     * Advanced search in stores.
     */
    #[RequirePermission('stores.view')]
    public function search(Request $request): JsonResponse
    {
        try {
            $filters = $request->validate([
                'query' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:255',
                'category' => 'nullable|string|max:255',
                'is_active' => 'nullable|boolean',
                'is_verified' => 'nullable|boolean',
                'is_featured' => 'nullable|boolean',
                'min_rating' => 'nullable|numeric|between:0,5'
            ]);

            $stores = $this->storeService->searchStores($filters);

            return ApiResponse::fromPaginator(
                $stores,
                message: 'Search results retrieved successfully'
            )->toResponse();
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to search stores: ' . $e->getMessage());
        }
    }

    /**
     * Permanently delete store.
     */
    #[RequirePermission('stores.force_delete')]
    public function forceDelete(string $id): JsonResponse
    {
        try {
            $deleted = $this->storeService->forceDeleteStore($id);

            if (!$deleted) {
                throw new StoreNotFoundException();
            }

            return ApiResponse::success(message: 'Store permanently deleted')->toResponse();
        } catch (StoreNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to permanently delete store: ' . $e->getMessage());
        }
    }

    /**
     * Restore deleted store.
     */
    #[RequirePermission('stores.restore')]
    public function restore(string $id): JsonResponse
    {
        try {
            $restored = $this->storeService->restoreStore($id);

            if (!$restored) {
                throw new StoreNotFoundException();
            }

            return ApiResponse::success(message: 'Store restored successfully')->toResponse();
        } catch (StoreNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to restore store: ' . $e->getMessage());
        }
    }

    /**
     * Delete multiple stores.
     */
    #[RequirePermission('stores.delete')]
    public function deleteMany(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'ids' => 'required|array|min:1',
                'ids.*' => 'required|string'
            ]);

            $ids = $request->input('ids');
            $result = $this->storeService->deleteManyStores($ids);

            return ApiResponse::success(
                data: [
                    'deleted_count' => $result['deleted_count'],
                    'failed_count' => $result['failed_count'],
                    'deleted_ids' => $result['deleted_ids'],
                    'failed_ids' => $result['failed_ids']
                ],
                message: 'Stores bulk delete operation completed'
            )->toResponse();
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to delete stores: ' . $e->getMessage());
        }
    }

    /**
     * Get total stores count.
     */
    public function getStoresCount(): JsonResponse
    {
        $count = $this->storeService->getStoresCount();

        return ApiResponse::success(data: $count)->toResponse();
    }

    /**
     * Get stores by city.
     */
    public function getStoresByCity(string $city): JsonResponse
    {
        $stores = $this->storeService->getStoresByCity($city);

        return ApiResponse::fromPaginator($stores, message: 'Stores by city retrieved successfully')->toResponse();
    }

    /**
     * Get nearby stores.
     */
    public function getNearbyStores(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'lat' => 'required|numeric|between:-90,90',
                'lng' => 'required|numeric|between:-180,180',
                'radius' => 'nullable|numeric|min:0.1|max:100'
            ]);

            $lat = (float) $request->lat;
            $lng = (float) $request->lng;
            $radius = (float) ($request->radius ?? 10);

            $stores = $this->storeService->getNearbyStores($lat, $lng, $radius);

            return ApiResponse::fromPaginator($stores, message: 'Nearby stores retrieved successfully')->toResponse();
        } catch (\Exception $e) {
            throw new InternalServerErrorException('Failed to retrieve nearby stores: ' . $e->getMessage());
        }
    }
}
