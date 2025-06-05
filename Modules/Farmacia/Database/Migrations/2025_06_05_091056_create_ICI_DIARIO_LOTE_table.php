<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateICIDIARIOLOTETable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('ICI_DIARIO_LOTE', function (Blueprint $table) {
            $table->id('ID');
            $table->unsignedBigInteger('CODIGO_EJE');
            $table->unsignedBigInteger('CODIGO_PRE');
            $table->unsignedBigInteger('TIPOSUM');
            $table->unsignedBigInteger('PERIODO');
            $table->unsignedBigInteger('CODIGO_MED');
            $table->decimal('PRECIO_ADQUISICION', 15, 6);
            $table->decimal('PRECIO_OPERACION', 15, 6);
            $table->unsignedBigInteger('SALDO');
            $table->unsignedBigInteger('INGRE');
            $table->unsignedBigInteger('REINGRE');
            $table->unsignedBigInteger('VENTA');
            $table->unsignedBigInteger('SIS');
            $table->unsignedBigInteger('INTERSAN');
            $table->unsignedBigInteger('FAC_PERD');
            $table->unsignedBigInteger('DEFNAC');
            $table->unsignedBigInteger('EXO');
            $table->unsignedBigInteger('SOAT');
            $table->unsignedBigInteger('CREDHOSP');
            $table->unsignedBigInteger('OTR_CONV');
            $table->unsignedBigInteger('DEVOL');
            $table->unsignedBigInteger('VENCIDO');
            $table->unsignedBigInteger('MERMA');
            $table->unsignedBigInteger('DISTRI');
            $table->unsignedBigInteger('TRANSF');
            $table->unsignedBigInteger('VENTAINST');
            $table->unsignedBigInteger('DEV_VEN');
            $table->unsignedBigInteger('DEV_MERMA');
            $table->unsignedBigInteger('OTRAS_SAL');
            $table->unsignedBigInteger('TOTAL');
            $table->unsignedBigInteger('STOCK_FIN');
            $table->unsignedBigInteger('FEC_EXP')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->dropIfExists('ICI_DIARIO_LOTE');
    }
}
