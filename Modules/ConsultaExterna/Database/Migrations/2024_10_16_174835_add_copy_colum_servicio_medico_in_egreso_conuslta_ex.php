<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddCopyColumServicioMedicoInEgresoConusltaEx extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sigh')->statement('UPDATE Atenciones SET IdMedicoEgreso = IdMedicoIngreso, IdServicioEgreso = IdServicioIngreso 
                        where IdTipoServicio=1 and idEstadoAtencion not in (0,3) and FechaEgreso is not null');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
