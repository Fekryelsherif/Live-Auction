<?php

namespace Database\Factories;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuctionFactory extends Factory
{
    protected $model = Auction::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'start_price' => $this->faker->numberBetween(50, 1000),
            'start_time' => now(),
            'end_time' => now()->addDays(3),
            'status' => 'pending',
            'image' => null,
            'current_price' => 100,
            'entry_fee' => 25,
            'payment_status' => 'pending',
            'payment_deadline' => now()->addDays(10),
            'created_by' => User::factory(),
        ];
    }
}
