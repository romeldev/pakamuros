<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxMotivosMovimientoContenedorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_motivos_movimiento_contenedor', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        DB::table('ox_motivos_movimiento_contenedor')->insert([
            ['name' => 'CONSUMO INTERNO'],
            ['name' => 'VENTA'],
            ['name' => 'DONACIÓN'],
            ['name' => 'TRANSFERENCIA'],
            ['name' => 'DEVOLUCIÓN AL ALMACEN'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_motivos_movimiento_contenedor');
    }
}
