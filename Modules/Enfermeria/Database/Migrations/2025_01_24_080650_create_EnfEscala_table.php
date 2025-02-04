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
            ['Codigo' => 'EvaRis', 'Descripcion' => 'Evaluación de Riesgos de Caídas'],
            ['Codigo' => 'ValAld', 'Descripcion' => 'Valoración de Aldrete'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('EnfEscala');
    }
}
