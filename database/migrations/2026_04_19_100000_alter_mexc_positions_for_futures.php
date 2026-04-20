<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterMexcPositionsForFutures extends Migration
{
    public function up()
    {
        Schema::table('mexc_positions', function (Blueprint $table) {
            if (Schema::hasColumn('mexc_positions', 'asset')) {
                $table->dropColumn('asset');
            }
            if (Schema::hasColumn('mexc_positions', 'free')) {
                $table->dropColumn('free');
            }
            if (Schema::hasColumn('mexc_positions', 'locked')) {
                $table->dropColumn('locked');
            }
        });

        Schema::table('mexc_positions', function (Blueprint $table) {
            $table->string('symbol', 30)->after('uni_id')->comment('Contract symbol e.g. BTC_USDT');
            $table->unsignedBigInteger('position_id')->nullable()->after('symbol')->comment('MEXC positionId');
            $table->tinyInteger('position_type')->default(1)->after('position_id')->comment('1=long, 2=short');
            $table->tinyInteger('open_type')->default(1)->after('position_type')->comment('1=isolated, 2=cross');
            $table->decimal('hold_vol', 20, 8)->default(0)->after('open_type')->comment('Open size (contracts)');
            $table->decimal('hold_avg_price', 20, 8)->default(0)->after('hold_vol');
            $table->decimal('open_avg_price', 20, 8)->default(0)->after('hold_avg_price');
            $table->decimal('liquidate_price', 20, 8)->default(0)->after('open_avg_price');
            $table->decimal('im', 20, 8)->default(0)->after('liquidate_price')->comment('Initial margin');
            $table->decimal('oim', 20, 8)->default(0)->after('im')->comment('Original initial margin');
            $table->decimal('unrealized', 20, 8)->default(0)->after('oim');
            $table->decimal('realised', 20, 8)->default(0)->after('unrealized');
            $table->decimal('hold_fee', 20, 8)->default(0)->after('realised');
            $table->unsignedInteger('leverage')->default(1)->after('hold_fee');
            $table->decimal('margin_ratio', 20, 8)->default(0)->after('leverage');
            $table->bigInteger('update_time')->default(0)->after('margin_ratio')->comment('MEXC updateTime (ms)');
        });
    }

    public function down()
    {
        Schema::table('mexc_positions', function (Blueprint $table) {
            $table->dropColumn([
                'symbol', 'position_id', 'position_type', 'open_type',
                'hold_vol', 'hold_avg_price', 'open_avg_price', 'liquidate_price',
                'im', 'oim', 'unrealized', 'realised', 'hold_fee',
                'leverage', 'margin_ratio', 'update_time',
            ]);
        });

        Schema::table('mexc_positions', function (Blueprint $table) {
            $table->string('asset', 20)->default('');
            $table->decimal('free', 20, 8)->default(0);
            $table->decimal('locked', 20, 8)->default(0);
        });
    }
}
