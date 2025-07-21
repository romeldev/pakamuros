<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsPatologicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsPatologicos', function (Blueprint $table) {
            $table->id('IdPatologico');
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdResponsable')->nullable();
            $table->string('Hipertension')->nullable();
            $table->string('Diabetes')->nullable();
            $table->string('Tuberculosis')->nullable();
            $table->string('Convulsiones')->nullable();
            $table->string('Varices')->nullable();
            $table->string('TransSangui')->nullable();
            $table->string('Alergias')->nullable();
            $table->string('Hepatitis')->nullable();
            $table->string('Hoapitalizaciones')->nullable();
            $table->string('IntervencionesQX')->nullable();
            $table->string('Otros')->nullable();
            $table->datetime('FechaRegistro')->nullable();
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
        Schema::dropIfExists('ObsPatologicos');
    }
}
