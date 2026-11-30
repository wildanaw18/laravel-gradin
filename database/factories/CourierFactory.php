<?php

namespace Database\Factories;

use App\Enums\VehicleType;
use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Courier>
 */
class CourierFactory extends Factory
{
    protected $model = Courier::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vehicleType = $this->faker->randomElement(VehicleType::cases());

        return [
            'code' => 'KUR-'.strtoupper($this->faker->unique()->bothify('??####')),
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->unique()->numerify('08##########'),
            'level' => $this->faker->numberBetween(Courier::MIN_LEVEL, Courier::MAX_LEVEL),
            'vehicle_type' => $vehicleType,
            'license_plate' => $vehicleType === VehicleType::Bicycle
                ? null
                : strtoupper($this->faker->bothify('B #### ???')),
            'area' => $this->faker->randomElement([
                'Jakarta Selatan',
                'Jakarta Pusat',
                'Jakarta Barat',
                'Bandung',
                'Surabaya',
                'Yogyakarta',
            ]),
            'is_active' => $this->faker->boolean(90),
            'registered_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
        ];
    }
}
