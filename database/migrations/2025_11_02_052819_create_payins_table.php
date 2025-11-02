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
        Schema::create('payins', function (Blueprint $table) {
            $table->id();
            $table->integer('crypto_id');
            $table->string('payin_batch_id')->unique();
            $table->string('sender_address');
            $table->string('recipient_address');
            $table->string('sub_total');
            $table->string('network_fee');
            $table->string('total');
            $table->string('redirect_url')->nullable();
            $table->string('transaction_hash')->unique()->nullable();
            $table->date('date');
            $table->string('time');
            $table->string('timestamp');
            $table->enum('status', ['Pending','Paid']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payins');
    }
};
