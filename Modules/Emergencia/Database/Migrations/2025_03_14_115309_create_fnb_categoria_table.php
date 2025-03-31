<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateFnbCategoriaTable extends Migration
{

    public function up()
    {
        Schema::create('FbCategorias', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Descripcion')->unique();
            $table->boolean('Active')->default(true);
        });

        DB::table('FbCategorias')->insert($this->getData());
    }

    public function down()
    {
        Schema::dropIfExists('FbCategorias');
    }

    public function getData()
    {
        return [
            ['Descripcion' => 'Volumen'],
            ['Descripcion' => 'Frecuencia'],
            ['Descripcion' => 'Características'],
            ['Descripcion' => 'Consistencia'],
            ['Descripcion' => 'Características Especiales'],
        ];
    }
}
