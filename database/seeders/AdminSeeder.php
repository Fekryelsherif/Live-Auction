<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'fname' => 'Admin',
            'lname' => 'System',
            'phone' => '1234567890',
            'address' => 'Admin Address',
            'profile_image' => 'public/profile_images/default.jfif',
            'email' => 'admin@auction.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);
    }
}
