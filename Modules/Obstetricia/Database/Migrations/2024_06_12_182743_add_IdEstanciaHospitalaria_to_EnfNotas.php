<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdEstanciaHospitalariaToEnfNotas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('EnfNotas', function (Blueprint $table) {
          
            $table->integer('IdEstanciaHospitalaria')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('EnfNotas', function (Blueprint $table) {
            $table->dropColumn('IdEstanciaHospitalaria');
        });
    }
}
