<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc'],
            'otp' => ['required', 'string', 'digits:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'እባክዎ ኢሜይልዎን ያስገቡ (Email is required).',
            'otp.required' => 'እባክዎ ባለ 6-አሃዝ የማረጋገጫ ኮድ ያስገቡ (6-digit OTP code is required).',
            'otp.digits' => 'የማረጋገጫ ኮዱ በትክክል 6 አሃዝ መሆን አለበት (OTP must be exactly 6 digits).',
        ];
    }
}
