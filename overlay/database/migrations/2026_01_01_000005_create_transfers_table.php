<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('sender_id')->constrained('users');
            $table->foreignId('recipient_id')->constrained();
            $table->foreignId('cashier_id')->nullable()->constrained();
            $table->unsignedBigInteger('usd_cents');
            $table->unsignedInteger('rate_piasters');
            $table->unsignedBigInteger('egp_gross'); // all egp_ and fee values are piasters
            $table->unsignedBigInteger('platform_fee');
            $table->unsignedBigInteger('cashier_fee');
            $table->unsignedBigInteger('egp_net');
            $table->string('payout_reference', 50)->nullable();
            $table->enum('status', ['created', 'usd_received', 'assigned', 'sent', 'completed', 'cancelled'])->default('created')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
