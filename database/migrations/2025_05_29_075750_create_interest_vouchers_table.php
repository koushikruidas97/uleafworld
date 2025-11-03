<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInterestVouchersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('interest_vouchers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('investment_id');
            $table->unsignedBigInteger('investor_id');
            $table->decimal('interest_amount', 12, 2);
            $table->date('month'); // Month for which the interest is generated

            $table->boolean('settled')->default(false); // Whether the interest is settled
            $table->timestamp('closed_at')->nullable(); // If investment is closed, mark when

            $table->timestamps();

            $table->foreign('investment_id')->references('id')->on('investments')->onDelete('cascade');
            $table->foreign('investor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('interest_vouchers');
    }
}
