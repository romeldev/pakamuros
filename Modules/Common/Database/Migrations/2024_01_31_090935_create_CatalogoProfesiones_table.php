<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Database\Seeders\CatalogoProfesionTableSeeder;

class CreateCatalogoProfesionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CatalogoProfesiones', function (Blueprint $table) {
            $table->id('IdEspecialidad'); //his, susalud
            $table->foreignId('IdColegio')->nullable()->constrained('CatalogoColegios', 'IdColegio');
            $table->string('Descripcion');
            $table->string('CodigoSis')->nullable();
            $table->string('CodigoRefcon')->nullable();
            $table->boolean('EsMedica')->default(true);
        });

        (new CatalogoProfesionTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CatalogoProfesiones');
    }
}
