<?php

namespace App\Listeners;

use App\Events\StoreCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class StoreCreatedListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(StoreCreated $event): void
    {
        // Handle the event
    }
}
