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
            $table->string('Petitorio')->nullable();
            $table->string('Unidad')->nullable();
            $table->datetime('FechaBaja')->nullable();
            $table->datetime('FechaActualiza')->nullable();
            $table->boolean('Actualizado')->nullable();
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
