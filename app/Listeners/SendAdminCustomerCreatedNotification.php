<?php

namespace App\Listeners;

use App\Events\AdminCustomerCreatedEvent;
use App\Models\Notification;
use App\Models\Wallet;

class SendAdminCustomerCreatedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AdminCustomerCreatedEvent $event): void
    {
        Wallet::create([
            'user_id' => $event->user->id
        ]);

        Notification::create([
            'user_id'=>$event->user->id,
            'type'=>'wallet',
            'message'=>'تم إنشاء محفظة لك بنجاح',
        ]);
    }
}
