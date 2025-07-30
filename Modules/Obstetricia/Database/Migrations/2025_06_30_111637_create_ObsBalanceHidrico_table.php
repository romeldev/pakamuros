<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsBalanceHidricoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsBalanceHidrico', function (Blueprint $table) {
           $table->bigIncrements('IdBalanceHidrico');
            $table->unsignedBigInteger('IdAtencion');
            $table->decimal('Peso',5,2);
            $table->decimal('Sc',5,2)->nullable();
            $table->unsignedBigInteger('IdEstanciaHospitalaria');
            $table->integer('IdUsuarioApertura');
            $table->integer('IdUsuarioCierre')->nullable();
            $table->dateTime('FechaApertura');
            $table->dateTime('FechaCierre')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsBalanceHidrico');
    }
}
