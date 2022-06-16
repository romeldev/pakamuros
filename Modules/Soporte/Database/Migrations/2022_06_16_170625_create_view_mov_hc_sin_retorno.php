<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViewMovHcSinRetorno extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection("sqlsrv_sigh")->statement("
        CREATE VIEW HGJ_VIEW_MOVIMIENTOS_HC_SIN_RETORNO
        AS
        SELECT mov_glob.IdMovimiento AS IdMov FROM MovimientosHistoriaClinica AS mov_glob
        LEFT JOIN MovimientosHistoriaClinica AS mov_post
        ON mov_glob.IdPaciente = mov_post.IdPaciente AND mov_post.IdMotivo != 9
        AND mov_post.FechaMovimiento > mov_glob.FechaMovimiento
        WHERE mov_glob.IdMotivo != 9  AND mov_post.IdMotivo IS NULL
        GROUP BY mov_glob.IdMovimiento
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection("sqlsrv_sigh")->statement("DROP VIEW HGJ_VIEW_MOVIMIENTOS_HC_SIN_RETORNO");
    }
}
