<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmisionDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('AdmisionDiagnosticos', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedBigInteger('IdAtencion');
            $table->integer('IdDiagnostico');
            $table->integer('IdClasificacionDx');
            $table->integer('IdSubclasificacionDx');
            //$table->string('Tipo',5);

            $table->index('IdAtencion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('AdmisionDiagnosticos');
    }
}
