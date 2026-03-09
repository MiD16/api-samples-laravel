<?php

namespace App\Repositories\V1;

use App\Models\Store;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class StoreRepository
{
    public function all(): LengthAwarePaginator
    {
        return Store::with(['owner', 'ratings'])->paginate();
    }

    public function findById(string $id): ?Store
    {
        return Store::with(['owner', 'ratings'])->find($id);
    }

    public function findByOwner(int $ownerId): LengthAwarePaginator
    {
        return Store::where('owner_id', $ownerId)
            ->with(['owner', 'ratings'])
            ->paginate();
    }

    public function create(array $data): Store
    {
        // Extract lat/lng from location if it's a DB raw expression, or use defaults
        $lat = 0;
        $lng = 0;

        if (isset($data['location']) && $data['location'] instanceof \Illuminate\Database\Query\Expression) {
            // For now, we can't easily extract lat/lng from the expression, so use defaults
            // In a real application, you might want to parse the expression or pass lat/lng separately
            $lat = $data['lat'] ?? 0;
            $lng = $data['lng'] ?? 0;
        } else {
            $lat = $data['lat'] ?? 0;
            $lng = $data['lng'] ?? 0;
        }

        // Remove location from data to avoid SQL issues
        unset($data['location']);

        // Set a default location value to satisfy NOT NULL constraint
        $data['location'] = DB::raw("ST_GeomFromText('POINT($lng $lat)', 4326)");

        $store = new Store($data);
        $store->save();

        return $store->fresh();
    }

    public function update(string $id, array $data): bool
    {
        $store = $this->findById($id);
        if (!$store) {
            return false;
        }

        return $store->update($data);
    }

    public function delete(string $id): bool
    {
        $store = $this->findById($id);
        if (!$store) {
            return false;
        }

        return $store->delete();
    }

    public function forceDelete(string $id): bool
    {
        $store = Store::withTrashed()->find($id);
        if (!$store) {
            return false;
        }

        return $store->forceDelete();
    }

    public function restore(string $id): bool
    {
        $store = Store::withTrashed()->find($id);
        if (!$store) {
            return false;
        }

        return $store->restore();
    }

    public function count(): int
    {
        return Store::count();
    }

    public function findByCity(string $city): LengthAwarePaginator
    {
        return Store::where('area', 'like', "%{$city}%")
            ->orWhere('street_name', 'like', "%{$city}%")
            ->with(['owner', 'ratings'])
            ->paginate();
    }

    public function findNearby(float $lat, float $lng, float $radiusKm = 10): LengthAwarePaginator
    {
        // Implement nearby stores calculation using coordinates
        // First, create a bounding box to filter stores roughly within the radius
        // 1 degree of latitude ≈ 111 km, 1 degree of longitude ≈ 111 km * cos(latitude)
        $latDiff = $radiusKm / 111; // Approximate latitude difference
        $lngDiff = $radiusKm / (111 * cos(deg2rad($lat))); // Approximate longitude difference

        $stores = Store::whereRaw(
            "JSON_EXTRACT(coordinates, '$.lat') BETWEEN ? AND ?",
            [$lat - $latDiff, $lat + $latDiff]
        )
            ->whereRaw(
                "JSON_EXTRACT(coordinates, '$.lng') BETWEEN ? AND ?",
                [$lng - $lngDiff, $lng + $lngDiff]
            )
            ->whereNotNull('coordinates')
            ->whereRaw("JSON_EXTRACT(coordinates, '$.lat') IS NOT NULL")
            ->whereRaw("JSON_EXTRACT(coordinates, '$.lng') IS NOT NULL");

        // Then apply precise distance calculation on the filtered set
        $stores = $stores->selectRaw("
            *,
            (6371 * acos(cos(radians(?)) * cos(radians(JSON_UNQUOTE(JSON_EXTRACT(coordinates, '$.lat')))) * 
            cos(radians(JSON_UNQUOTE(JSON_EXTRACT(coordinates, '$.lng'))) - radians(?)) + 
            sin(radians(?)) * sin(radians(JSON_UNQUOTE(JSON_EXTRACT(coordinates, '$.lat')))))
        ) as distance", [$lat, $lng, $lat])
            ->having('distance', '<=', $radiusKm)
            ->orderBy('distance')
            ->with(['owner', 'ratings'])
            ->paginate();

        return $stores;
    }

    public function advancedSearch(array $filters): LengthAwarePaginator
    {
        $query = Store::with(['owner', 'ratings']);

        if (isset($filters['query'])) {
            $searchTerm = $filters['query'];
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('desc', 'like', "%{$searchTerm}%")
                  ->orWhere('area', 'like', "%{$searchTerm}%")
                  ->orWhere('street_name', 'like', "%{$searchTerm}%");
            });
        }

        if (isset($filters['city'])) {
            $query->where('area', 'like', "%{$filters['city']}%");
        }

        if (isset($filters['category'])) {
            $query->whereHas('filters', function ($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['category']}%");
            });
        }

        if (isset($filters['min_rating'])) {
            $query->where('rating_avg', '>=', $filters['min_rating']);
        }

        return $query->paginate();
    }
}
