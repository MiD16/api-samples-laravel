<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class StoreRating extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasUuids;

    protected $fillable = [
        'store_id',
        'user_id',
        'rate',
        'comment',
        'helpful_count',
    ];

    protected $casts = [
        'rate' => 'integer',
        'helpful_count' => 'integer',
    ];

    protected $attributes = [
        'helpful_count' => 0,
    ];

    public function store()
    {
        return $this->belongsTo(Store::class, 'store_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
