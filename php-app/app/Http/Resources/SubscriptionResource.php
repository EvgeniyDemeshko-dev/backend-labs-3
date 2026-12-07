<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'service' => $this->service,
            'topic' => $this->topic,
            'payload' => $this->payload ?: new \stdClass,
            'expired_at' => $this->expired_at?->toISOString(),
            'subscriber_id' => $this->subscriber_id,
        ];
    }
}
