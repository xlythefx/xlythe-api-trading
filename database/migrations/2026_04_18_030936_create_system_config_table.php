<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemConfigTable extends Migration
{
    /**
     * Singleton-style app config (affiliate URLs, referral codes, maintenance).
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_config', function (Blueprint $table) {
            $table->id();
            $table->text('binance_affiliatelink')->nullable();
            $table->text('mexc_affiliatelink')->nullable();
            $table->text('bybit_affiliate_link')->nullable();
            $table->string('binance_referral_code', 64)->nullable();
            $table->string('mexc_referral_code', 64)->nullable();
            $table->string('bybit_referral_code', 64)->nullable();
            $table->boolean('is_maintenance')->default(false)->comment('0=normal, 1=maintenance');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_config');
    }
}
