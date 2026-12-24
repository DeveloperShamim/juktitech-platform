<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductStatus;
use App\Support\ImageUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('products.manage') ?? false;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name_en' => ['required', 'string', 'max:150'],
            'name_bn' => ['nullable', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('products', 'slug')->ignore($productId)],
            'category_id' => ['nullable', 'exists:product_categories,id'],
            'starting_price' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::enum(ProductStatus::class)],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'short_description_en' => ['nullable', 'string', 'max:500'],
            'short_description_bn' => ['nullable', 'string', 'max:500'],
            'description_en' => ['nullable', 'string'],
            'description_bn' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_sample' => ['nullable', 'boolean'],
            'thumbnail' => ImageUpload::RULES,
            'remove_thumbnail' => ['nullable', 'boolean'],
        ];
    }
}
