<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\Common\Database\Seeders\CatalogoColegioTableSeeder;

class CreateCatalogoColegiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CatalogoColegios', function (Blueprint $table) {
            $table->id('IdColegio');
            $table->string('Descripcion');
            $table->string('CodigoSis')->nullable();
            $table->string('CodigoRefcon')->nullable();
        });

        (new CatalogoColegioTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CatalogoColegios');
    }
}
