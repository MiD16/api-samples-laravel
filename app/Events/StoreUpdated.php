<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Queue\SerializesModels;

class StoreUpdated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public string $storeId;
    public string $storeTitle;
    public array $changes;
    public ?string $updatedBy;

    public function __construct(string $storeId, string $storeTitle, array $changes, ?string $updatedBy = null)
    {
        $this->storeId = $storeId;
        $this->storeTitle = $storeTitle;
        $this->changes = $changes;
        $this->updatedBy = $updatedBy;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('store.' . $this->storeId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'store.updated';
    }
}
