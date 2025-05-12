<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class addColActivoMEstadosFuaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('m_estados_fua', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('m_estados_fua', 'Activo')) {
                $table->boolean('Activo')->default(true)->after('Descripcion');
            }
        });

        $this->seed();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sispro')->table('m_estados_fua', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('m_estados_fua', 'Activo')) {
                $table->dropColumn('Activo');
            }
        });
    }

    private function seed()
    {
        $sql = "UPDATE m_estados_fua SET Activo = 0 WHERE IdEstado in (3, 4)";
        DB::connection('sispro')->statement($sql);
    }
}
