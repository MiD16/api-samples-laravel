<?php

namespace App\Policies;

use App\Models\Store;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class StorePolicy
{
    /**
     * Determine whether the user can view any stores.
     */
    public function viewAny(): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }

        return Response::allow();
    }

    /**
     * Determine whether the user can view the store.
     */
    public function view(?Store $store): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Store owner can view their own store
        if ($store && $user->ownsStore($store->id)) {
            return Response::allow();
        }

        // Users with stores.view permission can view any store
        if ($user->hasPermission('stores.view')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to view this store.');
    }

    /**
     * Determine whether the user can create stores.
     */
    public function create(): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Users with stores.create permission can create stores
        if ($user->hasPermission('stores.create')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to create stores.');
    }

    /**
     * Determine whether the user can update the store.
     */
    public function update(?Store $store): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Store owner can update their own store
        if ($store && $user->ownsStore($store->id)) {
            return Response::allow();
        }

        // Users with stores.update permission can update any store
        if ($user->hasPermission('stores.update')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to update this store.');
    }

    /**
     * Determine whether the user can delete the store.
     */
    public function delete(?Store $store): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Store owner can delete their own store
        if ($store && $user->ownsStore($store->id)) {
            return Response::allow();
        }

        // Users with stores.delete permission can delete any store
        if ($user->hasPermission('stores.delete')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to delete this store.');
    }

    /**
     * Determine whether the user can restore the store.
     */
    public function restore(?Store $store): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Store owner can restore their own store
        if ($store && $user->ownsStore($store->id)) {
            return Response::allow();
        }

        // Users with stores.restore permission can restore any store
        if ($user->hasPermission('stores.restore')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to restore this store.');
    }

    /**
     * Determine whether the user can force delete the store.
     */
    public function forceDelete(?Store $store): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Users with stores.force_delete permission can force delete
        if ($user->hasPermission('stores.force_delete')) {
            return Response::allow();
        }

        return Response::deny('Only administrators can force delete stores.');
    }

    /**
     * Determine whether the user can verify the store.
     */
    public function verify(?Store $store): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Users with stores.verify permission can verify stores
        if ($user->hasPermission('stores.verify')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to verify stores.');
    }

    /**
     * Determine whether the user can feature the store.
     */
    public function feature(?Store $store): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Users with stores.feature permission can feature stores
        if ($user->hasPermission('stores.feature')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to feature stores.');
    }
}
