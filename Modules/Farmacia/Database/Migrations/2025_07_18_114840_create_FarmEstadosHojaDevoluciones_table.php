<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateFarmEstadosHojaDevolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('FarmEstadosHojaDevoluciones', function (Blueprint $table) {
            $table->id('IdEstadoDevolucion');
            $table->string('Descripcion', 255)->unique();
            $table->string('Color', 255)->unique();
            $table->boolean('Activo')->default(true);
        });

        DB::connection('sigh')->table('FarmEstadosHojaDevoluciones')->insert([
            ['Descripcion' => 'Pendiente', 'Color' => '#FFF9C4'],
            ['Descripcion' => 'Aprobada', 'Color' => '#C8E6C9'],
            ['Descripcion' => 'Rechazada', 'Color' => '#FFCDD2'],
            ['Descripcion' => 'Completada', 'Color' => '#BBDEFB'],
            ['Descripcion' => 'Anulada', 'Color' => '#CFD8DC'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('FarmMotivosDevoluciones');
    }
}
