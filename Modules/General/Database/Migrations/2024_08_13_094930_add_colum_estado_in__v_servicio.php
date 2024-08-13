<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddColumEstadoInVServicio extends Migration
{

    public function up()
    {
        DB::connection('sigh')->statement('ALTER VIEW VServicios AS
            SELECT
                IdEspecialidad AS IdServicio,
                Nombre,
                IdDepartamento,
                TiempoPromedioAtencion,
                MedicoNoMedico,
                IdServicioCatalogo,
                IdUps,
                IdTipoServicio2 AS IdTipoServicio,
                Estado

            FROM
                dbo.Especialidades'
            );
    }


    public function down()
    {

    }
}
