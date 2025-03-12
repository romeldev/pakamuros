<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoAnormalidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoAnormalidades', function (Blueprint $table) {
            $table->id('IdAnatoAnormalidades');
            $table->string('Descripcion')->nullable();
        });
        // Insertar datos directamente después de la creación de la tabla
        DB::connection('sigh')->table('AnatoAnormalidades')->insert([
            ['Descripcion' => 'Células escamosas atípicas de significado indeterminado (ASC - US)'],//1
            ['Descripcion' => 'Células escamosas atípicas, NO se puede excluir una lesión de alto grado (ASC - H)'],//2
            ['Descripcion' => 'Infección por PVH: Lesión Escamosa Intraepiteleal de BAJO GRADO'],//3
            ['Descripcion' => 'Displasia Leve (NIC I): Lesión Escamosa Intraepiteleal de BAJO GRADO'],//4
            ['Descripcion' => 'Displasia Moderada (NIC II): Lesión Escamosa Intraepiteleal de ALTO GRADO'],//5
            ['Descripcion' => 'Displasia Severa (NIC III): Lesión Escamosa Intraepiteleal de ALTO GRADO'],//6
            ['Descripcion' => 'Carcinoma In Situ (NIC III): Lesión Escamosa Intraepiteleal de ALTO GRADO'],//7
            ['Descripcion' => 'Carcinoma de células escamosas'],//8
            ['Descripcion' => 'Células glandulares atípicas (AGC)'],//9
            ['Descripcion' => 'Adenocarcinoma cervical In Situ'],//10
            ['Descripcion' => 'Adenocarcinoma'],//11
            ['Descripcion' => 'Otros Hallazgos'],//12
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoAnormalidades');
    }
}
