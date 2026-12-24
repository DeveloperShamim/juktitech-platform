<?php

namespace App\Http\Requests;

use App\Support\SiteContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CampaignApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(array_map(
            fn ($value) => is_string($value) ? trim($value) : $value,
            $this->only(['name', 'business_name', 'phone', 'email', 'business_type', 'requirements', 'message'])
        ));
    }

    /** Return to the form itself, not the top of the page, when validation fails. */
    protected function getRedirectUrl(): string
    {
        return lroute('campaign').'#apply';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'business_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9][0-9\s\-]{6,18}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'business_type' => ['required', Rule::in(array_keys(SiteContent::campaign()['business_types']))],
            'requirements' => ['required', 'string', 'min:20', 'max:2000'],
            'message' => ['nullable', 'string', 'max:1000'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => __('This field is required.'),
            'accepted' => __('Please confirm that you have read the campaign terms.'),
            'email' => __('Enter a valid email address.'),
            'phone.regex' => __('Enter a valid phone number.'),
            'in' => __('Choose one of the options.'),
            'max' => __('This is too long. Please shorten it.'),
            'requirements.min' => __('Please describe the website you need in a little more detail.'),
        ];
    }
}
