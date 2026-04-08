<?php

namespace App\Providers;

use App\Events\AdminCustomerCreatedEvent;
use App\Events\AuctionClosedEvent;
use App\Events\AuctionDeleted;
use App\Events\AuctionExtendedEvent;
use App\Events\AuctionJoined;
use App\Events\AuctionPaidEvent;
use App\Events\BidPlacedEvent;
use App\Events\HandleUnpaidAuctionEvent;
use App\Events\NewUserRegistered;
use App\Events\OutbidEvent;
use App\Events\RefundEntryFeeEvent;
use App\Listeners\CreateWallet;
use App\Listeners\SendAdminCustomerCreatedNotification;
use App\Listeners\SendAuctionDeletedNotification;
use App\Listeners\SendAuctionExtendedNotification;
use App\Listeners\SendAuctionJoinedNotification;
use App\Listeners\SendAuctionPaidNotification;
use App\Listeners\SendBidPlacedNotification;
use App\Listeners\SendHandleUnpaidAuctioNotification;
use App\Listeners\SendOutbidNotification;
use App\Listeners\SendRefundEntryFeeNotification;
use App\Listeners\SendWinnerNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],

        NewUserRegistered::class => [
            CreateWallet::class,
        ],

        OutbidEvent::class => [
            SendOutbidNotification::class,
        ],

        BidPlacedEvent::class => [
            SendBidPlacedNotification::class
        ],

        AuctionExtendedEvent::class => [
            SendAuctionExtendedNotification::class
        ],

        AuctionClosedEvent::class => [
            SendWinnerNotification::class
        ],

        AuctionJoined::class =>[
            SendAuctionJoinedNotification::class
        ],

        AuctionPaidEvent::class => [
            SendAuctionPaidNotification::class
        ],

        HandleUnpaidAuctionEvent::class =>[
            SendHandleUnpaidAuctioNotification::class
        ],
        RefundEntryFeeEvent::class =>[
            SendRefundEntryFeeNotification::class
        ],

        AdminCustomerCreatedEvent::class => [
            SendAdminCustomerCreatedNotification::class
        ],

        AuctionDeleted::class => [
            SendAuctionDeletedNotification::class
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
