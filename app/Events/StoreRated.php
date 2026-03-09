<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Queue\SerializesModels;

class StoreRated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public string $storeId;
    public string $storeTitle;
    public int $userId;
    public int $rating;
    public ?string $comment;
    public float $averageRating;
    public string $ratedAt;

    public function __construct(string $storeId, string $storeTitle, int $userId, int $rating, ?string $comment = null, float $averageRating = 0.0)
    {
        $this->storeId = $storeId;
        $this->storeTitle = $storeTitle;
        $this->userId = $userId;
        $this->rating = $rating;
        $this->comment = $comment;
        $this->averageRating = $averageRating;
        $this->ratedAt = now()->toDateTimeString();
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('store.' . $this->storeId),
            new PrivateChannel('user.' . $this->userId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'store.rated';
    }
}
