<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePacienteVinculoRolTable extends Migration
{

    public function up()
    {
        Schema::create('PacienteVinculoRol', function (Blueprint $table) {
            $table->increments('IdVinculoRol');
            $table->string('Descripcion',60);
            $table->boolean('Activo')->default(true);
        });

        DB::table('PacienteVinculoRol')->insert([
            ['Descripcion' => 'Tutor', 'Activo' => true],
            ['Descripcion' => 'Responsable', 'Activo' => true],
            ['Descripcion' => 'Representante Legal', 'Activo' => true],
            ['Descripcion' => 'Otros', 'Activo' => true],
        ]);

        
    }

    public function down()
    {
        Schema::dropIfExists('PacienteVinculoRol');
    }
}
