<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Store extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasUuids;

    protected $fillable = [
        'owner_id',
        'title',
        'desc',
        'lat',
        'lng',
        'location',
        'area',
        'street_name',
        'phone',
        'details',
        'rating_avg',
        'rating_count',
    ];

    protected $hidden = [
        'location',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'rating_avg' => 'float',
        'rating_count' => 'integer',
    ];

    protected $attributes = [
        'rating_avg' => 0,
        'rating_count' => 0,
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function ratings()
    {
        return $this->hasMany(StoreRating::class);
    }
}
