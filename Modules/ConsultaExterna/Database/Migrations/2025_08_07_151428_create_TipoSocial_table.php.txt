<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTipoSocialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TipoSocial', function (Blueprint $table) {
            $table->id('IdTipoSocial');
            $table->string('Descripcion')->nullable();
        });
        DB::table('TipoSocial')->insert([
            ['Descripcion' => 'Ocupación y exposición'],
            ['Descripcion' => 'Hábitos nocivos'],
            ['Descripcion' => 'Vivienda y entornol'],
            ['Descripcion' => 'Situación familiar'],
            ['Descripcion' => 'Condición económica'],
            ['Descripcion' => 'Educación '],
            ['Descripcion' => 'Acceso a servicios'],
            ['Descripcion' => 'Migración'],
            ['Descripcion' => 'Religión o creencias'],
            ['Descripcion' => 'Estilo de vida'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('TipoSocial');
    }
}
