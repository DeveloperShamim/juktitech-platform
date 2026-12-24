<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => is_string($value) ? trim($value) : $value,
            $this->only(['name', 'phone', 'email', 'subject', 'message'])
        ));
    }

    protected function getRedirectUrl(): string
    {
        return lroute('contact').'#contact-form';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-]{6,18}$/'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('This field is required.'),
            'email' => __('Enter a valid email address.'),
            'phone.regex' => __('Enter a valid phone number.'),
            'max' => __('This is too long. Please shorten it.'),
        ];
    }
}
