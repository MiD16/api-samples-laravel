<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Store>
 */
class StoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lat = fake()->latitude();
        $lng = fake()->longitude();
        $user = \App\Models\User::factory()->create();

        return [
            'owner_id' => $user->id,
            'title' => fake()->company(),
            'desc' => fake()->sentence(10),
            'lat' => $lat,
            'lng' => $lng,
            'location' => \Illuminate\Support\Facades\DB::raw("ST_PointFromText('POINT($lat $lng)', 4326)"),
            'area' => fake()->city(),
            'street_name' => fake()->streetName(),
            'phone' => fake()->phoneNumber(),
            'details' => fake()->optional()->sentence(),
            'rating_avg' => 0,
            'rating_count' => 0,
        ];
    }
}
