<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSideTopupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('side_topups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // sponsor id
            $table->enum('side', ['Left', 'Right']);
            $table->unsignedBigInteger('topup_user_id'); // who did topup
            $table->timestamp('time');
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
        Schema::dropIfExists('side_topups');
    }
}
