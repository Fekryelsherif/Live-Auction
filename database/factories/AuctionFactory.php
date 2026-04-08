<?php

namespace Database\Factories;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;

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
            'image' => UploadedFile::fake()->image('auction.jpg')->store('auctions', 'public'),            'created_by' => User::factory(),
        ];
    }
}
