<?php

namespace App\Auth;

use Illuminate\Contracts\Auth\UserProvider as UserProviderContract;
use Illuminate\Contracts\Auth\Authenticatable;

/**
 * JWT User Provider
 * Provides functions for users authenticated via JWT
 */
class JWTUserProvider implements UserProviderContract
{
    /**
     * Retrieve a user by their unique identifier
     * Not applicable for JWT authentication
     */
    public function retrieveById($identifier): ?Authenticatable
    {
        // JWT users are retrieved from the token, not from the database
        return null;
    }

    /**
     * Retrieve a user by their unique identifier and "remember me" token
     * Not applicable for JWT authentication
     */
    public function retrieveByToken($identifier, $token): ?Authenticatable
    {
        // JWT does not use remember tokens
        return null;
    }

    /**
     * Update the "remember me" token for the given user in storage
     * Not applicable for JWT authentication
     */
    public function updateRememberToken(Authenticatable $user, $token): void
    {
        // JWT does not use remember tokens
    }

    /**
     * Retrieve a user by the given credentials
     * Not applicable for JWT authentication
     */
    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        // JWT authentication is handled via middleware, not credentials
        return null;
    }

    /**
     * Validate a user against the given credentials
     * Not applicable for JWT authentication
     */
    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        // JWT authentication is handled via middleware, not credentials
        return false;
    }

    /**
     * Rehash the user's password if required
     * Not applicable for JWT authentication
     */
    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): void
    {
        // JWT does not use password hashing
    }
}
