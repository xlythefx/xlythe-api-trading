<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBinancePositionsTable extends Migration
{
    public function up()
    {
        Schema::create('binance_positions', function (Blueprint $table) {
            $table->id();
            $table->string('api_key');
            $table->uuid('uni_id');
            $table->string('symbol', 20);
            $table->string('position_side', 10)->comment('BOTH, LONG, or SHORT');
            $table->decimal('position_amt', 20, 8)->default(0)->comment('Position size (+long, -short)');
            $table->decimal('entry_price', 20, 8)->default(0);
            $table->decimal('mark_price', 20, 8)->default(0);
            $table->decimal('unrealized_profit', 20, 8)->default(0);
            $table->decimal('notional', 20, 8)->default(0);
            $table->decimal('initial_margin', 20, 8)->default(0);
            $table->decimal('maint_margin', 20, 8)->default(0);
            $table->decimal('isolated_margin', 20, 8)->default(0);
            $table->decimal('isolated_wallet', 20, 8)->default(0);
            $table->bigInteger('update_time')->default(0)->comment('Binance updateTime in ms');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('api_key')->references('api_key')->on('binance_accounts');
        });
    }

    public function down()
    {
        Schema::dropIfExists('binance_positions');
    }
}
