<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColExtrasToInsumos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('m_insumos', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('m_insumos', 'FechaBaja')) $table->datetime('FechaBaja')->nullable();
            if (!Schema::connection('sispro')->hasColumn('m_insumos', 'FechaActualiza')) $table->datetime('FechaActualiza')->nullable();
            if (!Schema::connection('sispro')->hasColumn('m_insumos', 'Actualizado')) $table->boolean('Actualizado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('m_insumos', function (Blueprint $table) {
            $table->dropColumn('FechaBaja');
            $table->dropColumn('FechaActualiza');
            $table->dropColumn('Actualizado');
        });
    }
}
