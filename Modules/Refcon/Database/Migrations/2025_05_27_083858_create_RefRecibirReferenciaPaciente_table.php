<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRefRecibirReferenciaPacienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefRecibirReferenciaPaciente', function (Blueprint $table) {
            $table->id('IdRecibirReferenciaPaciente');
            $table->string('CodigoRenipressDestino',8);
            $table->string('CondicionPaciente',1)->nullable();
            $table->date('FechaCita');
            $table->string('Hora',5);
            $table->string('LlegoPaciente',1);
            $table->string('IdReferencia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefRecibirReferenciaPaciente');
    }
}
