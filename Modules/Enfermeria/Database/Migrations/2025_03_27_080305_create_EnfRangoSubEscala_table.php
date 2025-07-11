<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfRangoSubEscalaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   if (!Schema::hasTable('EnfRangoSubEscala')) {
        Schema::create('EnfRangoSubEscala', function (Blueprint $table) {
            $table->id('IdRango');
            $table->string('Descripcion');
            $table->unsignedBigInteger('IdSubescala')->nullable();
            $table->float('Menor', 10, 2);
            $table->float('Mayor', 10, 2);
            $table->string('Color');

            $table->foreign('IdSubescala')->references('IdSubescala')->on('EnfSubEscala')->onDelete('set null');
        });

        // Insertar datos directamente después de la creación de la tabla
        $rangos = [
            ['Alto Riesgo', 1, 3, 5, '#e60000'],
            ['Mediano Riesgo', 1, 1, 2, '#ffa000'],
            ['Bajo Riesgo', 1, 0, 0, '#1ec83c'],
            ['Alto Riesgo', 2, 1, 11, '#e60000'],
            ['Evidente Riesgo de Úlcera/Posible Formación', 2, 12, 14, '#ffa000'],
            ['Bajo Riesgo', 2, 15, 30, '#1ec83c'],
            ['Sin Riesgo', 3, 0, 6, '#1ec83c'],
            ['Riesgo Bajo', 3, 7, 11, '#ffa000'],
            ['Riesgo Alto', 3, 12, 30, '#e60000'],
            ['Riesgo Alto', 4, 0, 12, '#e60000'],
            ['Riesgo Moderado', 4, 13, 14, '#ffa000'],
            ['Riesgo Bajo', 4, 15, 30, '#1ec83c'],
            ['Disponible para ALTA', 5, 9, 30, '#1ec83c'],
            ['NO disponible para ALTA', 5, 0, 8, '#e60000'],
            ['Objetivo', 6, 0, 5, '#1ec83c'],
            ['Presencia de Dolor', 6, 6, 7, '#ffa000'],
            ['Dolor Inaceptable', 6, 8, 30, '#e60000'],
            ['Lesión Leve', 7, 14, 30, '#1ec83c'],
            ['Lesión Moderada', 7, 9, 13, '#ffa000'],
            ['Lesión Grave', 7, 0, 8, '#e60000'],
            ['Normal', 9, 7, 10, '#1ec83c'],
            ['Depresión Moderada', 9, 4, 6, '#ffa000'],
            ['Depresión Severa', 9, 0, 3, '#e60000'],
            ['Dificultad respiratoria leve', 10, 0, 3, '#1ec83c'],
            ['Dificultad respiratoria moderada', 10, 4, 6, '#ffa000'],
            ['Dificultad respiratoria severa', 10, 7, 30, '#e60000'],
            ['Postmaduro (Semanas)', 11, 42, 50, '#fae600'],
            ['A término (Semanas)', 11, 37, 41, '#1ec83c'],
            ['Prematuro Leve (Semanas)', 11, 35, 36, '#ffa000'],
            ['Prematuro Moderado (Semanas)', 11, 32, 34, '#a08264'],
            ['Prematuro Extremo (Semanas)', 11, 0, 31, '#e60000'],
            ['Mínimo Riesgo', 18, 0, 6.5, '#1ec83c'],
            ['Máximo Riesgo', 18, 7, 15.5, '#ffa000'],
            ['Mayor Riesgo', 18, 16, 30, '#e60000'],
            ['Dolor Leve', 19, 0, 6, '#1ec83c'],
            ['Dolor Moderado', 19, 7, 11, '#ffa000'],
            ['Dolor Intenso', 19, 12, 30, '#e60000'],
            ['En Observación', 20, 0, 9, '#1ec83c'],
            ['Vigilancia Activa', 20, 10, 19, '#ffa000'],
            ['Vigilancia Intensiva', 20, 20, 39, '#a08264'],
            ['Terapéutica Intensiva', 20, 40, 80, '#e60000'],
        ];

        foreach ($rangos as $rango) {
            DB::table('EnfRangoSubEscala')->insert([
                'Descripcion' => $rango[0],
                'IdSubescala' => $rango[1],
                'Menor' => $rango[2],
                'Mayor' => $rango[3],
                'Color' => $rango[4],
            ]);
        }
        }
    }

    public function down()
    {
        Schema::dropIfExists('EnfRangoSubEscala');
    }
}
