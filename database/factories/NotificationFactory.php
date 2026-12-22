<?php

namespace Database\Factories;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'type' => $this->faker->randomElement(['auction_won', 'auction_lost', 'new_bid']),
            'message' => $this->faker->paragraph(),
            'read_at' => null,
        ];
    }
}
