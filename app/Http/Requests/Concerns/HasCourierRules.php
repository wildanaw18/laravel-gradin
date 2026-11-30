<?php

namespace App\Http\Requests\Concerns;

use App\Enums\VehicleType;
use App\Models\Courier;
use Illuminate\Validation\Rule;

trait HasCourierRules
{
    /**
     * Shared validation rules for creating and updating a courier.
     *
     * @return array<string, mixed>
     */
    protected function courierRules(?int $ignoreId = null, bool $isUpdate = false): array
    {
        $presence = $isUpdate ? 'sometimes' : 'required';

        return [
            'code' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('couriers', 'code')->ignore($ignoreId),
            ],
            'name' => [$presence, 'string', 'min:2', 'max:255'],
            'email' => [
                $presence,
                'string',
                'email',
                'max:255',
                Rule::unique('couriers', 'email')->ignore($ignoreId),
            ],
            'phone' => [
                $presence,
                'string',
                'min:8',
                'max:20',
                'regex:/^[0-9+\-\s()]+$/',
                Rule::unique('couriers', 'phone')->ignore($ignoreId),
            ],
            'level' => [
                $presence,
                'integer',
                'between:'.Courier::MIN_LEVEL.','.Courier::MAX_LEVEL,
            ],
            'vehicle_type' => [$presence, 'string', Rule::enum(VehicleType::class)],
            'license_plate' => ['nullable', 'string', 'max:20'],
            'area' => ['nullable', 'string', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
            'registered_at' => ['nullable', 'date'],
        ];
    }
}
