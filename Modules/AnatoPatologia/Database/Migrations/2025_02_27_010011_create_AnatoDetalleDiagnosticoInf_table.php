<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleDiagnosticoInfTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleDiagnosticoInf', function (Blueprint $table) {
            $table->id('IdAnatoDetalleDiagnosticoInf');
            $table->unsignedBigInteger('IdCitologiaInforme')->nullable();
            $table->integer('IdDiagnostico')->nullable();
            $table->string('Descripcion')->nullable();
            $table->string('Codigo')->nullable();
            $table->string('Tipo')->nullable();

            $table->foreign('IdCitologiaInforme')->references('IdCitologiaInforme')->on('AnatoDetalleCitologiaInforme')->onDelete('set null');
            // $table->foreign('IdDiagnostico')->references('IdDiagnostico')->on('Diagnosticos')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleDiagnosticoInf');
    }
}
