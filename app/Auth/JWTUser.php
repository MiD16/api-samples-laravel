<?php

namespace App\Auth;

use Illuminate\Contracts\Auth\Authenticatable;

/**
 * JWT User
 * Represents a user authenticated via JWT token
 */
class JWTUser implements Authenticatable
{
    /**
     * User attributes from JWT token
     */
    protected array $attributes;

    /**
     * Create a new JWT user instance
     *
     * @param array $attributes User attributes from token
     */
    public function __construct(array $attributes)
    {
        $this->attributes = $attributes;
    }

    /**
     * Get the unique identifier for the user
     */
    public function getAuthIdentifier(): string
    {
        return $this->attributes['id'] ?? '';
    }

    /**
     * Get the password for the user
     * Not applicable for JWT authentication
     */
    public function getAuthPassword(): string
    {
        return '';
    }

    /**
     * Get the token value for the "remember me" session
     * Not applicable for JWT authentication
     */
    public function getRememberToken(): ?string
    {
        return null;
    }

    /**
     * Set the token value for the "remember me" session
     * Not applicable for JWT authentication
     */
    public function setRememberToken($value): void
    {
        // Not applicable for JWT authentication
    }

    /**
     * Get the name of the unique identifier for the user
     */
    public function getAuthIdentifierName(): string
    {
        return 'id';
    }

    /**
     * Dynamic access to user attributes from JWT token
     */
    public function __get(string $key): mixed
    {
        return $this->attributes[$key] ?? null;
    }

    /**
     * Dynamic check if property exists
     */
    public function __isset(string $key): bool
    {
        return isset($this->attributes[$key]);
    }

    /**
     * Get all user attributes
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * Get a specific attribute value
     */
    public function getAttribute(string $key, mixed $default = null): mixed
    {
        return $this->attributes[$key] ?? $default;
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole(string $role): bool
    {
        $roles = $this->attributes['roles'] ?? [];
        return in_array($role, $roles);
    }

    /**
     * Check if user has any of the specified roles
     */
    public function hasAnyRole(array $roles): bool
    {
        $userRoles = $this->attributes['roles'] ?? [];
        return !empty(array_intersect($roles, $userRoles));
    }

    /**
     * Check if user has all of the specified roles
     */
    public function hasAllRoles(array $roles): bool
    {
        $userRoles = $this->attributes['roles'] ?? [];
        return empty(array_diff($roles, $userRoles));
    }

    /**
     * Check if user has a specific permission
     */
    public function hasPermission(string $permission): bool
    {
        $permissions = $this->attributes['permissions'] ?? [];
        return in_array($permission, $permissions);
    }

    /**
     * Check if user has any of the specified permissions
     */
    public function hasAnyPermission(array $permissions): bool
    {
        $userPermissions = $this->attributes['permissions'] ?? [];
        return !empty(array_intersect($permissions, $userPermissions));
    }

    /**
     * Check if user has all of the specified permissions
     */
    public function hasAllPermissions(array $permissions): bool
    {
        $userPermissions = $this->attributes['permissions'] ?? [];
        return empty(array_diff($permissions, $userPermissions));
    }

    /**
     * Get user's store IDs
     */
    public function getStoreIds(): array
    {
        return $this->attributes['store_ids'] ?? [];
    }

    /**
     * Check if user owns a specific store
     */
    public function ownsStore(string $storeId): bool
    {
        return in_array($storeId, $this->getStoreIds());
    }

    /**
     * Get the primary key for the user
     */
    public function getKey(): string
    {
        return $this->getAuthIdentifier();
    }

    /**
     * Get the name of the password attribute for the user
     * Not applicable for JWT authentication
     */
    public function getAuthPasswordName(): string
    {
        return 'password';
    }

    /**
     * Get the "remember me" token name
     * Not applicable for JWT authentication
     */
    public function getRememberTokenName(): string
    {
        return 'remember_token';
    }

    /**
     * Convert user to array
     */
    public function toArray(): array
    {
        return $this->attributes;
    }
}
