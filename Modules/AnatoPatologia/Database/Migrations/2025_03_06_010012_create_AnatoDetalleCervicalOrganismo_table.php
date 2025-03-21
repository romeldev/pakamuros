<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateAnatoDetalleCervicalOrganismoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('AnatoDetalleCervicalOrganismo', function (Blueprint $table) {
            $table->id('IdCervicalOrganismo');
            $table->unsignedBigInteger('IdCervicalInforme')->nullable();
            $table->unsignedBigInteger('IdAnatoOrganismos')->nullable();

            $table->foreign('IdCervicalInforme')->references('IdCervicalInforme')->on('AnatoDetalleCervicalInforme')->onDelete('set null');
            $table->foreign('IdAnatoOrganismos')->references('IdAnatoOrganismos')->on('AnatoOrganismos')->onDelete('set null');
            });
    }

    public function down()
    {
        Schema::connection('sigh')->dropIfExists('AnatoDetalleCervicalOrganismo');
    }
}
