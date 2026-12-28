<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SendOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[\pL\s]+$/u',
            ],
            'email' => [
                'required',
                'string',
                'max:150',
                'email:rfc',
                function ($attribute, $value, $fail) {
                    $disposableDomains = [
                        'mailinator.com', 'tempmail.com', '10minutemail.com', 'guerrillamail.com',
                        'trashmail.com', 'yopmail.com', 'throwawaymail.com', 'dispostable.com',
                        'fakeinbox.com', 'sharklasers.com', 'temp-mail.org', 'getairmail.com',
                        'burnermail.io', 'mytemp.email', 'crazymailing.com', 'generator.email',
                        'maildrop.cc', 'inboxkitten.com', 'dropmail.me', 'mohmal.com',
                    ];

                    $parts = explode('@', $value);
                    if (count($parts) === 2) {
                        $domain = strtolower(trim($parts[1]));
                        if (in_array($domain, $disposableDomains, true)) {
                            $fail('ጊዜያዊ ወይም የማይሰራ ኢሜይል መጠቀም አይቻልም (Disposable emails are not permitted).');
                        }
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'እባክዎ ሙሉ ስምዎን ያስገቡ (Your name is required).',
            'name.min' => 'ስም ቢያንስ 3 ፊደላት መሆን አለበት (Name must be at least 3 characters).',
            'name.regex' => 'ስም ፊደላትን እና ክፍተትን ብቻ መያዝ አለበት (Name must only contain letters and spaces).',
            'email.required' => 'እባክዎ ኢሜይልዎን ያስገቡ (Your email address is required).',
            'email.email' => 'እባክዎ ትክክለኛ የኢሜይል ቅርጸት ያስገቡ (Please enter a valid email address).',
        ];
    }
}
