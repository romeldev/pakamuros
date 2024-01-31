<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIndexToFarmMovimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('farmMovimientoDetalle', function (Blueprint $table) {
            $table->index('MovNumero', 'FarmMovimientos_MovNumero_idx');
            $table->index('MovTipo', 'FarmMovimientos_MovTipo_idx');
            $table->index('DocumentoNumero', 'FarmMovimientos_DocumentoNumero_idx');
            $table->index('RegistroSanitario', 'FarmMovimientos_RegistroSanitario_idx');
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
            $table->dropIndex('FarmMovimientos_MovNumero_idx');
            $table->dropIndex('FarmMovimientos_MovTipo_idx');
            $table->dropIndex('FarmMovimientos_DocumentoNumero_idx');
            $table->dropIndex('FarmMovimientos_RegistroSanitario_idx');
        });
    }
}
