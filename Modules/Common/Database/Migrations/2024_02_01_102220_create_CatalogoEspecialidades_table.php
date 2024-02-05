<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Database\Seeders\CatalogoEspecialidadTableSeeder;

class CreateCatalogoEspecialidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CatalogoEspecialidades', function (Blueprint $table) {
            $table->id('IdEspecialidad');
            $table->string('Descripcion');
            $table->string('IdEspecialidadSis')->nullable();
            $table->string('IdEspecialidadRefcon')->nullable();
        });

        (new CatalogoEspecialidadTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CatalogoEspecialidades');
    }
}
