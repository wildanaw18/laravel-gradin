<?php

namespace Tests\Unit;

use App\Enums\VehicleType;
use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class CourierModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_courier_casts_attributes_correctly(): void
    {
        $courier = Courier::factory()->create([
            'level' => '4',
            'vehicle_type' => 'van',
            'is_active' => 1,
            'registered_at' => '2026-01-15 10:00:00',
        ]);

        $this->assertIsInt($courier->level);
        $this->assertSame(4, $courier->level);
        $this->assertSame(VehicleType::Van, $courier->vehicle_type);
        $this->assertTrue($courier->is_active);
        $this->assertInstanceOf(Carbon::class, $courier->registered_at);
    }

    public function test_generate_unique_code_matches_expected_format(): void
    {
        $code = Courier::generateUniqueCode();

        $this->assertMatchesRegularExpression('/^KUR-[A-Z0-9]{6}$/', $code);
    }

    public function test_search_and_level_scopes_filter_results(): void
    {
        $match = Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'level' => 3,
        ]);
        Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'level' => 5,
        ]);
        Courier::factory()->create([
            'name' => 'Siti Aminah',
            'level' => 2,
        ]);

        $results = Courier::query()
            ->search('budi agung')
            ->filterByLevels([2, 3])
            ->get();

        $this->assertCount(1, $results);
        $this->assertSame($match->id, $results->first()->id);
    }
}
