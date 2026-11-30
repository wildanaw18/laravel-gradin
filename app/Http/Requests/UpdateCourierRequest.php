<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasCourierRules;
use App\Models\Courier;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCourierRequest extends FormRequest
{
    use HasCourierRules;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Courier $courier */
        $courier = $this->route('courier');

        return $this->courierRules(ignoreId: $courier->id, isUpdate: true);
    }
}
