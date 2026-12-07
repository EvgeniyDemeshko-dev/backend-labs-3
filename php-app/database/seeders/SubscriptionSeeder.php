<?php

namespace Database\Seeders;

use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        Subscriber::query()->each(function (Subscriber $subscriber): void {
            Subscription::factory()->count(2)->create([
                'subscriber_id' => $subscriber->id,
            ]);
        });
    }
}
