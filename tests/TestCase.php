<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;
    use WithFaker;

    /**
     * Setup the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Enable JWT bypass mode for testing
        config(['jwt.bypass' => true]);
    }

    /**
     * Create a JWT authenticated user for testing.
     */
    protected function createAuthenticatedUser(array $attributes = [])
    {
        $userAttributes = array_merge([
            'email' => $this->faker->email,
            'name' => $this->faker->name,
        ], $attributes);

        // Create and save user to database
        $user = \App\Models\User::factory()->create($userAttributes);

        // Get user's stores for JWT context
        // $userStores = \App\Models\Store::where('owner_id', $user->id)->get();
        // $storeIds = $userStores->pluck('id')->toArray();

        // Mock JWT authentication
        $this->withHeaders([
            'Authorization' => 'Bearer test-token',
        ]);

        // Create JWT user with proper permissions and store ownership
        $jwtUser = new \App\Auth\JWTUser([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'roles' => ['user'],
            'permissions' => \App\Services\PermissionService::getUserRolePermissions(),
            // 'store_ids' => $storeIds,
            'bypass_mode' => true
        ]);

        // Set the authenticated user
        $this->actingAs($jwtUser);

        $userAttributes['id'] = $user->id;

        return $userAttributes;
    }

    /**
     * Refresh JWT user with updated store ownership.
     */
    protected function refreshJwtUserWithStores($userId)
    {
        // Get user's stores for JWT context
        // $userStores = \App\Models\Store::where('owner_id', $userId)->get();
        // $storeIds = $userStores->pluck('id')->toArray();

        // Create updated JWT user
        $jwtUser = new \App\Auth\JWTUser([
            'id' => $userId,
            'email' => \App\Models\User::find($userId)->email,
            'name' => \App\Models\User::find($userId)->name,
            'roles' => ['user'],
            'permissions' => \App\Services\PermissionService::getUserRolePermissions(),
            // 'store_ids' => $storeIds,
            'bypass_mode' => true
        ]);

        // Update the authenticated user
        $this->actingAs($jwtUser);
    }

    /**
     * Create an admin user for testing.
     */
    protected function createAdminUser()
    {
        // Create user
        $user = \App\Models\User::factory()->create([
            'email' => $this->faker->email,
            'name' => $this->faker->name,
        ]);

        // Mock JWT authentication
        $this->withHeaders([
            'Authorization' => 'Bearer test-token',
        ]);

        // Create JWT user with admin permissions from config
        $adminPermissions = \App\Services\PermissionService::getAdminOnlyPermissions();
        $jwtUser = new \App\Auth\JWTUser([
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'roles' => ['admin'],
            'permissions' => array_merge(['*'], $adminPermissions), // All permissions plus admin-only ones
            'store_ids' => [],
            'bypass_mode' => true
        ]);

        // Set the authenticated user
        $this->actingAs($jwtUser);

        return [
            'id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
        ];
    }

    /**
     * Create a store owner user for testing.
     */
    protected function createStoreOwnerUser(array $storeIds = [])
    {
        return $this->createAuthenticatedUser([
            // 'roles' => ['store_owner'],
            // 'permissions' => ['store.create', 'store.update', 'store.delete'],
            // 'store_ids' => $storeIds,
        ]);
    }
}
