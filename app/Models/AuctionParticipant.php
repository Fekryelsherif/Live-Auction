<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuctionParticipant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'auction_id',
        'paid_entry_fee',
        'is_winner'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function auction(){
        return $this->belongsTo(Auction::class);
    }
}
