<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMexcPositionsTable extends Migration
{
    public function up()
    {
        // Spot: tracks non-zero asset balances (snapshot per poll cycle)
        Schema::create('mexc_positions', function (Blueprint $table) {
            $table->id();
            $table->string('api_key');
            $table->uuid('uni_id');
            $table->string('asset', 20)->comment('e.g. BTC, ETH');
            $table->decimal('free', 20, 8)->default(0)->comment('Available balance');
            $table->decimal('locked', 20, 8)->default(0)->comment('Locked in open orders');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('api_key')->references('api_key')->on('mexc_accounts');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mexc_positions');
    }
}
