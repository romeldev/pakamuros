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
            ['Descripcion' => 'Pendiente', 'Color' => '#FFC107'],
            ['Descripcion' => 'Aprobada', 'Color' => '#28A745'],
            ['Descripcion' => 'Rechazada', 'Color' => '#DC3545'],
            ['Descripcion' => 'Completada', 'Color' => '#007BFF'],
            ['Descripcion' => 'Anulada', 'Color' => '#6C757D'],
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
