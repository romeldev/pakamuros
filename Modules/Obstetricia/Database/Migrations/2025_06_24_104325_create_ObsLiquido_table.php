<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsLiquidoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsLiquido', function (Blueprint $table) {
           $table->id('IdLiquido');
            $table->string('Descripcion')->nullable();


        });
           // Insertar valores por defecto
        DB::table('ObsLiquido')->insert([
            ['Descripcion' => 'Sin Pérdida'],
            ['Descripcion' => 'Con Pérdida'],
            ['Descripcion' => 'Abundante'],
            ['Descripcion' => 'Regular'],
            ['Descripcion' => 'Escaso'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsLiquido');
    }
}
