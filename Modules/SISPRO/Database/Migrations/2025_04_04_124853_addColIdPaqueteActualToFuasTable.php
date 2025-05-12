<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class addColIdPaqueteActualToFuasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sispro')->table('fuas', function (Blueprint $table) {
            if (!Schema::connection('sispro')->hasColumn('fuas', 'IdPaqueteActual')) {
                $table->foreignId('IdPaqueteActual')->nullable()->constrained('paquetes', 'IdPaquete');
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
        Schema::connection('sispro')->table('paquetes', function (Blueprint $table) {
            if (Schema::connection('sispro')->hasColumn('paquetes', 'IdPaqueteActual')) {
                $table->dropColumn('IdPaqueteActual');
            }
        });
    }

    private function seed()
    {
        $sql = "UPDATE f
            SET f.IdPaqueteActual = pf.IdPaquete
            FROM fuas AS f
            LEFT JOIN paquetes_fuas AS pf ON pf.IdFua = f.IdFua
            WHERE pf.IdPaquete IS NOT NULL;
        ";
        DB::connection('sispro')->statement($sql);
    }
}
