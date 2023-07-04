<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFuaResumenDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('fua_resumen_detalles', function (Blueprint $table) {
            $table->foreignId('IdResumen')->constrained('fua_resumenes', 'IdResumen');
            $table->foreignId('IdFuaAtencion')->constrained('fua_atenciones', 'IdFuaAtencion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fua_resumen_detalles');
    }
}
