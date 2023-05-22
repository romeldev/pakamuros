<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Personal', function (Blueprint $table) {
            $table->bigIncrements('IdPersonal');
            $table->string('ApellidoPaterno');
            $table->string('ApellidoMaterno');
            $table->string('Nombres');
            $table->string('TipoDocumento');
            $table->string('NumeroDocumento');
            $table->string('Telefono');
            $table->string('Profesion');
            $table->date('FechaNacimiento',0);
            $table->date('FechaIngreso',0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Personal');
    }
}
