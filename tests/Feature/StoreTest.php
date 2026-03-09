<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Store;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Foundation\Testing\RefreshDatabase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function test_can_list_stores()
    {
        $user = $this->createAuthenticatedUser();
        Store::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/stores/');
        $response->assertStatus(200)
                ->assertJsonStructure(['data' => [['id', 'title', 'desc']]]);
    }

    #[Test]
    public function test_can_show_store()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);

        $response = $this->getJson("/api/v1/stores/{$store->id}");

        $response->assertStatus(200)
                ->assertJson(['data' => ['id' => $store->id, 'title' => $store->title]]);
    }

    #[Test]
    public function test_can_create_store()
    {
        $user = $this->createAuthenticatedUser();
        $lat = fake()->latitude();
        $lng = fake()->longitude();
        $storeData = [
            'title' => 'Test Store',
            'desc' => 'Test Description',
            'owner_id' => $user['id'],
            'area' => 'Test Area',
            'street_name' => 'Test Street',
            'phone' => '1234567890',
            'location' => \Illuminate\Support\Facades\DB::raw("ST_PointFromText('POINT($lat $lng)', 4326)"),
            'details' => 'Test Details',
        ];

        $response = $this->postJson('/api/v1/stores/', $storeData);

        $response->assertStatus(201);
        $this->assertDatabaseHas('stores', ['title' => 'Test Store']);
    }

    #[Test]
    public function test_can_update_store()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);

        $updateData = ['title' => 'Updated Store title'];

        $response = $this->putJson("/api/v1/stores/{$store->id}", $updateData);

        $response->assertStatus(200);
        $this->assertDatabaseHas('stores', ['id' => $store->id, 'title' => 'Updated Store title']);
    }

    #[Test]
    public function test_can_delete_store()
    {
        $user = $this->createAdminUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);

        $response = $this->deleteJson("/api/v1/stores/{$store->id}");

        $response->assertStatus(204);
        $this->assertSoftDeleted('stores', ['id' => $store->id]);
    }

    #[Test]
    public function test_can_force_delete_store()
    {
        $admin = $this->createAdminUser();
        $store = Store::factory()->create(['owner_id' => $admin['id']]);
        $store->delete();

        $response = $this->deleteJson("/api/v1/stores/force-delete/{$store->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('stores', ['id' => $store->id]);
    }

    #[Test]
    public function test_can_restore_store()
    {
        $user = $this->createAuthenticatedUser();
        $store = Store::factory()->create(['owner_id' => $user['id']]);
        $store->delete();

        $response = $this->getJson("/api/v1/stores/restore/{$store->id}");

        $response->assertStatus(200);
        $this->assertDatabaseHas('stores', ['id' => $store->id, 'deleted_at' => null]);
    }
}
