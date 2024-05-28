<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdxToFacturacionBienesFinanciamientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->table('FacturacionBienesFinanciamientos', function (Blueprint $table) {
            $table->index('MovNumero', 'idx_FacturacionBienesFinanciamientos_MovNumero');
            $table->index('MovTipo', 'idx_FacturacionBienesFinanciamientos_MovTipo');
            $table->index('idProducto', 'idx_FacturacionBienesFinanciamientos_idProducto');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sigh')->table('FacturacionBienesFinanciamientos', function (Blueprint $table) {
            $table->dropIndex('idx_FacturacionBienesFinanciamientos_MovNumero');
            $table->dropIndex('idx_FacturacionBienesFinanciamientos_MovTipo');
            $table->dropIndex('idx_FacturacionBienesFinanciamientos_idProducto');
        });
    }
}
