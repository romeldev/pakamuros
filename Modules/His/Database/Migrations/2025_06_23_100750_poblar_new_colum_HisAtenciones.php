<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


class PoblarNewColumHisAtenciones extends Migration
{

    public function up()
    {
        DB::statement("
            WITH UltimaRespuestaR AS (
                SELECT 
                    hr.IdHis,
                    hr.IdEmpleado,
                    hr.Fecha,
                    ROW_NUMBER() OVER (PARTITION BY hr.IdHis ORDER BY hr.Fecha DESC) AS rn
                FROM SISJAEN..HisRespuesta hr
                WHERE hr.Accion = 'R'
            )
            UPDATE ha
            SET 
                ha.IdUsuarioEnvio = urr.IdEmpleado,
                ha.FechaEnvio = urr.Fecha,
                ha.Accion = '1'
            FROM SISJAEN..HisAtenciones ha
            JOIN UltimaRespuestaR urr ON ha.Id = urr.IdHis
            WHERE urr.rn = 1
              AND ha.IdCitaMinsa IS NOT NULL
        ");

        DB::table('HisRespuesta')->where('Accion','R')->update(['Accion' => '1']);
        DB::table('HisRespuesta')->where('Accion','E')->update(['Accion' => '4']);
    }


    public function down()
    {
        DB::statement("
            UPDATE SISJAEN..HisAtenciones
            SET 
                IdUsuarioEnvio = NULL,
                FechaEnvio = NULL
            WHERE IdCitaMinsa IS NOT NULL
        ");

        DB::table('HisRespuesta')->where('Accion','1')->update(['Accion' => 'R']);
        DB::table('HisRespuesta')->where('Accion','4')->update(['Accion' => 'E']);
    }
}
