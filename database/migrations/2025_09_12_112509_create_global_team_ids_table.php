<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGlobalTeamIdsTable extends Migration
{
    public function up()
    {
        Schema::create('global_team_ids', function (Blueprint $table) {
            $table->id();
            $table->string('external_id')->nullable(); // optional external identifier
            $table->unsignedBigInteger('owner_user_id')->nullable(); // original user owning this virtual id (nullable for generated fake)
            $table->unsignedBigInteger('parent_id')->nullable(); // parent global id
            $table->tinyInteger('current_level')->default(0); // how many levels completed
            $table->boolean('is_closed')->default(false); // closed after level 5
            $table->string('status')->default('active'); // active/closed
            $table->timestamps();

            $table->index('owner_user_id');
            $table->index('parent_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('global_team_ids');
    }
}
