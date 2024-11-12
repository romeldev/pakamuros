<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDiagnosticosMuerteFetal extends Migration
{

    public function up()
    {
        Schema::create('EnfDiagnosticosMuerteFetal', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdNacimiento');
            $table->integer('IdDiagnostico');
            $table->integer('IdSubclasificacionDx');
            $table->integer('IdOrdenDx');

            $table->index('IdNacimiento');
        });
    }


    public function down()
    {
        Schema::dropIfExists('EnfDiagnosticosMuerteFetal');
    }
}
