<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Queue\SerializesModels;

class StoreDeleted
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public string $storeId;
    public string $storeTitle;
    public ?string $deletedBy;
    public string $deletedAt;

    public function __construct(string $storeId, string $storeTitle, ?string $deletedBy = null)
    {
        $this->storeId = $storeId;
        $this->storeTitle = $storeTitle;
        $this->deletedBy = $deletedBy;
        $this->deletedAt = now()->toDateTimeString();
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('store.' . $this->storeId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'store.deleted';
    }
}
