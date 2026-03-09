<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Store;
use App\Models\StoreRating;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreRatingTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_can_list_store_ratings()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        StoreRating::factory()->count(3)->create(['store_id' => $store->id]);

        $response = $this->getJson("/api/v1/store-ratings/?store_id={$store->id}");

        $response->assertStatus(200)
                ->assertJsonStructure(['data']);
    }

    #[Test]
    public function test_admin_can_list_all_store_ratings_without_store_id()
    {
        $user = $this->createAdminUser();

        // Create ratings for multiple stores
        $store1 = Store::factory()->create();
        $store2 = Store::factory()->create();
        StoreRating::factory()->count(2)->create(['store_id' => $store1->id]);
        StoreRating::factory()->count(3)->create(['store_id' => $store2->id]);

        $response = $this->getJson('/api/v1/store-ratings/');

        $response->assertStatus(200)
                ->assertJsonStructure(['data'])
                ->assertJsonCount(5, 'data'); // All ratings from all stores
    }

    #[Test]
    public function test_regular_user_cannot_list_all_store_ratings_without_store_id()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        StoreRating::factory()->count(3)->create(['store_id' => $store->id]);

        $response = $this->getJson('/api/v1/store-ratings/');

        $response->assertStatus(401)
                ->assertJson([
                    'success' => false,
                    'error' => [
                        'code' => 'JWT_AUTHENTICATION_FAILED',
                        'message' => 'Admin access required to view all store ratings.'
                    ]
                ]);
    }

    #[Test]
    public function test_can_show_store_rating()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        $rating = StoreRating::factory()->create(['store_id' => $store->id]);

        $response = $this->getJson("/api/v1/store-ratings/{$rating->id}");

        $response->assertStatus(200)
                ->assertJson(['data' => ['id' => $rating->id]]);
    }

    #[Test]
    public function test_can_create_store_rating()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create();

        $ratingData = [
            'store_id' => $store->id,
            'user_id' => $user['id'],
            'rate' => 5,
            'comment' => 'Excellent store!',
        ];

        $response = $this->postJson('/api/v1/store-ratings/', $ratingData);

        $response->assertStatus(201);
        $this->assertDatabaseHas('store_ratings', ['store_id' => $store->id, 'rate' => 5]);
    }

    #[Test]
    public function test_can_update_store_rating()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        $rating = StoreRating::factory()->create(['store_id' => $store->id, 'user_id' => $user['id']]);
        $this->refreshJwtUserWithStores($user['id']);

        $updateData = ['rate' => 4, 'comment' => 'Updated comment'];

        $response = $this->putJson("/api/v1/store-ratings/{$rating->id}", $updateData);

        $response->assertStatus(200);
        $this->assertDatabaseHas('store_ratings', ['id' => $rating->id, 'rate' => 4]);
    }

    #[Test]
    public function test_can_delete_store_rating()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        $rating = StoreRating::factory()->create(['store_id' => $store->id, 'user_id' => $user['id']]);
        $this->refreshJwtUserWithStores($user['id']);

        $response = $this->deleteJson("/api/v1/store-ratings/{$rating->id}");

        $response->assertStatus(204);
        $this->assertSoftDeleted('store_ratings', ['id' => $rating->id]);
    }

    #[Test]
    public function test_can_force_delete_store_rating()
    {
        $user = $this->createAdminUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        $rating = StoreRating::factory()->create(['store_id' => $store->id]);
        $rating->delete();

        $response = $this->deleteJson("/api/v1/store-ratings/force-delete/{$rating->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('store_ratings', ['id' => $rating->id]);
    }

    #[Test]
    public function test_can_restore_store_rating()
    {
        $user = $this->createAdminUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        $rating = StoreRating::factory()->create(['store_id' => $store->id]);
        $rating->delete();

        $response = $this->getJson("/api/v1/store-ratings/restore/{$rating->id}");

        $response->assertStatus(200);
        $this->assertDatabaseHas('store_ratings', ['id' => $rating->id, 'deleted_at' => null]);
    }
}
