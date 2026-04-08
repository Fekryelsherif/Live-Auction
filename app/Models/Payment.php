<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'amount',
        'gateway',
        'gateway_order_id',
        'gateway_payment_id',
        'status',
        'payment_method',
        'payment_type',
        'auction_id',

    ];

    public function user()
    {
    return $this->belongsTo(User::class);
    }

    public function auction()
    {
        return $this->belongsTo(Auction::class, 'auction_id');
    }
}
