<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('notifications', 'title')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->string('title')->nullable();
            });
        }

        Schema::table('wallets', function (Blueprint $table) {
            $table->unique('user_id');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->unique('gateway_order_id');
            $table->unique('gateway_payment_id');
        });

        Schema::table('bids', function (Blueprint $table) {
            $table->unique(['user_id', 'auction_id']);
        });
    }

    public function down(): void
    {
        Schema::table('bids', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'auction_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['gateway_order_id']);
            $table->dropUnique(['gateway_payment_id']);
        });

        Schema::table('wallets', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
        });

        if (Schema::hasColumn('notifications', 'title')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropColumn('title');
            });
        }
    }
};
