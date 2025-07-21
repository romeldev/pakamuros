<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddCamposObsAnamnesisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
             Schema::table('ObsAnamnesis', function (Blueprint $table) {
               $table->foreignId('IdCondicionMaterna')->nullable();
               $table->foreignId('IdAtencion')->nullable();
        


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
         Schema::table('ObsAnamnesis', function (Blueprint $table) {
              $table->dropColumn('IdCondicionMaterna');
              $table->dropColumn('IdAtencion');

        });
    }
}
