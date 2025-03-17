<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleCervicalCambiosCelTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleCervicalCambiosCel', function (Blueprint $table) {
            $table->id('IdCervicalCambiosCel');
            $table->unsignedBigInteger('IdCervicalInforme')->nullable();
            $table->unsignedBigInteger('IdAnatoCambiosCelulares')->nullable();

            $table->foreign('IdCervicalInforme')->references('IdCervicalInforme')->on('AnatoDetalleCervicalInforme')->onDelete('set null');
            $table->foreign('IdAnatoCambiosCelulares')->references('IdAnatoCambiosCelulares')->on('AnatoCambiosCelulares')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleCervicalCambiosCel');
    }
}
