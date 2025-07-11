<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCamasConVentiladorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('CamasConVentilador', function (Blueprint $table) {
            $table->id('IdCamasConVentilador'); // Clave primaria
            $table->string('Siglas');
            $table->string('Descripcion');
        });

            // Insertar datos iniciales
        DB::connection('sigh')->table('CamasConVentilador')->insert([
            [
                'Siglas' => 'VMC',
                'Descripcion' => 'Ventilación Mecánica Convencional'
            ],
            [
                'Siglas' => 'VAFO',
                'Descripcion' => 'Ventilación Mecánica de Alta Frecuencia'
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
        Schema::connection('sigh')->dropIfExists('CamasConVentilador');
    }
}
