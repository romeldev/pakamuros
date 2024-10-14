<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumPisoInVServicio extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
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
                Estado,
                Piso

            FROM
                dbo.Especialidades'
            );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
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
}
