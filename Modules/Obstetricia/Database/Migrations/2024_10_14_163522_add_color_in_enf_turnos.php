<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColorInEnfTurnos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('enfTurnos', function (Blueprint $table) {
            $table->string('Color',20)->nullable();
            $table->renameColumn('id','Id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('enfTurnos', function (Blueprint $table) {
            $table->dropColumn('Color');
            $table->renameColumn('Id','id');
        });
    }
}
