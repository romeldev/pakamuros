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
            $table->string('MetodoEva')->nullable();
            $table->string('OrigenMuestra')->nullable();
            $table->string('CalidadMuestra')->nullable();
            $table->string('Interpretacion')->nullable();
            $table->string('OtrosHallazgos')->nullable();

            $table->foreign('IdInforme')->references('IdInforme')->on('AnatoInformes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleCervicalInforme');
    }
}
