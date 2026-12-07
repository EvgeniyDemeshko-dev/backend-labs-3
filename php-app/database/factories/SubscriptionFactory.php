<?php

namespace Database\Factories;

use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        return [
            'service' => fake()->randomElement(['newsletter', 'billing', 'alerts', 'digest']),
            'topic' => fake()->words(3, true),
            'payload' => [
                'channel' => fake()->randomElement(['email', 'push', 'sms']),
                'locale' => fake()->randomElement(['uk', 'en']),
            ],
            'expired_at' => fake()->dateTimeBetween('+1 week', '+2 years'),
        ];
    }
}
