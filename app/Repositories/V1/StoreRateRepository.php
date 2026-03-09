<?php

namespace App\Repositories\V1;

use App\Models\StoreRating;
use App\Models\Store;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class StoreRateRepository
{
    /**
     * StoreRateRepository constructor.
     */
    public function __construct()
    {
        // Constructor implementation
    }

    /**
     * Get all ratings for a store with optional filters and pagination.
     */
    public function getStoreRatings(string $storeId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = StoreRating::with('user:id,name')
            ->where('store_id', $storeId);

        // Apply filters
        if (isset($filters['rating'])) {
            $query->where('rate', $filters['rating']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Find rating by ID with relationships.
     */
    public function findById(string $id): ?StoreRating
    {
        return StoreRating::with(['user:id,name', 'store:id,title'])->find($id);
    }

    /**
     * Check if user has already rated a store.
     */
    public function findByUserAndStore(string $userId, string $storeId): ?StoreRating
    {
        return StoreRating::where('store_id', $storeId)
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Create a new rating.
     */
    public function create(array $data): StoreRating
    {
        return StoreRating::create($data);
    }

    /**
     * Update an existing rating.
     */
    public function update(string $id, array $data): bool
    {
        $rating = StoreRating::find($id);

        if (!$rating) {
            return false;
        }

        return $rating->update($data);
    }

    /**
     * Soft delete a rating.
     */
    public function delete(string $id): bool
    {
        $rating = StoreRating::find($id);

        if (!$rating) {
            return false;
        }

        return $rating->delete();
    }

    /**
     * Find rating with trashed (for force delete/restore operations).
     */
    public function findWithTrashed(string $id): ?StoreRating
    {
        return StoreRating::withTrashed()->find($id);
    }

    /**
     * Find only trashed ratings.
     */
    public function findOnlyTrashed(string $id): ?StoreRating
    {
        return StoreRating::onlyTrashed()->find($id);
    }

    /**
     * Permanently delete a rating.
     */
    public function forceDelete(string $id): bool
    {
        $rating = StoreRating::withTrashed()->find($id);

        if (!$rating) {
            return false;
        }

        return $rating->forceDelete();
    }

    /**
     * Restore a soft deleted rating.
     */
    public function restore(string $id): bool
    {
        $rating = StoreRating::onlyTrashed()->find($id);

        if (!$rating) {
            return false;
        }

        return $rating->restore();
    }

    /**
     * Calculate average rating for a store.
     */
    public function calculateAverageRating(string $storeId): float
    {
        return StoreRating::where('store_id', $storeId)->avg('rate') ?? 0.0;
    }

    /**
     * Get rating statistics for a store.
     */
    public function getRatingStats(string $storeId): array
    {
        $ratings = StoreRating::where('store_id', $storeId);

        return [
            'total_ratings' => $ratings->count(),
            'average_rating' => round($ratings->avg('rate') ?? 0.0, 2),
            'rating_distribution' => $ratings->selectRaw('rate, COUNT(*) as count')
                ->groupBy('rate')
                ->orderBy('rate')
                ->pluck('count', 'rate')
                ->toArray(),
        ];
    }

    /**
     * Get ratings by user.
     */
    public function getUserRatings(string $userId, int $perPage = 15): LengthAwarePaginator
    {
        return StoreRating::with('store:id,title')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get recent ratings for a store.
     */
    public function getRecentRatings(string $storeId, int $limit = 10): Collection
    {
        return StoreRating::with('user:id,name')
            ->where('store_id', $storeId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top-rated stores.
     */
    public function getTopRatedStores(int $limit = 10): Collection
    {
        return Store::withAvgRating()
            ->orderBy('average_rating', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Check if rating exists.
     */
    public function exists(string $id): bool
    {
        return StoreRating::where('id', $id)->exists();
    }

    /**
     * Count ratings for a store.
     */
    public function countByStore(string $storeId): int
    {
        return StoreRating::where('store_id', $storeId)->count();
    }

    /**
     * Get ratings by rating value (1-5 stars).
     */
    public function getByRatingValue(string $storeId, int $rating, int $perPage = 15): LengthAwarePaginator
    {
        return StoreRating::with('user:id,name')
            ->where('store_id', $storeId)
            ->where('rate', $rating)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get all ratings from all stores with optional filters and pagination (admin only).
     */
    public function getAllRatings(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = StoreRating::with(['user:id,name,email', 'store:id,title']);

        // Apply filters
        if (isset($filters['rating'])) {
            $query->where('rate', $filters['rating']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }
}
