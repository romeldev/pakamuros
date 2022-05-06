<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEstadoExamenFisicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_estados_examen_fisico', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 12)->unique();
            $table->boolean('estado')->default(true);
        });
        DB::table('bs_estados_examen_fisico')->insert(
            [
                ['nombre' => 'Pendiente'],
                ['nombre' => 'Aprobado'],
                ['nombre' => 'Desaprobado']
            ]
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_estados_examen_fisico');
    }
}
