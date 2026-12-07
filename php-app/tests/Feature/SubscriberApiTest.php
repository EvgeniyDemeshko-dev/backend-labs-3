<?php

namespace Tests\Feature;

use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SubscriberApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_list_is_paginated_and_sorted(): void
    {
        Subscriber::factory()->create([
            'name' => 'Борис',
            'email' => 'borys@example.com',
        ]);
        Subscriber::factory()->create([
            'name' => 'Анна',
            'email' => 'anna@example.com',
        ]);

        $response = $this->getJson('/api/subscribers?per_page=1&sort=name');

        $response->assertOk()
            ->assertJsonPath('data.0.name', 'Анна')
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.total', 2)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonStructure([
                'data' => [
                    ['id', 'email', 'name', 'subscriptions'],
                ],
                'links' => ['first', 'last', 'prev', 'next'],
                'meta' => ['current_page', 'from', 'last_page', 'per_page', 'to', 'total'],
            ]);

        $this->getJson('/api/subscribers?per_page=10&sort=-email')
            ->assertOk()
            ->assertJsonPath('data.0.email', 'borys@example.com');
    }

    public function test_validation_and_create(): void
    {
        $this->postJson('/api/subscribers', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email']);

        $this->postJson('/api/subscribers', [
            'name' => 'Демешко Євгеній',
            'email' => 'not-an-email',
        ])->assertStatus(422);

        $created = $this->postJson('/api/subscribers', [
            'name' => 'Демешко Євгеній',
            'email' => 'evgeniy.demeshko@example.com',
        ]);

        $created->assertCreated()
            ->assertJsonPath('name', 'Демешко Євгеній')
            ->assertJsonPath('email', 'evgeniy.demeshko@example.com')
            ->assertJsonPath('subscriptions', []);

        $this->postJson('/api/subscribers', [
            'name' => 'Інший',
            'email' => 'evgeniy.demeshko@example.com',
        ])->assertStatus(422);
    }

    public function test_show_update_delete_and_missing(): void
    {
        $subscriber = Subscriber::factory()->create([
            'name' => 'Олена',
            'email' => 'olena@example.com',
        ]);

        $this->getJson('/api/subscribers/'.$subscriber->id)
            ->assertOk()
            ->assertJsonPath('id', $subscriber->id);

        $this->putJson('/api/subscribers/'.$subscriber->id, [
            'name' => 'Олена Коваль',
        ])->assertOk()->assertJsonPath('name', 'Олена Коваль');

        $this->deleteJson('/api/subscribers/'.$subscriber->id)->assertNoContent();

        $this->getJson('/api/subscribers/'.$subscriber->id)
            ->assertNotFound()
            ->assertJsonPath('message', 'Subscriber not found');

        $this->getJson('/api/subscribers/'.Str::uuid())
            ->assertNotFound();
    }

    public function test_subscription_matches_subscriber_and_spec_fields(): void
    {
        $subscriber = Subscriber::factory()->create();

        $created = $this->postJson('/api/subscriptions', [
            'service' => 'newsletter',
            'topic' => 'weekly digest',
            'payload' => ['locale' => 'uk'],
            'expired_at' => '2027-06-01T12:00:00Z',
            'subscriber_id' => $subscriber->id,
        ]);

        $created->assertCreated()
            ->assertJsonPath('service', 'newsletter')
            ->assertJsonPath('topic', 'weekly digest')
            ->assertJsonPath('payload.locale', 'uk')
            ->assertJsonPath('subscriber_id', $subscriber->id);

        $subscriptionId = $created->json('id');

        $this->getJson('/api/subscribers/'.$subscriber->id)
            ->assertOk()
            ->assertJsonPath('subscriptions.0.id', $subscriptionId);

        $this->getJson('/api/subscriptions?sort=service&per_page=5')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);

        $this->putJson('/api/subscriptions/'.$subscriptionId, [
            'topic' => 'daily',
        ])->assertOk()->assertJsonPath('topic', 'daily');

        $this->postJson('/api/subscriptions', [
            'service' => '',
        ])->assertStatus(422);

        $this->deleteJson('/api/subscriptions/'.$subscriptionId)->assertNoContent();
        $this->getJson('/api/subscriptions/'.$subscriptionId)
            ->assertNotFound()
            ->assertJsonPath('message', 'Subscription not found');

        $this->assertSame(0, Subscription::query()->count());
    }
}
