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
            ['Descripcion' => 'Ninguna'],//1
            ['Descripcion' => 'Células escamosas atípicas de significado indeterminado (ASC - US)'],//2
            ['Descripcion' => 'Células escamosas atípicas, NO se puede excluir una lesión de alto grado (ASC - H)'],//3
            ['Descripcion' => 'Infección por PVH: Lesión Escamosa Intraepiteleal de BAJO GRADO'],//4
            ['Descripcion' => 'Displasia Leve (NIC I): Lesión Escamosa Intraepiteleal de BAJO GRADO'],//5
            ['Descripcion' => 'Displasia Moderada (NIC II): Lesión Escamosa Intraepiteleal de ALTO GRADO'],//6
            ['Descripcion' => 'Displasia Severa (NIC III): Lesión Escamosa Intraepiteleal de ALTO GRADO'],//7
            ['Descripcion' => 'Carcinoma In Situ (NIC III): Lesión Escamosa Intraepiteleal de ALTO GRADO'],//8
            ['Descripcion' => 'Carcinoma de células escamosas'],//9
            ['Descripcion' => 'Células glandulares atípicas (AGC)'],//10
            ['Descripcion' => 'Adenocarcinoma cervical In Situ'],//11
            ['Descripcion' => 'Adenocarcinoma'],//12
            ['Descripcion' => 'Otros Hallazgos'],//13
        ]);
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoAnormalidades');
    }
}
