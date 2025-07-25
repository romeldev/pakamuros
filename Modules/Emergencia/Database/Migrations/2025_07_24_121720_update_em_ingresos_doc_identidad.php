<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateEmIngresosDocIdentidad extends Migration
{
    public function up()
    {
        // Actualizar los registros existentes
        DB::table('em_ingresos')
            ->where('IdDocIdentidad', 0)
            ->update([
                'NroDocumento' => DB::raw('IdIngreso')
            ]);
    }

    public function down()
    {
        // Revertir la actualización
        DB::table('em_ingresos')
            ->where('IdDocIdentidad', 0)
            ->whereColumn('NroDocumento', 'IdIngreso')
            ->update([
                'NroDocumento' => null // o el valor original si lo conoces
            ]);
    }
}
