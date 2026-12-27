<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\Bid;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Watchlist;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $demoOneEmail = env('DEMO_USER_1_EMAIL');
        $demoOnePassword = env('DEMO_USER_1_PASSWORD');
        $demoTwoEmail = env('DEMO_USER_2_EMAIL');
        $demoTwoPassword = env('DEMO_USER_2_PASSWORD');

        if (!$demoOneEmail || !$demoOnePassword || !$demoTwoEmail || !$demoTwoPassword) {
            return;
        }

        $admin = User::where('role', 'admin')->orderBy('id')->first();
        if (!$admin) {
            return;
        }

        $demoOne = $this->demoUser($demoOneEmail, $demoOnePassword, 'Demo', 'Bidder One', '01000000001');
        $demoTwo = $this->demoUser($demoTwoEmail, $demoTwoPassword, 'Demo', 'Bidder Two', '01000000002');

        $adminWallet = $this->wallet($admin, 100000);
        $demoOneWallet = $this->wallet($demoOne, 10000);
        $demoTwoWallet = $this->wallet($demoTwo, 12000);

        $active = $this->auction($admin, 'Demo Camera Auction', [
            'description' => 'Active demo auction for trying joining and bidding.',
            'start_price' => 1000,
            'current_price' => 1500,
            'start_time' => now()->subDay(),
            'end_time' => now()->addDays(14),
            'status' => 'active',
            'highest_bidder_id' => $demoTwo->id,
            'winner_id' => null,
            'entry_fee' => 250,
            'payment_status' => 'pending',
            'payment_deadline' => now()->addDays(21),
            'closed_at' => null,
        ]);

        $upcoming = $this->auction($admin, 'Demo Laptop Auction', [
            'description' => 'Upcoming demo auction.',
            'start_price' => 5000,
            'current_price' => 5000,
            'start_time' => now()->addDays(7),
            'end_time' => now()->addDays(14),
            'status' => 'pending',
            'highest_bidder_id' => null,
            'winner_id' => null,
            'entry_fee' => 1250,
            'payment_status' => 'pending',
            'payment_deadline' => now()->addDays(21),
            'closed_at' => null,
        ]);

        $closed = $this->auction($admin, 'Demo Watch Auction', [
            'description' => 'Closed demo auction awaiting winner settlement.',
            'start_price' => 2000,
            'current_price' => 2600,
            'start_time' => now()->subDays(5),
            'end_time' => now()->subDays(2),
            'status' => 'closed',
            'highest_bidder_id' => $demoOne->id,
            'winner_id' => $demoOne->id,
            'entry_fee' => 500,
            'payment_status' => 'pending',
            'payment_deadline' => now()->addDays(5),
            'closed_at' => now()->subDays(2),
        ]);

        $reposted = $this->auction($admin, 'Demo Phone Auction', [
            'description' => 'Reposted demo auction that can be joined and bid on.',
            'start_price' => 800,
            'current_price' => 900,
            'start_time' => now()->subHour(),
            'end_time' => now()->addDays(14),
            'status' => 'reposted',
            'highest_bidder_id' => $demoOne->id,
            'winner_id' => null,
            'entry_fee' => 200,
            'payment_status' => 'pending',
            'payment_deadline' => now()->addDays(21),
            'closed_at' => null,
        ]);

        $paid = $this->auction($admin, 'Demo Tablet Auction', [
            'description' => 'Closed and paid demo auction.',
            'start_price' => 3000,
            'current_price' => 3600,
            'start_time' => now()->subDays(10),
            'end_time' => now()->subDays(7),
            'status' => 'closed',
            'highest_bidder_id' => $demoTwo->id,
            'winner_id' => $demoTwo->id,
            'entry_fee' => 750,
            'payment_status' => 'paid',
            'payment_deadline' => now()->subDay(),
            'closed_at' => now()->subDays(7),
        ]);

        $this->participant($demoOne, $active, 250);
        $this->participant($demoTwo, $active, 250);
        $this->participant($demoOne, $closed, 500, true);
        $this->participant($demoTwo, $closed, 0);
        $this->participant($demoOne, $reposted, 200);
        $this->participant($demoOne, $paid, 0);
        $this->participant($demoTwo, $paid, 750, true);

        $this->bid($demoOne, $active, 1200);
        $this->bid($demoTwo, $active, 1500);
        $this->bid($demoOne, $closed, 2600);
        $this->bid($demoTwo, $closed, 2400);
        $this->bid($demoOne, $reposted, 900);
        $this->bid($demoOne, $paid, 3400);
        $this->bid($demoTwo, $paid, 3600);

        foreach ([$demoOne, $demoTwo] as $user) {
            Watchlist::firstOrCreate([
                'user_id' => $user->id,
                'auction_id' => $upcoming->id,
            ]);
        }
        Watchlist::firstOrCreate([
            'user_id' => $demoOne->id,
            'auction_id' => $active->id,
        ]);

        $this->transaction($demoOneWallet, 10000, 'deposit', 'demo-seed-deposit-1');
        $this->transaction($demoTwoWallet, 12000, 'deposit', 'demo-seed-deposit-2');
        $this->transaction($demoOneWallet, 250, 'transfer_out', 'demo-seed-entry-active-1');
        $this->transaction($demoTwoWallet, 250, 'transfer_out', 'demo-seed-entry-active-2');
        $this->transaction($adminWallet, 500, 'transfer_in', 'demo-seed-entry-active-admin');

        Payment::updateOrCreate(
            ['gateway_order_id' => 'demo-seed-deposit-order-1'],
            [
                'user_id' => $demoOne->id,
                'amount' => 10000,
                'gateway' => 'paymob',
                'gateway_payment_id' => 'demo-seed-deposit-payment-1',
                'status' => 'completed',
                'payment_method' => 'card',
                'payment_type' => 'deposit',
                'auction_id' => null,
            ]
        );

        Payment::updateOrCreate(
            ['gateway_order_id' => 'demo-seed-paid-auction-order'],
            [
                'user_id' => $demoTwo->id,
                'amount' => 2850,
                'gateway' => 'paymob',
                'gateway_payment_id' => 'demo-seed-paid-auction-payment',
                'status' => 'completed',
                'payment_method' => 'card',
                'payment_type' => 'auction',
                'auction_id' => $paid->id,
            ]
        );

        Payment::updateOrCreate(
            ['gateway_order_id' => 'demo-seed-pending-deposit-order'],
            [
                'user_id' => $demoTwo->id,
                'amount' => 500,
                'gateway' => 'paymob',
                'gateway_payment_id' => null,
                'status' => 'pending',
                'payment_method' => 'wallet',
                'payment_type' => 'deposit',
                'auction_id' => null,
            ]
        );

        $this->notification($demoOne, 'auction_joined', 'You joined the demo camera auction.');
        $this->notification($demoTwo, 'new_bid', 'You are currently the highest bidder on the demo camera auction.');
        $this->notification($demoOne, 'auction_won', 'You won the demo watch auction and can settle the remaining amount.');
        $this->notification($demoTwo, 'auction_paid', 'Your demo tablet auction payment is completed.');
    }

    private function demoUser(string $email, string $password, string $firstName, string $lastName, string $phone): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'fname' => $firstName,
                'lname' => $lastName,
                'phone' => $phone,
                'address' => 'Demo Sandbox',
                'password' => Hash::make($password),
                'role' => 'customer',
            ]
        );
    }

    private function wallet(User $user, float $balance): Wallet
    {
        return Wallet::updateOrCreate(
            ['user_id' => $user->id],
            ['balance' => $balance]
        );
    }

    private function auction(User $admin, string $title, array $attributes): Auction
    {
        return Auction::updateOrCreate(
            ['title' => $title, 'created_by' => $admin->id],
            $attributes
        );
    }

    private function participant(User $user, Auction $auction, float $paidEntryFee, bool $isWinner = false): void
    {
        AuctionParticipant::updateOrCreate(
            ['user_id' => $user->id, 'auction_id' => $auction->id],
            ['paid_entry_fee' => $paidEntryFee, 'is_winner' => $isWinner]
        );
    }

    private function bid(User $user, Auction $auction, float $amount): void
    {
        Bid::updateOrCreate(
            ['user_id' => $user->id, 'auction_id' => $auction->id],
            ['amount' => $amount]
        );
    }

    private function transaction(Wallet $wallet, float $amount, string $type, string $reference): void
    {
        WalletTransaction::updateOrCreate(
            ['reference' => $reference],
            [
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => $type,
                'status' => 'completed',
                'meta' => ['source' => 'demo_seeder'],
            ]
        );
    }

    private function notification(User $user, string $type, string $message): void
    {
        Notification::updateOrCreate(
            ['user_id' => $user->id, 'type' => $type, 'message' => $message],
            ['read_at' => null]
        );
    }
}
