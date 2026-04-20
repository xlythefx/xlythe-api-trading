<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBinanceTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('binance_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('api_key');
            $table->uuid('uni_id');
            $table->string('type', 20)->comment('DEPOSIT or WITHDRAWAL');
            $table->decimal('amount', 20, 8)->comment('Positive for deposit, negative for withdrawal');
            $table->decimal('balance_after', 20, 8)->default(0);
            $table->string('tran_id', 50)->nullable()->comment('Binance tranId');
            $table->string('currency', 20)->default('USDT');
            $table->bigInteger('transaction_time')->nullable()->comment('Binance time in ms');
            $table->string('info')->nullable()->comment('e.g. TRANSFER');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('api_key')->references('api_key')->on('binance_accounts');
        });
    }

    public function down()
    {
        Schema::dropIfExists('binance_transactions');
    }
}
