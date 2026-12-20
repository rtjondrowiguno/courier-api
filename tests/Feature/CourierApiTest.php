<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_can_create_courier_and_persist_to_database(): void
    {
        $payload = [
            'code' => 'KUR-1001',
            'name' => 'Rizky Pratama',
            'phone' => '081234567890',
            'email' => 'rizky@example.com',
            'vehicle_type' => 'motor',
            'license_plate' => 'L 1234 AB',
            'level' => 3,
            'is_active' => true,
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.code', 'KUR-1001')
            ->assertJsonPath('data.name', 'Rizky Pratama')
            ->assertJsonPath('data.level', 3);

        $this->assertDatabaseHas('couriers', [
            'code' => 'KUR-1001',
            'name' => 'Rizky Pratama',
            'level' => 3,
        ]);
    }

    public function test_store_validates_required_fields_and_level_range(): void
    {
        $response = $this->postJson('/api/couriers', [
            'code' => '',
            'name' => '',
            'vehicle_type' => 'pesawat',
            'level' => 9,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['code', 'name', 'phone', 'vehicle_type', 'level']);
    }

    public function test_show_returns_all_courier_attributes(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-2001',
            'name' => 'Siti Aminah',
            'level' => 4,
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'code',
                    'name',
                    'phone',
                    'email',
                    'vehicle_type',
                    'license_plate',
                    'level',
                    'is_active',
                    'registered_at',
                    'created_at',
                    'updated_at',
                ],
            ])
            ->assertJsonPath('data.id', $courier->id)
            ->assertJsonPath('data.code', 'KUR-2001');
    }

    public function test_can_update_courier_and_persist_changes(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-3001',
            'name' => 'Nama Lama',
            'level' => 1,
        ]);

        $response = $this->putJson("/api/couriers/{$courier->id}", [
            'name' => 'Nama Baru',
            'level' => 5,
            'vehicle_type' => 'van',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Nama Baru')
            ->assertJsonPath('data.level', 5)
            ->assertJsonPath('data.vehicle_type', 'van');

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Nama Baru',
            'level' => 5,
            'vehicle_type' => 'van',
        ]);
    }

    public function test_can_delete_courier_and_remove_from_database(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertStatus(204);

        // Jika memakai SoftDeletes, pastikan record tidak muncul lagi di query aktif
        $this->assertSoftDeleted('couriers', [
            'id' => $courier->id,
        ]);
    }

    public function test_index_paginates_and_sorts_by_name_by_default(): void
    {
        Courier::factory()->create(['name' => 'Zaki', 'level' => 1]);
        Courier::factory()->create(['name' => 'Andi', 'level' => 1]);
        Courier::factory()->create(['name' => 'Budi', 'level' => 1]);

        $response = $this->getJson('/api/couriers?per_page=2');

        $response->assertStatus(200)
            ->assertJsonPath('per_page', 2)
            ->assertJsonPath('total', 3)
            ->assertJsonPath('data.0.name', 'Andi')
            ->assertJsonPath('data.1.name', 'Budi');
    }

    public function test_index_can_override_sort_by_registered_at(): void
    {
        $older = Courier::factory()->create([
            'name' => 'Zebra Kurir',
            'registered_at' => now()->subDays(10),
        ]);
        $newer = Courier::factory()->create([
            'name' => 'Alpha Kurir',
            'registered_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/couriers?sort=registered_at&direction=desc');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.id', $newer->id)
            ->assertJsonPath('data.1.id', $older->id);
    }

    public function test_index_search_matches_tokens_in_name(): void
    {
        $target = Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'level' => 3,
        ]);
        Courier::factory()->create([
            'name' => 'Budi Santoso',
            'level' => 3,
        ]);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id);
    }

    public function test_index_filters_by_levels_csv(): void
    {
        $lvl1 = Courier::factory()->create(['name' => 'Kurir L1', 'level' => 1]);
        $lvl2 = Courier::factory()->create(['name' => 'Kurir L2', 'level' => 2]);
        $lvl3 = Courier::factory()->create(['name' => 'Kurir L3', 'level' => 3]);
        $lvl5 = Courier::factory()->create(['name' => 'Kurir L5', 'level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $ids = collect($response->json('data'))->pluck('id')->all();

        $response->assertStatus(200);
        $this->assertContains($lvl2->id, $ids);
        $this->assertContains($lvl3->id, $ids);
        $this->assertNotContains($lvl1->id, $ids);
        $this->assertNotContains($lvl5->id, $ids);
    }
}
