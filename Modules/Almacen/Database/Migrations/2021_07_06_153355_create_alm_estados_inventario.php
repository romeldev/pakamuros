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
            $table->string('color');
            $table->string('icon');
        });
        DB::table('alm_estados_inventario')->insert(
            [
                ['nombre' => 'Abierto','color' =>'success','icon' =>''],
                ['nombre' => 'Cerrado','color' =>'error','icon' =>''],
                ['nombre' => 'Oculto','color'  =>'','icon' =>''],
                ['nombre' => 'Anulado','color' =>'','icon' =>''],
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
