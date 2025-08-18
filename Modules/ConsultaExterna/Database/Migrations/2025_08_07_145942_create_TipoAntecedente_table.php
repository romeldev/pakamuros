<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTipoAntecedenteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TipoAntecedente', function (Blueprint $table) {
            $table->id('IdTipoAntecedente');
            $table->string('Descripcion')->nullable();
        });
        DB::table('TipoAntecedente')->insert([
            ['Descripcion' => 'Patológicos'],
            ['Descripcion' => 'Familiares'],
            ['Descripcion' => 'Quirúrgicos'],
            ['Descripcion' => 'Ginecológicos'],
            ['Descripcion' => 'Obstétricos'],
            ['Descripcion' => 'Alergias '],
            ['Descripcion' => 'Neuropsiquitricos'],
            ['Descripcion' => 'Sociales'],
            ['Descripcion' => 'Fisiológicos'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('TipoAntecedente');
    }
}
