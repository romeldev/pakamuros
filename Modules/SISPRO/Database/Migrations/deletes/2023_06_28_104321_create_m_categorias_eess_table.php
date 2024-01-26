<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\CategoriaEessTableSeeder;

class CreateMCategoriasEessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('m_categorias_eess', function (Blueprint $table) {
            $table->string('IdCategoriaEess')->primary();
            $table->string('Descripcion');
            $table->string('Nivel');
            $table->string('Abreviatura')->nullable();
        });

        (new CategoriaEessTableSeeder())->run();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('m_categorias_eess');
    }
}
