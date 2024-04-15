<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterLabConfHisAtencionesDiagnosticosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesDiagnosticos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdHisLab')->nullable();
            $table->unsignedBigInteger('IdHisLab2')->nullable();
            $table->unsignedBigInteger('IdHisLab3')->nullable();

            /*$table->foreign('IdHisLab')->references('Codigo')->on('HisLab');
            $table->foreign('IdHisLab2')->references('Codigo')->on('HisLab');
            $table->foreign('IdHisLab3')->references('Codigo')->on('HisLab');*/
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('AtencionesDiagnosticos', function (Blueprint $table) {
            $table->dropColumn('IdHisLab');
            $table->dropColumn('IdHisLab2');
            $table->dropColumn('IdHisLab3');
        });
    }
}
