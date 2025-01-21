<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateHisTiposActividadTable extends Migration
{

    public function up()
    {
        Schema::create('HisTiposActividad', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Tipo',8);
            $table->string('Descripcion',80);
        });

        DB::table('HisTiposActividad')->insert([
            ['Tipo' => 'CX', 'Descripcion' => 'Diagnóstico (CIEX)'],
            ['Tipo' => 'CP', 'Descripcion' => 'Procedimiento (CPT)'],
            ['Tipo' => 'PL', 'Descripcion' => 'Prueba de Laboratorio'],
            ['Tipo' => 'EX', 'Descripcion' => 'Dx. por Imágenes'],
        ]);

    }

    public function down()
    {
        Schema::dropIfExists('HisTiposActividad');
    }
}
