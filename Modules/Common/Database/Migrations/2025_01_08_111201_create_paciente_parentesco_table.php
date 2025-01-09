<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePacienteParentescoTable extends Migration
{

    public function up()
    {
        Schema::create('PacienteParentesco', function (Blueprint $table) {
            $table->increments('IdParentesco');
            $table->string('Descripcion',60);
            $table->boolean('Activo')->default(true);
        });

        DB::table('PacienteParentesco')->insert([
            ['Descripcion' => 'Padre', 'Activo' => true],
            ['Descripcion' => 'Madre', 'Activo' => true],
            ['Descripcion' => 'Hermano', 'Activo' => true],
            ['Descripcion' => 'Hermana', 'Activo' => true],
            ['Descripcion' => 'Esposo', 'Activo' => true],
            ['Descripcion' => 'Esposa', 'Activo' => true],
            ['Descripcion' => 'Familiar', 'Activo' => true],
            ['Descripcion' => 'Otros', 'Activo' => true],
        ]);
    }


    public function down()
    {
        Schema::dropIfExists('PacienteParentesco');
    }
}
