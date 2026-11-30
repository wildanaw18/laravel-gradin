<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasCourierRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreCourierRequest extends FormRequest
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
        return $this->courierRules();
    }
}
