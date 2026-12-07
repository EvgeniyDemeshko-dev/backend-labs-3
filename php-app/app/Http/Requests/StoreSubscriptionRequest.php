<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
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
            'service' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'payload' => ['nullable', 'array'],
            'expired_at' => ['nullable', 'date'],
            'subscriber_id' => ['nullable', 'uuid', 'exists:subscribers,id'],
        ];
    }
}
