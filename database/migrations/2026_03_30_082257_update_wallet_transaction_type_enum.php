<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("
        ALTER TABLE wallet_transactions
        MODIFY type ENUM(
            'deposit',
            'withdraw',
            'transfer',
            'transfer_in',
            'transfer_out',
            'bid_hold',
            'refund'
        )
    ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
