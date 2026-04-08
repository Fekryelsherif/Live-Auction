<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->text('description')->nullable();

            $table->decimal('start_price',12,2);
            $table->decimal('current_price',12,2)->nullable();

            $table->timestamp('start_time')->useCurrent();
            $table->timestamp('end_time')->useCurrent();

            $table->string('image')->nullable();

            $table->enum('status',['pending','active','closed','reposted'])
                ->default('pending');

            $table->foreignId('created_by')->constrained('users');

            $table->foreignId('highest_bidder_id')->nullable()->constrained('users');

            $table->foreignId('winner_id')->nullable()->constrained('users');

            $table->decimal('entry_fee',12,2)->nullable();

            $table->enum('payment_status',['pending','paid','failed'])->default('pending');

            $table->timestamp('closed_at')->nullable();

            $table->timestamp('payment_deadline')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};