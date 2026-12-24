<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PricingPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('pricing.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'price' => ['required', 'integer', 'min:0'],
            'compare_price' => ['nullable', 'integer', 'min:0'],
            'summary_en' => ['nullable', 'string', 'max:255'],
            'summary_bn' => ['nullable', 'string', 'max:255'],
            'billing_note_en' => ['nullable', 'string', 'max:100'],
            'billing_note_bn' => ['nullable', 'string', 'max:100'],
            'is_highlighted' => ['nullable', 'boolean'],
            'is_visible' => ['nullable', 'boolean'],
        ];
    }
}
