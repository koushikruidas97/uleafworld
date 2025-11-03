<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMatchingBonusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('matching_bonuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');      // sponsor je bonus pabe
            $table->unsignedBigInteger('topup_user_id'); // je user topup korlo
            $table->integer('pairs')->default(0);
            $table->decimal('amount', 10, 2);
            $table->date('bonus_date');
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
        Schema::dropIfExists('matching_bonuses');
    }
}
