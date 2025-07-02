<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRecepcionToFarmMovimientoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmMovimiento', function (Blueprint $table) {
            $table->foreignId('IdEstadoRecepcion')->nullable()->constrained('FarmEstadosRecepcion', 'IdEstado');
            $table->text('MotivoRechazo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //remove farmmovimiento_idestadorecepcion_foreign
        Schema::connection('sigh')->table('farmMovimiento', function (Blueprint $table) {
            $table->dropForeign(['IdEstadoRecepcion']);
        });
        Schema::connection('sigh')->table('farmMovimiento', function (Blueprint $table) {
            $table->dropColumn('IdEstadoRecepcion');
            $table->dropColumn('MotivoRechazo');
        });
    }
}
