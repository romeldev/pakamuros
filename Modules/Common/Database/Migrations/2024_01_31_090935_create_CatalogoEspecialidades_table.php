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
            $table->id('IdEspecialidad'); //his, susalud
            $table->foreignId('IdColegio')->nullable()->constrained('CatalogoColegios', 'IdColegio');
            $table->string('Descripcion');
            $table->string('CodigoSis')->nullable();
            $table->string('CodigoRefcon')->nullable();
            $table->boolean('EsMedica')->default(true);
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
