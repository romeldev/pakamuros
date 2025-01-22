<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEstadosHisTable extends Migration
{

    public function up()
    {
        Schema::create('HisEstados', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Descripcion',30);
            $table->string('Color',20)->nullable();
        });

    }


    public function down()
    {
        Schema::dropIfExists('HisEstados');
    }
}
