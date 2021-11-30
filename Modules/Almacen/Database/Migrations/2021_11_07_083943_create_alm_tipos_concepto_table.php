<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmTiposConceptoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_tipos_concepto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
            $table->boolean('es_entrada')->default(false);
            $table->boolean('es_salida')->default(false);
            $table->boolean('req_solicitud')->default(false);
        });
        DB::table('alm_tipos_concepto')->insert(
            [
                ['nombre' => 'Caja Chica', 'es_entrada' => true, 'es_salida' => false, 'req_solicitud' => false],
                ['nombre' => 'Prestamo entre almacenes', 'es_entrada' => true, 'es_salida' => true, 'req_solicitud' => true],
                ['nombre' => 'Devolución entre almacenes', 'es_entrada' => true, 'es_salida' => true, 'req_solicitud' => true],
                ['nombre' => 'Consumo', 'es_entrada' => false, 'es_salida' => true, 'req_solicitud' => false],
                ['nombre' => 'Devolución', 'es_entrada' => true, 'es_salida' => false, 'req_solicitud' => false],
                ['nombre' => 'Ajuste de inventario', 'es_entrada' => true, 'es_salida' => true, 'req_solicitud' => false],
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('alm_tipos_concepto');
    }
}
