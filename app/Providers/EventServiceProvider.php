<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Listeners\StoreCreatedListener;
use App\Listeners\StoreUpdatedListener;
use App\Listeners\StoreDeletedListener;
use App\Listeners\StoreRatedListener;
use App\Events\StoreCreated;
use App\Events\StoreUpdated;
use App\Events\StoreDeleted;
use App\Events\StoreRated;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        // Store Management Events
        StoreCreated::class => [
            StoreCreatedListener::class,
        ],
        StoreUpdated::class => [
            StoreUpdatedListener::class,
        ],
        StoreDeleted::class => [
            StoreDeletedListener::class,
        ],

        // Store Rating Events
        StoreRated::class => [
            StoreRatedListener::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        parent::boot();
    }
}
