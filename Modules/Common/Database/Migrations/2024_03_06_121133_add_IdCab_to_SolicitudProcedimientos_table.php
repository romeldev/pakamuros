<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdCabToSolicitudProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('SolicitudProcedimientos', function (Blueprint $table) {
            $table->foreignId('IdCab')->nullable()->references('IdCab')->on('SolicitudProcedimientosCab');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('SolicitudProcedimientos', function (Blueprint $table) {
            $table->dropForeign(['IdCab']);
            $table->dropColumn('IdCab');
        });
    }
}
