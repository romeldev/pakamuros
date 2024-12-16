<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumIdEstanciaHospitalariaInSignosVitales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('enf_signos_vitales', function (Blueprint $table) {
            $table->unsignedBigInteger('IdEstanciaHospitalaria')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('enf_signos_vitales', function (Blueprint $table) {
            $table->dropColumn('IdEstanciaHospitalaria');
        });
    }
}
