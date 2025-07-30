<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateEnfTipoEdadEscalaTable extends Migration
{
    public function up()
    {
        Schema::create('EnfTipoEdadEscala', function (Blueprint $table) {
            $table->id('IdTipoEdad');
            $table->string('Codigo');
            $table->string('Descripcion');
        });
        // Insertar datos directamente después de la creación de la tabla
        DB::table('EnfTipoEdadEscala')->insert([
            ['Codigo' => 'I', 'Descripcion' => 'Minutos'],//1
            ['Codigo' => 'H', 'Descripcion' => 'Horas'],//2
            ['Codigo' => 'D', 'Descripcion' => 'Días'],//3
            ['Codigo' => 'S', 'Descripcion' => 'Semanas'],//4
            ['Codigo' => 'M', 'Descripcion' => 'Meses'],//5
            ['Codigo' => 'A', 'Descripcion' => 'Años'],//6

        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfTipoEdadEscala');
    }
}
