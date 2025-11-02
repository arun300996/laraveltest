<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemFilterRequest extends FormRequest
{
    public function authorize() { return true; }

    public function rules(): array
    {
        return [
            'q' => 'nullable|string|max:255',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0|gte:min_price',
            'sort' => 'nullable|in:price_asc,price_desc,name_asc,name_desc',
            'per_page' => 'nullable|integer|min:1|max:50',
            'page' => 'nullable|integer|min:1'
        ];
    }

    public function prepareForValidation()
    {
        // Cast per_page to int if present
        if ($this->has('per_page')) {
            $this->merge(['per_page' => (int) $this->per_page]);
        }
    }
}
