<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNotacreditoToCajaDevoluciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv_sigh')->table('CajaDevoluciones', function (Blueprint $table) {

            $table->string('IdGestionCaja')
                ->after('motivo')
                ->nullable()
                ->comment('IdGestionCaja de cuando sucede anulacion o devolucion');

            $table->unsignedInteger('IdEstadoComprobante')
                ->after('IdGestionCaja')
                ->nullable();

            $table->string('notaCreditoNumero')
                ->after('IdEstadoComprobante')
                ->nullable()
                ->comment('Serie y correlativo de nota de credito generada');


            $table->string('external_id')
                ->after('notaCreditoNumero')
                ->nullable()
                ->comment('External ID en componente facturador');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv_sigh')->table('CajaDevoluciones', function (Blueprint $table) {
            $table->dropColumn('IdGestionCaja');
            $table->dropColumn('notaCreditoNumero');
            $table->dropColumn('IdEstadoComprobante');
            $table->dropColumn('external_id');
        });
    }
}
