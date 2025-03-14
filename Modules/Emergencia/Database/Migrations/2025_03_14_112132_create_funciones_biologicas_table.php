<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFuncionesBiologicasTable extends Migration
{

    public function up()
    {
        Schema::create('FuncionesBiologicas', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Descripcion',100);
            $table->boolean('Activo')->default(true);
        });
    }

    public function down()
    {
        Schema::dropIfExists('funciones_biologicas');
    }
}
