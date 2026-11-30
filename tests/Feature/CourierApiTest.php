<?php

namespace Tests\Feature;

use App\Enums\VehicleType;
use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_couriers_sorted_by_name_by_default(): void
    {
        Courier::factory()->create(['name' => 'Zainal Abidin']);
        Courier::factory()->create(['name' => 'Andi Wijaya']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->count(15)->create();

        $response = $this->getJson('/api/couriers?per_page=10');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'code',
                        'name',
                        'email',
                        'phone',
                        'level',
                        'vehicle_type',
                        'license_plate',
                        'area',
                        'is_active',
                        'registered_at',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.total', 18)
            ->assertJsonCount(10, 'data');

        $names = array_column($response->json('data'), 'name');
        $sortedNames = $names;
        sort($sortedNames, SORT_STRING);

        $this->assertSame($sortedNames, $names);
    }

    public function test_index_can_override_default_sort_by_registered_date(): void
    {
        $oldest = Courier::factory()->create([
            'name' => 'Charlie',
            'registered_at' => now()->subDays(10),
        ]);
        $newest = Courier::factory()->create([
            'name' => 'Alpha',
            'registered_at' => now()->subDay(),
        ]);
        $middle = Courier::factory()->create([
            'name' => 'Bravo',
            'registered_at' => now()->subDays(5),
        ]);

        // Default direction for registered_at is desc (newest first)
        $descResponse = $this->getJson('/api/couriers?sort=registered_at');
        $descResponse->assertOk();
        $this->assertSame(
            [$newest->id, $middle->id, $oldest->id],
            array_column($descResponse->json('data'), 'id')
        );

        // Explicit asc direction (oldest first)
        $ascResponse = $this->getJson('/api/couriers?sort=registered_at&direction=asc');
        $ascResponse->assertOk();
        $this->assertSame(
            [$oldest->id, $middle->id, $newest->id],
            array_column($ascResponse->json('data'), 'id')
        );
    }

    public function test_index_search_matches_multi_word_partial_name(): void
    {
        $target = Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->create(['name' => 'Agung Pratama']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $target->id)
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_index_filters_by_comma_separated_or_array_levels(): void
    {
        Courier::factory()->create(['name' => 'Level 1 Courier', 'level' => 1]);
        $level2 = Courier::factory()->create(['name' => 'Level 2 Courier', 'level' => 2]);
        $level3 = Courier::factory()->create(['name' => 'Level 3 Courier', 'level' => 3]);
        Courier::factory()->create(['name' => 'Level 4 Courier', 'level' => 4]);
        Courier::factory()->create(['name' => 'Level 5 Courier', 'level' => 5]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertOk()
            ->assertJsonCount(2, 'data');

        $ids = array_column($response->json('data'), 'id');
        $this->assertSame([$level2->id, $level3->id], $ids);

        $arrayResponse = $this->getJson('/api/couriers?level[]=2&level[]=3');
        $arrayResponse->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_index_rejects_invalid_level_filter_and_sort_parameters(): void
    {
        $this->getJson('/api/couriers?level=2,6')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['level.1']);

        $this->getJson('/api/couriers?sort=invalid_column')
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sort']);
    }

    public function test_show_returns_all_courier_data(): void
    {
        $courier = Courier::factory()->create([
            'code' => 'KUR-100001',
            'name' => 'Siti Rahmawati',
            'email' => 'siti@example.com',
            'phone' => '081298765432',
            'level' => 4,
            'vehicle_type' => VehicleType::Van,
            'license_plate' => 'B 9876 XYZ',
            'area' => 'Bandung',
            'is_active' => true,
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $courier->id)
            ->assertJsonPath('data.code', 'KUR-100001')
            ->assertJsonPath('data.name', 'Siti Rahmawati')
            ->assertJsonPath('data.email', 'siti@example.com')
            ->assertJsonPath('data.phone', '081298765432')
            ->assertJsonPath('data.level', 4)
            ->assertJsonPath('data.vehicle_type', 'van')
            ->assertJsonPath('data.license_plate', 'B 9876 XYZ')
            ->assertJsonPath('data.area', 'Bandung')
            ->assertJsonPath('data.is_active', true);
    }

    public function test_show_returns_404_when_courier_not_found(): void
    {
        $this->getJson('/api/couriers/999999')
            ->assertNotFound();
    }

    public function test_store_validates_input_and_persists_courier_to_database(): void
    {
        $this->postJson('/api/couriers', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'level', 'vehicle_type']);

        $this->postJson('/api/couriers', [
            'name' => 'A',
            'email' => 'not-an-email',
            'phone' => 'invalid!',
            'level' => 6,
            'vehicle_type' => 'helicopter',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'level', 'vehicle_type']);

        $payload = [
            'name' => 'Budiono Hadi Agung',
            'email' => 'budiono@example.com',
            'phone' => '081234567890',
            'level' => 3,
            'vehicle_type' => 'motorcycle',
            'license_plate' => 'B 1234 ABC',
            'area' => 'Jakarta Selatan',
            'is_active' => true,
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.name', 'Budiono Hadi Agung')
            ->assertJsonPath('data.level', 3);

        $this->assertNotEmpty($response->json('data.code'));

        $this->assertDatabaseHas('couriers', [
            'name' => 'Budiono Hadi Agung',
            'email' => 'budiono@example.com',
            'phone' => '081234567890',
            'level' => 3,
            'vehicle_type' => 'motorcycle',
            'license_plate' => 'B 1234 ABC',
            'area' => 'Jakarta Selatan',
            'is_active' => 1,
        ]);
    }

    public function test_store_rejects_duplicate_code_email_or_phone(): void
    {
        Courier::factory()->create([
            'code' => 'KUR-DUP001',
            'email' => 'dup@example.com',
            'phone' => '081111111111',
        ]);

        $this->postJson('/api/couriers', [
            'code' => 'KUR-DUP001',
            'name' => 'Another Courier',
            'email' => 'dup@example.com',
            'phone' => '081111111111',
            'level' => 2,
            'vehicle_type' => 'car',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['code', 'email', 'phone']);
    }

    public function test_update_validates_input_and_persists_changes_to_database(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'phone' => '081200000001',
            'level' => 1,
            'vehicle_type' => VehicleType::Motorcycle,
        ]);

        $other = Courier::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $this->patchJson("/api/couriers/{$courier->id}", [
            'email' => $other->email,
            'level' => 0,
            'vehicle_type' => 'spaceship',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'level', 'vehicle_type']);

        $response = $this->putJson("/api/couriers/{$courier->id}", [
            'name' => 'Updated Name',
            'email' => 'old@example.com',
            'phone' => '081200000001',
            'level' => 5,
            'vehicle_type' => 'pickup',
            'license_plate' => 'B 5555 DEF',
            'area' => 'Surabaya',
            'is_active' => false,
        ]);

        $response->assertOk()
            ->assertJsonPath('data.name', 'Updated Name')
            ->assertJsonPath('data.level', 5)
            ->assertJsonPath('data.vehicle_type', 'pickup')
            ->assertJsonPath('data.is_active', false);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Updated Name',
            'level' => 5,
            'vehicle_type' => 'pickup',
            'license_plate' => 'B 5555 DEF',
            'area' => 'Surabaya',
            'is_active' => 0,
        ]);
    }

    public function test_destroy_deletes_courier_from_database(): void
    {
        $courier = Courier::factory()->create();

        $this->deleteJson("/api/couriers/{$courier->id}")
            ->assertOk()
            ->assertJsonPath('message', 'Courier deleted successfully.');

        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }
}
