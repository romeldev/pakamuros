<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRespuestaHisTable extends Migration
{

    public function up()
    {
        Schema::create('HisRespuesta', function (Blueprint $table) {
            $table->unsignedBigInteger('Id')->primary();
            $table->text('Trama');
            $table->string('Respuesta');
        });
    }

    public function down()
    {
        Schema::dropIfExists('HisRespuesta');
    }
}
