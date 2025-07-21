<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdOrificiosObsObjetivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ObsObjetivos', function (Blueprint $table) {
            $table->foreignId('IdPosicion')->nullable();
            $table->foreignId('IdOrificios')->nullable();
            $table->foreignId('IdConsistencia')->nullable();
            $table->foreignId('IdMembrana')->nullable();
            $table->foreignId('IdCondicionMaterna')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
           Schema::table('ObsObjetivos', function (Blueprint $table) {
              $table->dropColumn('IdPosicion');
              $table->dropColumn('IdOrificios');
              $table->dropColumn('IdConsistencia');
              $table->dropColumn('IdMembrana');
              $table->dropColumn('IdCondicionMaterna');

        });
    }
}
