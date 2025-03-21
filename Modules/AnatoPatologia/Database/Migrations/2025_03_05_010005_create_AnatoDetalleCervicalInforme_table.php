<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleCervicalInformeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleCervicalInforme', function (Blueprint $table) {
            $table->id('IdCervicalInforme');
            $table->unsignedBigInteger('IdInforme')->nullable();
            $table->unsignedBigInteger('IdAnatoMetodoEvaluacion')->nullable();
            $table->unsignedBigInteger('IdAnatoOrigenMuestra')->nullable();
            $table->string('CalidadMuestra')->nullable();
            $table->string('MotivoSatis')->nullable();
            $table->string('ComponenteEndo')->nullable();
            $table->boolean('Negativo')->nullable();
            $table->unsignedBigInteger('IdAnatoAnormalidades')->nullable();
            $table->string('OtrosHallazgos')->nullable();
            $table->integer('IdUsuario')->nullable();
            $table->dateTime('FechaRegistro')->nullable();
            $table->timestamps();

            $table->foreign('IdInforme')->references('IdInforme')->on('AnatoInformes')->onDelete('set null');
            $table->foreign('IdAnatoOrigenMuestra')->references('IdAnatoOrigenMuestra')->on('AnatoOrigenMuestra')->onDelete('set null');
            $table->foreign('IdAnatoMetodoEvaluacion')->references('IdAnatoMetodoEvaluacion')->on('AnatoMetodoEvaluacion')->onDelete('set null');
            $table->foreign('IdAnatoAnormalidades')->references('IdAnatoAnormalidades')->on('AnatoAnormalidades')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleCervicalInforme');
    }
}
