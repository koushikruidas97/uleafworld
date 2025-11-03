<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWithdrawalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('agent_id');
            $table->string('wallet_name');
            $table->decimal('amount', 10, 2);
            $table->string('pay_through');
            $table->string('bank_name');
            $table->string('acc_name');
            $table->string('acc_no');
            $table->string('ifsc');
            $table->string('pan_no')->nullable();
            $table->string('redeem_with')->default('inr');
            $table->string('status')->default('pending');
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
        Schema::dropIfExists('withdrawals');
    }
}
