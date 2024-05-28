<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\SolicitudProcedimientoCabEstado;

class CreateSolicitudProcedimientoCabEstadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('SolicitudProcedimientoCabEstados', function (Blueprint $table) {
            $table->bigIncrements('IdEstado');
            $table->string('Descripcion', 50);
        });
        SolicitudProcedimientoCabEstado::insert([
            ['Descripcion' => 'Registrado'],
            ['Descripcion' => 'Finalizado'],
            ['Descripcion' => 'Procesando'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('SolicitudProcedimientoCabEstados');
    }
}
