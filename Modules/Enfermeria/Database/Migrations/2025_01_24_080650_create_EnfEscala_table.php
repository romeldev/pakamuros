<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfEscalaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfEscala', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Codigo');
            $table->string('Descripcion');
        });

        // Insertar datos directamente después de la creación de la tabla
        DB::table('EnfEscala')->insert([
            ['Codigo' => 'EvaRC', 'Descripcion' => 'Evaluación para Riesgos de Caídas & UPP'],//1
            ['Codigo' => 'ValRA', 'Descripcion' => 'Valoración para Escala Aldrete'],//2
            ['Codigo' => 'ValDE', 'Descripcion' => 'Valoración para Escala BPS'],//3
            ['Codigo' => 'EvaNC', 'Descripcion' => 'Evaluación para Escala de Glasgow'],//4

            ['Codigo' => 'EvaES', 'Descripcion' => 'Evaluación para Escala de Steward'],//5
            ['Codigo' => 'EvaEA', 'Descripcion' => 'Evaluación para Test de Apgar'],//6
            ['Codigo' => 'ValES', 'Descripcion' => 'Valoración para Test de Silverman'],//7

            ['Codigo' => 'ValES', 'Descripcion' => 'Valoración para Test de Capurro'],//8

            ['Codigo' => 'EvaET', 'Descripcion' => 'Evaluación para Escala TISS-28'],//9
            ['Codigo' => 'ValLPP', 'Descripcion' => 'Valoración para Riesgos de Lesiones Por Presión'],//10

        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfEscala');
    }
}
