<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetsTable extends Migration
{
    public function up()
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('ticker', 50)->unique();
            $table->string('type', 30)->comment('stock, crypto, forex, commodity');
            $table->string('broker', 50)->comment('Binance, Capital.com, etc.');
            $table->integer('max_increments')->default(1);
            $table->decimal('base_size', 20, 8)->default(0);
            $table->tinyInteger('enabled')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('assets');
    }
}
