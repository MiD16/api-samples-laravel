<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\StoreController;
use App\Http\Controllers\V1\StoreRatingController;

Route::prefix('v1')->middleware(['jwt.auth', 'handle.permissions'])->group(function () {

    /*
    --------------------------------------------------------------------------
    | Store Routes
    --------------------------------------------------------------------------
    */
    Route::prefix('stores')->group(function () {

        // Authenticated store routes
        Route::get('/', [StoreController::class, 'index']);
        Route::get('/{id}', [StoreController::class, 'show']);
        Route::post('/', [StoreController::class, 'store']);
        Route::put('/{id}', [StoreController::class, 'update']);
        Route::delete('/{id}', [StoreController::class, 'delete']);
        Route::delete('/force-delete/{store_id}', [StoreController::class, 'forceDelete']);
        Route::get('/restore/{store_id}', [StoreController::class, 'restore']);
        Route::post('/delete-many', [StoreController::class, 'deleteMany']);

        // Advanced search and filter routes
        Route::get('/count', [StoreController::class, 'getStoresCount']);
        Route::get('/city/{city}', [StoreController::class, 'getStoresByCity']);
        Route::get('/nearby', [StoreController::class, 'getNearbyStores']);
        Route::get('/search', [StoreController::class, 'search']);
    });

    /*
    --------------------------------------------------------------------------
    | Store Rating Routes
    --------------------------------------------------------------------------
    */
    Route::prefix('store-ratings')->group(function () {

        // Authenticated store rating routes
        Route::get('/', [StoreRatingController::class, 'index']);
        Route::get('/{id}', [StoreRatingController::class, 'show']);
        Route::post('/', [StoreRatingController::class, 'create']);
        Route::put('/{id}', [StoreRatingController::class, 'update']);
        Route::delete('/{id}', [StoreRatingController::class, 'delete']);
        Route::delete('/force-delete/{store_rate_id}', [StoreRatingController::class, 'forceDelete']);
        Route::get('/restore/{store_rate_id}', [StoreRatingController::class, 'restore']);
        Route::post('/delete-many', [StoreRatingController::class, 'deleteMany']);
    });
});
