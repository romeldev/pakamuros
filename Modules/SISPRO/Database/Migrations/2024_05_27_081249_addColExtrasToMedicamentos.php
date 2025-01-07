<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColExtrasToMedicamentos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('m_medicamentos', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('m_medicamentos', 'Petitorio')) $table->string('Petitorio')->nullable();
            if (!Schema::connection('sispro')->hasColumn('m_medicamentos', 'Unidad')) $table->string('Unidad')->nullable();
            if (!Schema::connection('sispro')->hasColumn('m_medicamentos', 'FechaBaja')) $table->datetime('FechaBaja')->nullable();
            if (!Schema::connection('sispro')->hasColumn('m_medicamentos', 'FechaActualiza')) $table->datetime('FechaActualiza')->nullable();
            if (!Schema::connection('sispro')->hasColumn('m_medicamentos', 'Actualizado')) $table->boolean('Actualizado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('m_medicamentos', function (Blueprint $table) {
            $table->dropColumn('Petitorio');
            $table->dropColumn('Unidad');
            $table->dropColumn('FechaBaja');
            $table->dropColumn('FechaActualiza');
            $table->dropColumn('Actualizado');
        });
    }
}
