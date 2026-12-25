<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('exchange_rate_piasters'); // 5000 = 50 EGP per dollar
            $table->unsignedSmallInteger('platform_fee_bps'); // 100 = 1%
            $table->unsignedSmallInteger('cashier_fee_bps');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
