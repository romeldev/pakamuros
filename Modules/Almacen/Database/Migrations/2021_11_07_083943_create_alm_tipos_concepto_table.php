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
        });
        DB::table('alm_tipos_concepto')->insert(
            [
                ['nombre' => 'Caja Chica', 'es_entrada' => true, 'es_salida' => false],
                ['nombre' => 'Prestamo entre almacenes', 'es_entrada' => true, 'es_salida' => true],
                ['nombre' => 'Devolución entre almacenes', 'es_entrada' => true, 'es_salida' => true],
                ['nombre' => 'Consumo', 'es_entrada' => true, 'es_salida' => true],
                ['nombre' => 'Ajuste de inventario', 'es_entrada' => true, 'es_salida' => true],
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
