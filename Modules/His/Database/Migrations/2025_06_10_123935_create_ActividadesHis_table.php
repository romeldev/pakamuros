<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActividadesHisTable extends Migration
{

    public function up()
    {
        Schema::create('ActividadesHis', function (Blueprint $table) {
            $table->id('IdActividadHis');
            $table->string('Codigo',10)->index();
            $table->string('Descripcion',450);
            $table->string('Tipo',2);
            $table->string('TipoDescripcion',25);
            $table->boolean('Estado')->default(true);

        });
    }

    public function down()
    {
        Schema::dropIfExists('ActividadesHis');
    }
}
