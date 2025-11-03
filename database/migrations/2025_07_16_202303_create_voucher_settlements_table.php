<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherSettlementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucher_settlements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('topup_id');
            $table->integer('month'); // Month number
            $table->boolean('is_settled')->default(false);
            $table->timestamps();
        
            $table->foreign('topup_id')->references('id')->on('topups')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('voucher_settlements');
    }
}
