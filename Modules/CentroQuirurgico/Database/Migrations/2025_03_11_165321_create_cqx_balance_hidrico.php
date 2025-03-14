<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCqxBalanceHidrico extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_BalanceHidrico', function (Blueprint $table) {
            $table->bigIncrements('IdBalanceHidrico');
            $table->unsignedBigInteger('IdAtencion');
            $table->decimal('Peso',5,2)->nullable();
            $table->decimal('Sc',5,2)->nullable();
            // $table->decimal('Peso',5,2)->change();
            // $table->decimal('Sc',5,2)->change();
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
        Schema::dropIfExists('cqx_BalanceHidrico');
    }
}
