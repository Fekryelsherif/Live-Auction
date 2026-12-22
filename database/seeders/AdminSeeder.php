<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$email || !$password) {
            return;
        }

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'fname' => env('ADMIN_FIRST_NAME', 'Admin'),
                'lname' => env('ADMIN_LAST_NAME', 'System'),
                'phone' => env('ADMIN_PHONE'),
                'address' => env('ADMIN_ADDRESS'),
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        Wallet::updateOrCreate(
            ['user_id' => $admin->id],
            ['balance' => (float) env('ADMIN_WALLET_BALANCE', 100000)]
        );
    }
}
