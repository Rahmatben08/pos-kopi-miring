<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku' => 'required|string|unique:products,sku,' . ($this->product?->id),
            'name' => 'required|string|max:255',
            'category' => 'required|in:arabika,robusta,blend',
            'origin' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'roast_level' => 'nullable|in:light,medium,medium_dark,dark',
            'is_active' => 'boolean',
            'variants' => 'nullable|array',
            'variants.*.weight_grams' => 'required_with:variants|integer|min:1',
            'variants.*.hpp' => 'required_with:variants|numeric|min:0',
            'variants.*.selling_price' => 'required_with:variants|numeric|min:0',
            'variants.*.stock_quantity' => 'required_with:variants|integer|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|max:2048',
        ];
    }
}
