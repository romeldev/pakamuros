<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Modules\SISPRO\Database\Seeders\DiccionarioTramaTableSeeder;
use Modules\SISPRO\Models\Maestra\DiccionarioTrama;

class CreateDiacionarioTramasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->create('diacionario_tramas', function (Blueprint $table) {
            $table->id('IdDiccionario');
            $table->string('Grupo');
            $table->integer('Indice');
            $table->string('Tamano')->nullable();
            $table->string('Obligatorio')->nullable();
            $table->string('Formato')->nullable();
            $table->string('Descripcion')->nullable();
            $table->text('Observacion')->nullable();
        });

        (new DiccionarioTramaTableSeeder())->run();

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->dropIfExists('diacionario_tramas');
    }
}
