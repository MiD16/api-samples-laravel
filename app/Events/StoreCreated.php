<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Queue\SerializesModels;

class StoreCreated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public string $storeId;
    public int $ownerId;
    public string $title;
    public string $createdAt;

    public function __construct(string $storeId, int $ownerId, string $title)
    {
        $this->storeId = $storeId;
        $this->ownerId = $ownerId;
        $this->title = $title;
        $this->createdAt = now()->toDateTimeString();
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('store.' . $this->storeId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'store.created';
    }
}
