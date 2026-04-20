<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBybitPositionsTable extends Migration
{
    public function up()
    {
        // Bybit linear futures open positions (snapshot per poll cycle)
        Schema::create('bybit_positions', function (Blueprint $table) {
            $table->id();
            $table->string('api_key');
            $table->uuid('uni_id');
            $table->string('symbol', 20);
            $table->string('side', 10)->comment('Buy=long, Sell=short');
            $table->string('position_side', 10)->comment('Long, Short, or None');
            $table->decimal('size', 20, 8)->default(0);
            $table->decimal('avg_price', 20, 8)->default(0)->comment('Average entry price');
            $table->decimal('mark_price', 20, 8)->default(0);
            $table->decimal('liq_price', 20, 8)->default(0)->comment('Liquidation price');
            $table->decimal('unrealised_pnl', 20, 8)->default(0);
            $table->decimal('leverage', 10, 2)->default(1);
            $table->integer('position_idx')->default(0)->comment('0=one-way, 1=hedge long, 2=hedge short');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('api_key')->references('api_key')->on('bybit_accounts');
        });
    }

    public function down()
    {
        Schema::dropIfExists('bybit_positions');
    }
}
