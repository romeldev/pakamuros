<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCamasConOxigenoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('CamasConOxigeno', function (Blueprint $table) {
            $table->id('IdCamasConOxigeno'); // Clave primaria
            $table->string('Siglas');
            $table->string('Descripcion');
        });

        // Insertar datos iniciales
        DB::connection('sigh')->table('CamasConOxigeno')->insert([
            [
                'Siglas' => 'CPAP',
                'Descripcion' => 'Circuito de Presión Positiva'
            ],
            [
                'Siglas' => 'CAF',
                'Descripcion' => 'Cánula Para Terapia de Alto Flujo'
            ],
            [
                'Siglas' => 'CC',
                'Descripcion' => 'Casco Cefálico'
            ],
            [
                'Siglas' => 'CBN',
                'Descripcion' => 'Cánula Binasal'
            ],
            [
                'Siglas' => 'FL',
                'Descripcion' => 'Flujo Libre'
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('CamasConOxigeno');
    }
}
