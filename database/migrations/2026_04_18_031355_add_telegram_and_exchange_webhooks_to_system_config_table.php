<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTelegramAndExchangeWebhooksToSystemConfigTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('system_config', function (Blueprint $table) {
            $table->string('telegram_token', 255)->nullable()->after('id');
            $table->string('telegram_chat_id', 64)->nullable()->after('telegram_token');
            $table->string('authorized_user_id', 64)->nullable()->after('telegram_chat_id');
            $table->text('binance_webhook')->nullable()->after('bybit_referral_code');
            $table->text('mexc_webhook')->nullable()->after('binance_webhook');
            $table->text('bybit_webhook')->nullable()->after('mexc_webhook');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('system_config', function (Blueprint $table) {
            $table->dropColumn([
                'telegram_token',
                'telegram_chat_id',
                'authorized_user_id',
                'binance_webhook',
                'mexc_webhook',
                'bybit_webhook',
            ]);
        });
    }
}
