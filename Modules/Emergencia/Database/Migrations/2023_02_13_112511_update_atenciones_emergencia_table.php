<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateAtencionesEmergenciaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('AtencionesEmergencia', function (Blueprint $table) {
            $table->foreignId('IdMedico')->nullable();
            $table->foreignId('IdEvolucion')->nullable();
            $table->datetime('FechaRegistro')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('AtencionesEmergencia', function (Blueprint $table) {
            $table->dropColumn('IdMedico');
            $table->dropColumn('IdEvolucion');
            $table->dropColumn('FechaRegistro');
        });
    }
}
