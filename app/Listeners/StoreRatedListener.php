<?php

namespace App\Listeners;

use App\Events\StoreRated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class StoreRatedListener implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(StoreRated $event): void
    {
        // Handle the event
    }
}
