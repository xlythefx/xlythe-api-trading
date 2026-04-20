<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBinancePastpositionsTable extends Migration
{
    public function up()
    {
        Schema::create('binance_pastpositions', function (Blueprint $table) {
            $table->id();
            $table->string('api_key');
            $table->uuid('uni_id');
            $table->string('symbol', 20);
            $table->string('position_side', 10)->comment('LONG, SHORT, or BOTH');
            $table->decimal('position_amt', 20, 8)->default(0)->comment('Closed quantity');
            $table->decimal('entry_price', 20, 8)->default(0);
            $table->decimal('exit_price', 20, 8)->default(0);
            $table->decimal('realized_pnl', 20, 8)->default(0);
            $table->tinyInteger('side')->default(0)->comment('BUY or SELL (close direction)');
            $table->string('order_id', 50)->nullable()->comment('Binance orderId');
            $table->timestamp('closed_at')->nullable()->comment('When position was closed');
            $table->string('strategy')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('api_key')->references('api_key')->on('binance_accounts');
        });
    }

    public function down()
    {
        Schema::dropIfExists('binance_pastpositions');
    }
}
