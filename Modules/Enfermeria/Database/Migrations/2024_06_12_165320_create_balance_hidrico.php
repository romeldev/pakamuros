<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBalanceHidrico extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfBalanceHidrico', function (Blueprint $table) {
            $table->bigIncrements('IdBalanceHidrico');
            $table->unsignedBigInteger('IdAtencion');
            $table->integer('Peso');
            $table->integer('Sc')->nullable();
            $table->unsignedBigInteger('IdEstanciaHospitalaria');
            $table->integer('IdUsuarioApertura');
            $table->integer('IdUsuarioCierre')->nullable();
            $table->dateTime('FechaApertura');
            $table->dateTime('FechaCierre')->nullable();
            $table->integer('TotalIngreso')->nullable();
            $table->integer('TotalEgreso')->nullable();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('EnfBalanceHidrico');
    }
}
