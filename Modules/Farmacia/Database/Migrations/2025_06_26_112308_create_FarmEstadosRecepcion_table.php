<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFarmEstadosRecepcionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FarmEstadosRecepcion', function (Blueprint $table) {
            $table->id('IdEstado');
            $table->string('Descripcion');
            $table->string('Color')->default('#000000'); // Default color black
        });

        DB::connection('sigh')->table('FarmEstadosRecepcion')->insert([
            ['Descripcion' => 'Pendiente', 'Color' => '#FFA500'], // Orange
            ['Descripcion' => 'Recepcionado', 'Color' => '#008000'], // Green
            ['Descripcion' => 'Rechazado', 'Color' => '#FF0000'], // Red
            ['Descripcion' => 'Anulado', 'Color' => '#0000FF'], // Blue
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FarmEstadosRecepcion');
    }
}
