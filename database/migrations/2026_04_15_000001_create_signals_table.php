<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSignalsTable extends Migration
{
    /**
     * Append-only public signals feed.
     * Published from internal trade events to a public channel so visitors
     * can see what the bot is doing in near-real-time.
     */
    public function up()
    {
        Schema::create('signals', function (Blueprint $table) {
            $table->id();
            $table->string('strategy')->nullable()->comment('Strategy / bot that generated the signal');
            $table->string('symbol', 20);
            $table->string('event_type', 20)->comment('OPEN, CLOSE, INCREMENT, DECREMENT');
            $table->string('position_side', 10)->nullable()->comment('LONG, SHORT, BOTH');
            $table->decimal('entry_price', 20, 8)->nullable();
            $table->decimal('exit_price',  20, 8)->nullable();
            $table->decimal('position_amt',20, 8)->nullable();
            $table->decimal('realized_pnl',20, 8)->nullable();
            $table->decimal('pnl_pct',     10, 4)->nullable();
            $table->decimal('leverage',    10, 2)->nullable();
            $table->text('note')->nullable();
            $table->timestamp('signal_time')->useCurrent()->comment('When the signal fired');
            $table->timestamp('created_at')->useCurrent();

            $table->index('signal_time');
            $table->index('symbol');
            $table->index('strategy');
        });
    }

    public function down()
    {
        Schema::dropIfExists('signals');
    }
}
