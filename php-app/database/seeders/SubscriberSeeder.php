<?php

namespace Database\Seeders;

use App\Models\Subscriber;
use Illuminate\Database\Seeder;

class SubscriberSeeder extends Seeder
{
    public function run(): void
    {
        Subscriber::factory()->create([
            'name' => 'Демешко Євгеній',
            'email' => 'evgeniy.demeshko@example.com',
        ]);

        Subscriber::factory()->count(11)->create();
    }
}
