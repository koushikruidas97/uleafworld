<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('upline_commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('topup_id');
            $table->unsignedBigInteger('from_user_id'); // who made the topup
            $table->unsignedBigInteger('to_user_id');   // who got the commission
            $table->integer('level');                   // upline level 1–10
            $table->decimal('percentage', 5, 2);
            $table->decimal('amount', 12, 2);
            $table->date('date');
            $table->timestamps();

            $table->foreign('topup_id')->references('id')->on('topups')->onDelete('cascade');
            $table->foreign('from_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('to_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upline_commissions');
    }
};
