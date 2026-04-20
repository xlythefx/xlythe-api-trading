<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffiliateVerificationsTable extends Migration
{
    public function up()
    {
        Schema::create('affiliate_verifications', function (Blueprint $table) {
            $table->id();
            $table->uuid('uni_id');
            $table->enum('exchange', ['binance', 'mexc', 'bybit']);
            $table->string('exchange_uid', 255);
            $table->string('screenshot_path', 500);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->foreign('uni_id')->references('uni_id')->on('users')->onDelete('cascade');
            $table->index('uni_id');
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('affiliate_verifications');
    }
}
