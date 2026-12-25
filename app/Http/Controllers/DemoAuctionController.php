<?php

namespace App\Http\Controllers;

use App\Services\Payments\PaymobConfiguration;
use Illuminate\Http\Request;

class DemoAuctionController extends Controller
{
    /**
     * Interactive demo page: login, auctions, join/bid with live Pusher
     * updates, and Paymob wallet top-up. Only public values (Pusher key and
     * cluster) reach the browser; secrets stay on the server.
     */
    public function __invoke(Request $request)
    {
        $pusherMissing = [];
        foreach ([
            'PUSHER_APP_ID' => config('broadcasting.connections.pusher.app_id'),
            'PUSHER_APP_KEY' => config('broadcasting.connections.pusher.key'),
            'PUSHER_APP_SECRET' => config('broadcasting.connections.pusher.secret'),
            'PUSHER_APP_CLUSTER' => config('broadcasting.connections.pusher.options.cluster'),
        ] as $name => $value) {
            if ($value === null || $value === '') {
                $pusherMissing[] = $name;
            }
        }
        if (config('broadcasting.default') !== 'pusher') {
            $pusherMissing[] = 'BROADCAST_DRIVER=pusher';
        }

        return view('demo.auction', [
            'pusherKey' => $pusherMissing === [] ? config('broadcasting.connections.pusher.key') : null,
            'pusherCluster' => config('broadcasting.connections.pusher.options.cluster', 'mt1'),
            'pusherMissing' => $pusherMissing,
            'paymobMissing' => PaymobConfiguration::missingFor(),
            'isReturn' => $request->routeIs('demo.payment-return'),
        ]);
    }
}
