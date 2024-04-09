<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFkToFarmMovimientoVentas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmMovimientoVentas', function (Blueprint $table) {
            $table->foreign('idPrescriptor')->references('IdMedico')->on('Medicos');
            $table->foreign('idCuentaAtencion')->references('IdCuentaAtencion')->on('FacturacionCuentasAtencion');
            // $table->foreign('idReceta')->references('idReceta')->on('RecetaCabecera');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmMovimientoVentas', function (Blueprint $table) {
            $table->dropForeign(['idPrescriptor']);
            $table->dropForeign(['idCuentaAtencion']);
            // $table->dropForeign(['idReceta']);
        });
    }
}
