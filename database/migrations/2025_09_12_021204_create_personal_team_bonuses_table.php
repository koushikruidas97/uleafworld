<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personal_team_bonuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');          // bonus recipient
            $table->unsignedBigInteger('topup_user_id');    // who activated topup
            $table->tinyInteger('level');                  // level 1-11
            $table->decimal('bp', 10, 2);                  // BP of topup user
            $table->decimal('bonus_percentage', 5, 2);     // bonus %
            $table->decimal('amount', 12, 2);              // bonus amount
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('topup_user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_team_bonuses');
    }
};
