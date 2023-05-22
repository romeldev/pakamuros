<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateHospitalizacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_sigh')->create('Hospitalizaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('IdPaciente');
            $table->date('FechaIngreso');
            $table->time('HoraIngreso');
            $table->date('FechaEgreso')->nullable();
            $table->time('HoraEgreso')->nullable();
            $table->unsignedBigInteger('IdServicioIngreso');
            $table->unsignedBigInteger('IdServicioEgreso');
            $table->unsignedBigInteger('IdCamaIngreso')->nullable();
            $table->unsignedBigInteger('IdCamaEgreso')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_sigh')->dropIfExists('Hospitalizaciones');
    }
}
