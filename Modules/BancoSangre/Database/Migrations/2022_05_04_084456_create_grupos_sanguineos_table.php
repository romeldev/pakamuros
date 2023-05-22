<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateGruposSanguineosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_grupos_sanguineos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('estado')->default(true);
        });
        DB::table('bs_grupos_sanguineos')->insert([
            ['nombre' => 'A RH POSITIVO', 'estado' => true],
            ['nombre' => 'A RH NEGATIVO', 'estado' => true],
            ['nombre' => 'B RH POSITIVO', 'estado' => true],
            ['nombre' => 'B RH NEGATIVO', 'estado' => true],
            ['nombre' => 'AB RH POSITIVO', 'estado' => true],
            ['nombre' => 'AB RH NEGATIVO', 'estado' => true],
            ['nombre' => 'O RH POSITIVO', 'estado' => true],
            ['nombre' => 'O RH NEGATIVO', 'estado' => true],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_grupos_sanguineos');
    }
}
