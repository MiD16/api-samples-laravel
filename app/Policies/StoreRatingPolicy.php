<?php

namespace App\Policies;

use App\Models\StoreRating;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Auth;

class StoreRatingPolicy
{
    /**
     * Determine whether the user can view any store ratings.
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
     * Determine whether the user can view the store rating.
     */
    public function view(?StoreRating $storeRating): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Store owner can view ratings for their own store
        if ($storeRating && $user->ownsStore($storeRating->store_id)) {
            return Response::allow();
        }

        // Users with store_ratings.view permission can view any store rating
        if ($user->hasPermission('store_ratings.view')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to view this store rating.');
    }

    /**
     * Determine whether the user can create store ratings.
     */
    public function create(): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Users with store_ratings.create permission can create store ratings
        if ($user->hasPermission('store_ratings.create')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to create store ratings.');
    }

    /**
     * Determine whether the user can update the store rating.
     */
    public function update(?StoreRating $storeRating): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Store owner can update ratings for their own store
        if ($storeRating && $user->ownsStore($storeRating->store_id)) {
            return Response::allow();
        }

        // Users with store_ratings.update permission can update any store rating
        if ($user->hasPermission('store_ratings.update')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to update this store rating.');
    }

    /**
     * Determine whether the user can delete the store rating.
     */
    public function delete(?StoreRating $storeRating): Response
    {
        $user = Auth::user();

        if (!$user) {
            return Response::deny('Authentication required.');
        }


        // Store owner can delete ratings for their own store
        if ($storeRating && $user->ownsStore($storeRating->store_id)) {
            return Response::allow();
        }

        // Users with store_ratings.delete permission can delete any store rating
        if ($user->hasPermission('store_ratings.delete')) {
            return Response::allow();
        }

        return Response::deny('Unauthorized to delete this store rating.');
    }
}
