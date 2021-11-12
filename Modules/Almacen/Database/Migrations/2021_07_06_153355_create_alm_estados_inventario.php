<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlmEstadosInventario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_estados_inventario', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
        });
        DB::table('alm_estados_inventario')->insert(
            [
                ['nombre' => 'Abierto'],
                ['nombre' => 'Cerrado'],
                ['nombre' => 'Oculto'],
                ['nombre' => 'Anulado'],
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
        Schema::dropIfExists('alm_estados_inventario');
    }
}
