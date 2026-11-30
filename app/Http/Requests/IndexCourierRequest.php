<?php

namespace App\Http\Requests;

use App\Models\Courier;
use Illuminate\Foundation\Http\FormRequest;

class IndexCourierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('level') && is_string($this->input('level'))) {
            $levels = array_values(array_filter(
                array_map('trim', explode(',', $this->input('level'))),
                static fn (string $value): bool => $value !== ''
            ));

            $this->merge(['level' => $levels]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', 'array'],
            'level.*' => ['integer', 'between:'.Courier::MIN_LEVEL.','.Courier::MAX_LEVEL],
            'sort' => ['nullable', 'string', 'in:name,registered_at,created_at'],
            'direction' => ['nullable', 'string', 'in:asc,desc'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
