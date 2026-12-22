<?php

namespace Database\Factories;

use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuctionParticipantFactory extends Factory
{
    protected $model = AuctionParticipant::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'auction_id' => Auction::factory(),
            'paid_entry_fee' => 25,
            'is_winner' => false,
        ];
    }
}
