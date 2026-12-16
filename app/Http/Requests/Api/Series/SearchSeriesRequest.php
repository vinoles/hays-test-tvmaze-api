<?php

namespace App\Http\Requests\Api\Series;

use Illuminate\Foundation\Http\FormRequest;

class SearchSeriesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'search' => ['required', 'string', 'min:2', 'max:100'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'search' => is_string($this->search) ? trim($this->search) : $this->search,
        ]);
    }
}
