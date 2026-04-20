<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeAssetsUniqueToTickerBroker extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropUnique(['ticker']);
            $table->unique(['ticker', 'broker'], 'assets_ticker_broker_unique');
        });
    }

    public function down()
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropUnique('assets_ticker_broker_unique');
            $table->unique('ticker');
        });
    }
}
