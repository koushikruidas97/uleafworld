<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('wallet_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // user receiving the credit/debit
            $table->decimal('amount', 15, 2); // amount credited or debited
            $table->enum('type', ['binary_bonus', 'direct_bonus', 'withdraw', 'deposit', 'other'])->default('other');
            $table->text('note')->nullable(); // any note about the transaction
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('wallet_histories');
    }
};
