<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFUPObsAnamnesisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ObsAnamnesis', function (Blueprint $table) {
              $table->datetime('FechaUltimaParto')->nullable();
               $table->string('DescripcionPAP')->nullable();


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
              $table->dropColumn('FechaUltimaParto');
              $table->dropColumn('DescripcionPAP');

        });
    }
}
