<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEquipoMonitorBombaToCorteCamaDetalleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('CorteCamaDetalle', function (Blueprint $table) {
            $table->unsignedBigInteger('IdPaciente')->nullable();
            $table->boolean('EquipoMulti')->nullable();
            $table->boolean('MonitorFetal')->nullable();
            $table->boolean('BombaInfusion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('CorteCamaDetalle', function (Blueprint $table) {
            $table->dropColumn('IdPaciente');
            $table->dropColumn('EquipoMulti');
            $table->dropColumn('MonitorFetal');
            $table->dropColumn('BombaInfusion');
        });
    }
}
