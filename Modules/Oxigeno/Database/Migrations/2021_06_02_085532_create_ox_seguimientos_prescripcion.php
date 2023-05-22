<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxSeguimientosPrescripcion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_seguimientos_prescripcion', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_atencion');
            $table->unsignedBigInteger('id_empleado');
            $table->date('fecha_reg');
            $table->time('hora_reg');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_seguimientos_prescripcion');
    }
}
