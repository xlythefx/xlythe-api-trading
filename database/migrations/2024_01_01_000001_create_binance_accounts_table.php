<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBinanceAccountsTable extends Migration
{
    public function up()
    {
        Schema::create('binance_accounts', function (Blueprint $table) {
            $table->string('api_key')->primary();
            $table->uuid('uni_id');
            $table->string('secret_key');
            $table->string('name')->nullable();
            $table->decimal('balance', 20, 8)->default(0);
            $table->decimal('initial_deposit', 20, 8)->default(0);
            $table->string('currency_type', 20)->default('USDT');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('deleted_at')->nullable();
            $table->tinyInteger('demo')->default(0)->comment('1=demo/test, 0=live');
            $table->tinyInteger('enabled')->default(1)->comment('1=enabled, 0=disabled');

            $table->foreign('uni_id')->references('uni_id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('binance_accounts');
    }
}
