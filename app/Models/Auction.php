<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auction extends Model
{
    use HasFactory;

    protected $fillable=[
        'title',
        'description',
        'start_price',
        'current_price',
        'start_time',
        'end_time',
        'image',
        'status',
        'created_by',
        'highest_bidder_id',
        'winner_id',
        'entry_fee',
        'payment_deadline',
        'payment_status',
        'closed_at'
    ];

    protected $casts = [
        'start_time' => 'datetime', 'end_time' => 'datetime',
        'closed_at' => 'datetime', 'payment_deadline' => 'datetime'

    ];


    public function winner()
    {
        return $this->belongsTo(User::class,'winner_id');
    }

    public function creator()
    {
       return $this->belongsTo(User::class,'created_by');
    }

    public function watchers()
    {
        return $this->hasMany(Watchlist::class);
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function highestBid()
    {
        return $this->belongsTo(User::class,'highest_bidder_id');
    }

    public function participants()
    {
        return $this->hasMany(AuctionParticipant::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'auction_id');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'reposted'])
            ->where('start_time', '<=', now())
            ->where('end_time', '>', now());
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'pending')
            ->where('start_time', '>', now());
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeReposted($query)
    {
        return $query->where('status', 'reposted');
    }

    public function is_winner($userId)
    {
        return $this->winner_id == $userId;
    }

    public function getImageAttribute($value)
    {
        if (!$value) {
            return null;
        }

        return asset(str_replace('public/', 'storage/', $value));
    }
}