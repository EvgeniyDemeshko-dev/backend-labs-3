<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service' => ['sometimes', 'required', 'string', 'max:255'],
            'topic' => ['sometimes', 'required', 'string', 'max:255'],
            'payload' => ['sometimes', 'nullable', 'array'],
            'expired_at' => ['sometimes', 'nullable', 'date'],
            'subscriber_id' => ['sometimes', 'nullable', 'uuid', 'exists:subscribers,id'],
        ];
    }
}
