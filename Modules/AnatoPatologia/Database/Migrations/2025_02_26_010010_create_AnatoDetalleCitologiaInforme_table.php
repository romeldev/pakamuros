<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleCitologiaInformeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleCitologiaInforme', function (Blueprint $table) {
            $table->id('IdCitologiaInforme');
            $table->unsignedBigInteger('IdInforme')->nullable();
            // $table->string('DiagnosticoInf')->nullable();
            $table->string('DescripcionMicro')->nullable();
            $table->string('DescripcionMacro')->nullable();

            $table->foreign('IdInforme')->references('IdInforme')->on('AnatoInformes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleCitologiaInforme');
    }
}
