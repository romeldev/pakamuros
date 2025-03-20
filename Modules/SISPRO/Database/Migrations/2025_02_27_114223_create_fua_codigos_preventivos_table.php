<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFuaCodigosPreventivosTable extends Migration
{

    public function up()
    {
        Schema::connection('sispro')->create('fuas_servicios_adicionales', function (Blueprint $table) {
            $table->unsignedBigInteger('IdFua');
            $table->string('Codigo');
            $table->primary(['IdFua','Codigo']);

            $table->foreign('IdFua')->references('IdFua')->on('fuas');
        });
    }

    public function down()
    {
        Schema::connection('sispro')->dropIfExists('fuas_servicios_adicionales');
    }
}
