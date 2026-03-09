<?php

namespace App\Services\V1;

use App\Models\Store;
use App\Repositories\V1\StoreRepository;
use App\Events\StoreCreated;
use Illuminate\Support\Facades\Auth;

class StoreService
{
    protected StoreRepository $repository;

    public function __construct(StoreRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Store CRUD Operations
     */

    public function findById(string $id): ?Store
    {
        return $this->repository->findById($id);
    }

    public function createStore(array $data): Store
    {
        $data['owner_id'] = Auth::id();
        $data['slug'] = $this->generateUniqueSlug($data['title']);

        $store = $this->repository->create($data);

        event(new StoreCreated(
            $store->id,
            $store->owner_id,
            $store->title,
            $data['category'] ?? null
        ));

        return $store;
    }

    public function updateStore(string $storeId, array $data): bool
    {
        $store = $this->repository->findById($storeId);
        if (!$store) {
            return false;
        }

        $previousValues = $store->only(array_keys($data));

        if (isset($data['title']) && $data['title'] !== $store->title) {
            $data['slug'] = $this->generateUniqueSlug($data['title']);
        }

        $updated = $this->repository->update($storeId, $data);

        return $updated;
    }

    public function deleteStore(string $storeId): bool
    {
        $store = $this->repository->findById($storeId);
        if (!$store) {
            return false;
        }

        return $this->repository->delete($storeId);
    }

    /**
     * Search and Filtering
     */

    public function searchStores(array $filters = [], int $perPage = 10)
    {
        return $this->repository->advancedSearch($filters);
    }

    public function getStoresByCity(string $city, int $perPage = 10)
    {
        return $this->repository->findByCity($city);
    }

    public function getNearbyStores(float $lat, float $lng, int $radius = 10, int $perPage = 10)
    {
        return $this->repository->findNearby($lat, $lng, $radius);
    }

    /**
     * Reports and Statistics
     */
    public function getStoresCount(): array
    {
        $total = $this->repository->count();

        return [
            'total' => $total,
        ];
    }

    public function getStoreStatistics(string $storeId): ?array
    {
        $store = $this->repository->findById($storeId);
        if (!$store) {
            return null;
        }

        return [
            'ratings_count' => $store->ratings()->count(),
            'average_rating' => $store->rating_avg,
        ];
    }

    /**
     * Bulk Operations
     */
    public function deleteManyStores(array $storeIds): array
    {
        $deletedCount = 0;
        $failedCount = 0;
        $deletedIds = [];
        $failedIds = [];

        foreach ($storeIds as $storeId) {
            $store = $this->repository->findById($storeId);
            if ($store) {
                if ($this->repository->delete($storeId)) {
                    $deletedCount++;
                    $deletedIds[] = $storeId;
                } else {
                    $failedCount++;
                    $failedIds[] = $storeId;
                }
            } else {
                $failedCount++;
                $failedIds[] = $storeId;
            }
        }

        return [
            'deleted_count' => $deletedCount,
            'failed_count' => $failedCount,
            'deleted_ids' => $deletedIds,
            'failed_ids' => $failedIds,
        ];
    }

    public function forceDeleteStore(string $storeId): bool
    {
        $store = Store::withTrashed()->find($storeId);
        if (!$store) {
            return false;
        }

        return $store->forceDelete();
    }

    public function restoreStore(string $storeId): bool
    {
        $store = Store::withTrashed()->find($storeId);
        if (!$store) {
            return false;
        }

        return $store->restore();
    }

    /**
     * Helper Methods
     */
    protected function generateUniqueSlug(string $name): string
    {
        $slug = str()->slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (Store::where('title', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
