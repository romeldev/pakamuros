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
        SELECT presOne.IdMovimiento AS IdMov,tip_ser.Abreviatura,
		       DATEDIFF(hour,presOne.FechaMovimiento, GETDATE()) as horasFuera,
		CASE tip_ser.Abreviatura
		    WHEN 'HOSP' THEN
			                CASE WHEN DATEDIFF(hour,presOne.FechaMovimiento, GETDATE()) > 48 THEN 1 ELSE 0 END
			              ELSE
			                CASE WHEN DATEDIFF(hour,presOne.FechaMovimiento, GETDATE()) > 24 THEN 1 ELSE 0 END
		END AS vencido
        FROM   dbo.MovimientosHistoriaClinica AS presOne
		LEFT OUTER JOIN dbo.MovimientosHistoriaClinica AS presTwo
		     ON presOne.IdPaciente = presTwo.IdPaciente
	         AND presOne.IdMovimiento < presTwo.IdMovimiento AND presTwo.IdMotivo = 9
		LEFT JOIN Servicios as ser ON presOne.IdServicioDestino = ser.IdServicio
		LEFT JOIN TiposServicio AS tip_ser ON ser.IdTipoServicio = tip_ser.IdTipoServicio
        WHERE  (presOne.IdMotivo <> 9) AND (presTwo.IdMovimiento IS NULL)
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
