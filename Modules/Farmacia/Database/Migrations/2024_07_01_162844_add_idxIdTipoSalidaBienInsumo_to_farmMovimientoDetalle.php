<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdxIdTipoSalidaBienInsumoToFarmMovimientoDetalle extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmMovimientoDetalle', function (Blueprint $table) {
            $table->index('IdTipoSalidaBienInsumo', 'IX_IdTipoSalidaBienInsumo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('farmMovimientoDetalle', function (Blueprint $table) {
            $table->dropIndex('IX_IdTipoSalidaBienInsumo');
        });
    }
}
