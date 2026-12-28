<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand_name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'developer_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'status_badge' => ['sometimes', 'nullable', 'string', 'max:255'],
            'tagline' => ['sometimes', 'nullable', 'string', 'max:255'],
            'hero_title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'hero_subtitle' => ['sometimes', 'nullable', 'string'],
            'about_heading' => ['sometimes', 'nullable', 'string', 'max:255'],
            'about_lead' => ['sometimes', 'nullable', 'string'],
            'about_bio' => ['sometimes', 'nullable', 'string'],
            'avatar_url' => ['sometimes', 'nullable', 'string', 'max:500'],
            'cv_url' => ['sometimes', 'nullable', 'string', 'max:500'],
            'email' => ['sometimes', 'nullable', 'email:rfc', 'max:255'],
            'github_url' => ['sometimes', 'nullable', 'string', 'max:500'],
            'linkedin_url' => ['sometimes', 'nullable', 'string', 'max:500'],
            'telegram_url' => ['sometimes', 'nullable', 'string', 'max:500'],
            'twitter_url' => ['sometimes', 'nullable', 'string', 'max:500'],
            'stats' => ['sometimes', 'nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.email' => 'እባክዎ ትክክለኛ ኢሜይል ያስገቡ (Valid email is required).',
        ];
    }
}
