<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

/**
 * Permission Service
 * Provides functions for checking user permissions and resource access
 */
class PermissionService
{
    /**
     * Check if user has permission for a specific operation
     */
    public static function hasPermission(string $permission, ?Request $request = null): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        // Check direct permission
        if ($user->hasPermission($permission)) {
            return true;
        }

        // Check wildcard permissions (*)
        if ($user->hasPermission('*')) {
            return true;
        }

        $resource = explode('.', $permission)[0] ?? '';
        if ($user->hasPermission($resource . '.*')) {
            return true;
        }

        // Check admin-only permissions
        if (in_array($permission, Config::get('permissions.admin_only', []))) {
            return false; // Non-admin users cannot access admin-only permissions
        }

        // Check owner permissions
        return static::checkOwnerPermission($user, $permission, $request);
    }

    /**
     * Check if user has owner-level permission for a specific resource
     */
    protected static function checkOwnerPermission($user, string $permission, ?Request $request = null): bool
    {
        $config = Config::get('permissions');

        // Get resource type from permission
        $resourceType = explode('.', $permission)[0] ?? '';
        $ownerPermissions = $config['owner_permissions'][$resourceType] ?? [];

        if (!in_array($permission, $ownerPermissions)) {
            return false;
        }

        // No request provided, cannot check ownership
        if (!$request) {
            return false;
        }

        return static::checkResourceOwnership($user, $resourceType, $permission, $request);
    }

    /**
     * Check resource-specific ownership logic
     */
    protected static function checkResourceOwnership($user, string $resourceType, string $permission, Request $request): bool
    {
        switch ($resourceType) {
            case 'stores':
                return static::checkStoreOwnership($user, $request);

            case 'store_ratings':
                return static::checkStoreRatingOwnership($user, $permission, $request);

            default:
                return false;
        }
    }

    /**
     * Check store ownership
     */
    protected static function checkStoreOwnership($user, Request $request): bool
    {
        $storeId = static::getStoreIdFromRequest($request);
        return $storeId ? $user->ownsStore($storeId) : false;
    }

    /**
     * Check store rating ownership
     */
    protected static function checkStoreRatingOwnership($user, string $permission, Request $request): bool
    {
        if ($permission === 'store_ratings.view') {
            $ratingId = $request->route('id');
            $rating = \App\Models\StoreRating::find($ratingId);
            return $rating ? $rating->user_id === $user->id : false;
        }

        $storeId = static::getStoreIdFromRequest($request);
        return $storeId ? $user->ownsStore($storeId) : false;
    }

    /**
     * Extract store ID from request
     */
    protected static function getStoreIdFromRequest(Request $request): ?string
    {
        // Try route parameters first
        if ($request->route('id')) {
            return $request->route('id');
        }

        if ($request->route('store_id')) {
            return $request->route('store_id');
        }

        // Try request body
        if ($request->input('store_id')) {
            return $request->input('store_id');
        }

        if ($request->input('id')) {
            return $request->input('id');
        }

        return null;
    }

    /**
     * Get user permissions based on their role
     */
    public static function getUserRolePermissions(): array
    {
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        // Check if user has admin role (by checking admin permissions)
        if ($user->hasPermission('*') || in_array('admin', $user->roles ?? [])) {
            $adminPermissions = Config::get('permissions.roles.admin.permissions', []);
            // If admin permissions are '*', return all available permissions
            if ($adminPermissions === '*') {
                return static::getAllPermissions();
            }
            return (array) $adminPermissions;
        }

        // Check if user is store owner (either has store_ids or owns stores in database)
        $isStoreOwner = false;
        if (isset($user->store_ids) && count($user->store_ids) > 0) {
            $isStoreOwner = true;
        } elseif (isset($user->id)) {
            // Check database for stores owned by this user
            $storeCount = \App\Models\Store::where('owner_id', $user->id)->count();
            $isStoreOwner = $storeCount > 0;
        }

        if ($isStoreOwner) {
            return Config::get('permissions.roles.store_owner.permissions', []);
        }

        // Default to authenticated user permissions
        return Config::get('permissions.roles.authenticated_user.permissions', []);
    }

    /**
     * Get all available permissions for reference
     */
    public static function getAllPermissions(): array
    {
        $config = Config::get('permissions');
        $allPermissions = [];

        foreach ($config['permissions'] as $resource => $permissions) {
            $allPermissions = array_merge($allPermissions, array_values($permissions));
        }

        return $allPermissions;
    }

    /**
     * Get admin-only permissions
     */
    public static function getAdminOnlyPermissions(): array
    {
        return Config::get('permissions.admin_only', []);
    }
}
