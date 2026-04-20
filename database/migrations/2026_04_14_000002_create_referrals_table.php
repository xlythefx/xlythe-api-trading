<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferralsTable extends Migration
{
    public function up()
    {
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->uuid('referrer_uni_id');
            $table->uuid('referred_uni_id')->unique();
            $table->string('code', 16);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('referrer_uni_id')->references('uni_id')->on('users')->onDelete('cascade');
            $table->foreign('referred_uni_id')->references('uni_id')->on('users')->onDelete('cascade');
            $table->index('referrer_uni_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('referrals');
    }
}
