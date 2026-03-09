<?php

namespace App\Listeners;

use App\Events\StoreUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class StoreUpdatedListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(StoreUpdated $event): void
    {
        // Handle the event
    }
}
