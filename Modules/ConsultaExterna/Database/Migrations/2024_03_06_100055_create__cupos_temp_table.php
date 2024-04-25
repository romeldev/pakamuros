<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCuposTempTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::connection('sigh')->hasTable('CuposTemp')) {

            Schema::connection('sigh')->create('CuposTemp', function (Blueprint $table) {
                $table->id('Id');
                $table->unsignedBigInteger('IdProgramacion');
                $table->date('Fecha');
                $table->string('HoraInicio', 5);
                $table->string('HoraFin', 5);
                $table->unsignedBigInteger('IdEmpleado');
                $table->string('NombreEmpleado', 100);
                $table->string('Ocupado', 1)->default('1');
                $table->date('FechaRegistro')->nullable();
                $table->string('HoraRegistro', 5)->nullable();
                $table->unique(['IdProgramacion', 'Fecha', 'HoraInicio', 'HoraFin']);
            });
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('CuposTemp');
    }
}
