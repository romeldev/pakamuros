<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuaAtencionesInsumosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fua_atenciones_insumos', function (Blueprint $table) {
            $table->foreignId('IdFuaAtencion')->constrained('fua_atenciones', 'IdFuaAtencion');
            $table->string('Codigo');
            $table->integer('CantidadPrescrita');
            $table->integer('CantidadEntregada');
            $table->decimal('PrecioUnitario');
            $table->integer('NumeroDx')->nullable();
            $table->string('CodigoDx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fua_atenciones_insumos');
    }
}
