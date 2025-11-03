<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_fast_track_bonuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index(); // শুধু index, FK না
            $table->decimal('amount', 10, 2)->default(0);
            $table->dateTime('bonus_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_fast_track_bonuses');
    }
};
