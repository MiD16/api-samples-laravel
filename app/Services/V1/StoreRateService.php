<?php

namespace App\Services\V1;

use App\Models\StoreRating;
use App\Models\Store;
use App\Repositories\V1\StoreRateRepository;
use App\Exceptions\Store\StoreNotFoundException;
use App\Exceptions\StoreRating\StoreRatingNotFoundException;
use App\Exceptions\StoreRating\StoreRatingAlreadyExistsException;
use App\Exceptions\Authentication\PermissionDeniedException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StoreRateService
{
    protected StoreRateRepository $repository;

    public function __construct(StoreRateRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Get all ratings for a store with optional filters and pagination.
     */
    public function getStoreRatings(string $storeId, array $filters = [], int $perPage = 15)
    {
        return $this->repository->getStoreRatings($storeId, $filters, $perPage);
    }

    /**
     * Get rating by ID with relationships.
     */
    public function getRatingById(string $id): StoreRating
    {
        $rating = $this->repository->findById($id);

        if (!$rating) {
            throw new StoreRatingNotFoundException();
        }

        return $rating;
    }

    /**
     * Check if user has already rated a store.
     */
    public function findByUserAndStore(string $userId, string $storeId): ?StoreRating
    {
        return $this->repository->findByUserAndStore($userId, $storeId);
    }

    /**
     * Create a new rating.
     */
    public function createRating(array $data): StoreRating
    {
        // Check if store exists
        $store = Store::find($data['store_id']);
        if (!$store) {
            throw new StoreNotFoundException();
        }

        // Check if user already rated this store
        $existingRating = $this->repository->findByUserAndStore($data['user_id'], $data['store_id']);
        if ($existingRating) {
            throw new StoreRatingAlreadyExistsException();
        }

        return $this->repository->create($data);
    }

    /**
     * Update an existing rating.
     */
    public function updateRating(string $id, array $data): StoreRating
    {
        $rating = $this->repository->findById($id);

        if (!$rating) {
            throw new StoreRatingNotFoundException();
        }

        $this->repository->update($id, $data);

        return $rating->fresh(['user', 'store']);
    }

    /**
     * Soft delete a rating.
     */
    public function deleteRating(string $id): bool
    {
        $rating = $this->repository->findById($id);

        if (!$rating) {
            throw new StoreRatingNotFoundException();
        }

        return $this->repository->delete($id);
    }

    /**
     * Permanently delete a rating.
     */
    public function forceDeleteRating(string $id): bool
    {
        $rating = $this->repository->findWithTrashed($id);

        if (!$rating) {
            throw new StoreRatingNotFoundException();
        }

        return $this->repository->forceDelete($id);
    }

    /**
     * Restore a soft deleted rating.
     */
    public function restoreRating(string $id): StoreRating
    {
        $rating = $this->repository->findWithTrashed($id);

        if (!$rating) {
            throw new StoreRatingNotFoundException();
        }

        $this->repository->restore($id);

        return $rating->fresh(['user', 'store']);
    }

    /**
     * Calculate average rating for a store.
     */
    public function calculateAverageRating(string $storeId): float
    {
        return $this->repository->calculateAverageRating($storeId);
    }

    /**
     * Get rating statistics for a store.
     */
    public function getRatingStats(string $storeId): array
    {
        return $this->repository->getRatingStats($storeId);
    }

    /**
     * Get ratings by user.
     */
    public function getUserRatings(string $userId, int $perPage = 15)
    {
        return $this->repository->getUserRatings($userId, $perPage);
    }

    /**
     * Get recent ratings for a store.
     */
    public function getRecentRatings(string $storeId, int $limit = 10)
    {
        return $this->repository->getRecentRatings($storeId, $limit);
    }

    /**
     * Get top-rated stores.
     */
    public function getTopRatedStores(int $limit = 10)
    {
        return $this->repository->getTopRatedStores($limit);
    }

    /**
     * Get ratings by rating value (1-5 stars).
     */
    public function getRatingsByValue(string $storeId, int $rating, int $perPage = 15)
    {
        return $this->repository->getByRatingValue($storeId, $rating, $perPage);
    }

    /**
     * Check if rating exists.
     */
    public function ratingExists(string $id): bool
    {
        return $this->repository->exists($id);
    }

    /**
     * Count ratings for a store.
     */
    public function countRatingsByStore(string $storeId): int
    {
        return $this->repository->countByStore($storeId);
    }

    /**
     * Get rating distribution for a store.
     */
    public function getRatingDistribution(string $storeId): array
    {
        $stats = $this->repository->getRatingStats($storeId);
        return $stats['rating_distribution'] ?? [];
    }

    /**
     * Get rating trend over time for a store.
     */
    public function getRatingTrend(string $storeId, int $days = 30): array
    {
        // This would typically involve date-based queries
        // For now, return recent ratings as a simple trend
        return $this->repository->getRecentRatings($storeId, $days)->toArray();
    }

    /**
     * Check if user has permission to manage rating.
     */
    protected function checkRatingPermission(StoreRating $rating): void
    {
    }

    /**
     * Get all ratings from all stores with optional filters and pagination (admin only).
     */
    public function getAllRatings(array $filters = [], int $perPage = 15)
    {
        return $this->repository->getAllRatings($filters, $perPage);
    }

    /**
     * Delete multiple ratings.
     */
    public function deleteManyRatings(array $ratingIds): array
    {
        $deletedCount = 0;
        $failedCount = 0;
        $deletedIds = [];
        $failedIds = [];

        foreach ($ratingIds as $ratingId) {
            try {
                $rating = $this->repository->findById($ratingId);
                if ($rating) {
                    if ($this->repository->delete($ratingId)) {
                        $deletedCount++;
                        $deletedIds[] = $ratingId;
                    } else {
                        $failedCount++;
                        $failedIds[] = $ratingId;
                    }
                } else {
                    $failedCount++;
                    $failedIds[] = $ratingId;
                }
            } catch (\Exception $e) {
                $failedCount++;
                $failedIds[] = $ratingId;
            }
        }

        return [
            'deleted_count' => $deletedCount,
            'failed_count' => $failedCount,
            'deleted_ids' => $deletedIds,
            'failed_ids' => $failedIds,
        ];
    }
}
