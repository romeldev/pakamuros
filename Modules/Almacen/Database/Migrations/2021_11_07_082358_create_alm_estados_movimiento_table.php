<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAlmEstadosMovimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('alm_estados_movimiento', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('color');
            $table->string('icon');
        });
        DB::table('alm_estados_movimiento')->insert(
            [
                ['nombre' => 'Registrado','color' =>'success','icon' =>''],
                ['nombre' => 'Anulado','color'    =>'error','icon' =>''],
                ['nombre' => 'Oculto','color'     =>'','icon' =>'mdi-eye-off-outline'],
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
        Schema::dropIfExists('alm_estados_movimiento');
    }
}
