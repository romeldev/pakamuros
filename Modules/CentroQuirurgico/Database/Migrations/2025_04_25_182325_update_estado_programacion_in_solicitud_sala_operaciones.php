<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateEstadoProgramacionInSolicitudSalaOperaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         
        // Actualizar donde NO existe programación
        DB::table('cqx_solicitud_sala_operaciones as so')
            ->leftJoin('cqx_programaciones as p', 'p.IdSolicitudSop', '=', 'so.id')
            ->whereNull('p.IdProgramacion')
            ->where('so.EstadoProgramacion', '<>', -1)
            ->update(['so.EstadoProgramacion' => 0]);

        // Actualizar donde SÍ existe programación
        DB::table('cqx_solicitud_sala_operaciones as so')
            ->leftJoin('cqx_programaciones as p', 'p.IdSolicitudSop', '=', 'so.id')
            ->whereNotNull('p.IdProgramacion')
            ->where('so.EstadoProgramacion', '<>', -1)
            ->update(['so.EstadoProgramacion' => 1]);

        // Actualizar donde SÍ existe programación y es denegado ---> pasarlo a programado
        DB::table('cqx_solicitud_sala_operaciones as so')
        ->leftJoin('cqx_programaciones as p', 'p.IdSolicitudSop', '=', 'so.id')
        ->whereNotNull('p.IdProgramacion')
        ->where('so.EstadoProgramacion', '=', -1)
        ->update(['so.EstadoProgramacion' => 1]);

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('', function (Blueprint $table) {

        });
    }
}
