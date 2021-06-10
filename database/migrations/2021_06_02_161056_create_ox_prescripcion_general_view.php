<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPrescripcionGeneralView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sqlsrv')->statement("
        CREATE VIEW v_ox_prescripciones_generales
        AS
        WITH LAST_PRESCRIPCION AS(
            SELECT presOne.*
            FROM ox_prescripciones AS presOne
            LEFT JOIN ox_prescripciones AS presTwo
            ON (presOne.id_atencion = presTwo.id_atencion AND
            CONVERT(datetime, CONCAT(presOne.fecha_apertura,' ', CONVERT(varchar, presOne.hora_apertura,108)), 120)
            < CONVERT(datetime, CONCAT(presTwo.fecha_apertura,' ', CONVERT(varchar, presTwo.hora_apertura,108)), 120))
            WHERE presTwo.fecha_apertura is null
        ), FIRST_PRESCRIPCION AS (
            SELECT presOne.*
            FROM ox_prescripciones AS presOne
            LEFT JOIN ox_prescripciones AS presTwo
            ON (presOne.id_atencion = presTwo.id_atencion AND
            CONVERT(datetime, CONCAT(presOne.fecha_apertura,' ', CONVERT(varchar, presOne.hora_apertura,108)), 120)
            > CONVERT(datetime, CONCAT(presTwo.fecha_apertura,' ', CONVERT(varchar, presTwo.hora_apertura,108)), 120))
            WHERE presTwo.fecha_apertura is null
        ), LAST_CAL AS (
            SELECT calOne.*
            FROM ox_prescripcion_control_cal AS calOne
            LEFT JOIN ox_prescripcion_control_cal AS calTwo
            ON (calOne.id_atencion = calTwo.id_atencion AND
            calOne.id
            < calTwo.id)
            WHERE calTwo.fecha_calculo is null
        ), TO_CALC_PRESCRIPCIONES AS (
            SELECT upres.*
            FROM ox_prescripciones AS upres
            WHERE  upres.id_estado = 2
        ), CALC_PRESCRIPCIONES AS (
		  SELECT pres.*, CASE WHEN pres.id_estado IN (1)
	             THEN
		             (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120), GETDATE()) / 60 )*
				     (pres.cantidad / 1000)
                 ELSE
		            (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
			         CONVERT(datetime, CONCAT(pres.fecha_cierre,' ', CONVERT(varchar, pres.hora_cierre,108)), 120)) / 60 )* (pres.cantidad / 1000)
                     END AS total,
		  CASE WHEN pres.id_estado IN (2)
			   THEN CASE WHEN pres.fecha_last_cal IS NOT NULL THEN
			            (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_last_cal,' ', CONVERT(varchar, pres.hora_last_cal,108)), 120),
						 CONVERT(datetime, CONCAT(pres.fecha_cierre,' ', CONVERT(varchar, pres.hora_cierre,108)), 120)) / 60 ) * (pres.cantidad / 1000)
						 ELSE
						 (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
						 CONVERT(datetime, CONCAT(pres.fecha_cierre,' ', CONVERT(varchar, pres.hora_cierre,108)), 120)) / 60 ) * (pres.cantidad / 1000)
						 END
			    ELSE 0
		END AS to_cal

            FROM ox_prescripciones AS pres
		)

        SELECT lp.id,lp.id_empleado_prescribe, lp.id_atencion, lp.id_paciente, lp.id_estado, fp.fecha_apertura, fp.hora_apertura, lc.fecha_calculo,
        lp.fecha_cierre, lp.hora_cierre, lp.cantidad, (ISNULL((SELECT SUM(ccp.total) FROM CALC_PRESCRIPCIONES AS ccp WHERE ccp.id_atencion = lp.id_atencion AND  ccp.id_estado NOT IN (5)),0) -
		ISNULL((SELECT SUM(ccp.total) FROM CALC_PRESCRIPCIONES AS ccp WHERE ccp.id_atencion = lp.id_atencion AND ccp.id_estado  IN (5)),0)) AS total
        FROM LAST_PRESCRIPCION AS lp
        INNER JOIN FIRST_PRESCRIPCION AS fp
        ON lp.id_atencion = fp.id_atencion
        LEFT JOIN LAST_CAL AS lc ON fp.id_atencion = lp.id_atencion
        GROUP BY lp.id,lp.id_empleado_prescribe, lp.id_atencion, lp.id_paciente, lp.id_estado, lp.cantidad, lc.fecha_calculo, lp.fecha_cierre, lp.fecha_apertura, lp.hora_apertura,
        lp.hora_cierre, fp.fecha_apertura, fp.hora_apertura, lp.fecha_last_cal,lp.hora_last_cal;
          ");
      }

      /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sqlsrv')->statement("DROP VIEW v_ox_prescripciones_generales");
    }
}
