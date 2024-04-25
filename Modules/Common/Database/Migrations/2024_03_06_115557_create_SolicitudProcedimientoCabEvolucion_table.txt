<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Models\SolicitudProcedimientoCabEvolucion;

class CreateSolicitudProcedimientoCabEvolucionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('SolicitudProcedimientoCabEvolucion', function (Blueprint $table) {
            $table->bigIncrements('IdEvolucion');
            $table->string('Descripcion', 50);
        });
        SolicitudProcedimientoCabEvolucion::insert([
            ['Descripcion' => 'Favorable'],
            ['Descripcion' => 'Estacionario'],
            ['Descripcion' => 'Desfavorable'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('SolicitudProcedimientoCabEvolucion');
    }
}
