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
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->integer('crypto_id');
            $table->string('payout_batch_id')->unique();
            $table->string('sender_address');
            $table->string('recipient_address');
            $table->string('amount');
            $table->text('remarks')->nullable();
            $table->string('transaction_hash')->unique()->nullable();
            $table->date('date');
            $table->string('time');
            $table->string('timestamp');
            $table->enum('completed_by', ['api','custom']);
            $table->enum('status', ['Pending','Paid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payouts');
    }
};
