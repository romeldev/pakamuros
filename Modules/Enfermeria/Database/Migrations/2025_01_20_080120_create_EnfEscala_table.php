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
    {   if (!Schema::hasTable('EnfEscala')) {
        Schema::create('EnfEscala', function (Blueprint $table) {
            $table->id('Id');
            $table->string('Codigo');
            $table->string('Descripcion');
        });

        // Insertar datos directamente después de la creación de la tabla
        DB::table('EnfEscala')->insert([
            ['Codigo' => 'EvaRC', 'Descripcion' => 'Evaluación para Riesgos de Caídas'],//1
            ['Codigo' => 'EvaUPP', 'Descripcion' => 'Evaluación para UPP'],//2
            ['Codigo' => 'ValEA', 'Descripcion' => 'Valoración de Escala Aldrete'],//3
            ['Codigo' => 'ValBPS', 'Descripcion' => 'Valoración de Escala BPS'],//4
            ['Codigo' => 'EvaEG', 'Descripcion' => 'Evaluación para Escala de Glasgow'],//5

            ['Codigo' => 'EvaES', 'Descripcion' => 'Evaluación para Escala de Steward'],//6
            ['Codigo' => 'EvaTA', 'Descripcion' => 'Evaluación para Test de Apgar'],//7
            ['Codigo' => 'ValTS', 'Descripcion' => 'Valoración de Test de Silverman'],//8

            ['Codigo' => 'ValTC', 'Descripcion' => 'Valoración de Test de Capurro'],//9

            ['Codigo' => 'ValEC', 'Descripcion' => 'Valoración de Escala de ECOG'],//10
            ['Codigo' => 'ValEB', 'Descripcion' => 'Valoración de Escala de Bromage'],//11
            ['Codigo' => 'ValER', 'Descripcion' => 'Valoración de Escala de Ramsay'],//12
            ['Codigo' => 'EvaER', 'Descripcion' => 'Evaluación para Escala de RASS'],//13

            ['Codigo' => 'EvaEAV', 'Descripcion' => 'Evaluación para Escala Análoga Visual'],//14
            ['Codigo' => 'EvaFEM', 'Descripcion' => 'Evaluación para Flebitis'],//15
            ['Codigo' => 'ValLPU', 'Descripcion' => 'Valoración de Riesgos de LPP en UCI'],//16
            ['Codigo' => 'ValPIP', 'Descripcion' => 'Valoración de Dolor - Premature Infant Pain Profile'],//17
            ['Codigo' => 'EvaETI', 'Descripcion' => 'Evaluación para Escala TISS-28'],//18

        ]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('EnfEscala');
    }
}
