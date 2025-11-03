<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGlobalTeamBonusesTable extends Migration
{
    public function up()
    {
        Schema::create('global_team_bonuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // who receives the bonus (upline)
            $table->unsignedBigInteger('topup_user_id'); // the user who topup causing this
            $table->unsignedBigInteger('global_team_id')->nullable(); // reference to virtual id entry
            $table->tinyInteger('level'); // 1..5
            $table->decimal('bp', 10, 2)->default(0);
            $table->decimal('bonus_percentage', 8, 5);
            $table->decimal('amount', 12, 2);
            $table->timestamps();

            $table->index('user_id');
            $table->index('topup_user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('global_team_bonuses');
    }
}
