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
        )

        SELECT lp.id,lp.id_empleado_prescribe, lp.id_atencion, lp.id_paciente, lp.id_estado, fp.fecha_apertura, fp.hora_apertura, lc.fecha_calculo,
        lp.fecha_cierre, lp.hora_cierre, lp.cantidad,
        CASE
            WHEN lp.id_estado IN (3,4,5) THEN
                ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0)
            ELSE
                CASE
                   WHEN  lc.fecha_calculo IS NOT NULL THEN
                       ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0) +
                       ( (DATEDIFF(minute, lc.fecha_calculo, GETDATE()) / 60 ) * (lp.cantidad / 1000))
                       + (
                       SUM((ISNULL(upres.cantidad, 0) / 1000) * ((DATEDIFF(minute,
                       CONVERT(datetime, CONCAT(upres.fecha_apertura,' ', CONVERT(varchar, upres.hora_apertura,108)), 120),
                       CONVERT(datetime, CONCAT(upres.fecha_cierre,' ', CONVERT(varchar, upres.hora_cierre,108)), 120)) / 60 ))))
                   ELSE
                       ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0)
                       + ((DATEDIFF(minute, CONVERT(datetime, CONCAT(lp.fecha_apertura,' ', CONVERT(varchar, lp.hora_apertura,108)), 120), GETDATE()) / 60 ) * (lp.cantidad / 1000))
                       + (
                       SUM((ISNULL(upres.cantidad, 0) / 1000) * ((DATEDIFF(minute,
                       CONVERT(datetime, CONCAT(upres.fecha_apertura,' ', CONVERT(varchar, upres.hora_apertura,108)), 120),
                       CONVERT(datetime, CONCAT(upres.fecha_cierre,' ', CONVERT(varchar, upres.hora_cierre,108)), 120)) / 60 ))))
                END
        END
        AS total,
        CASE
            WHEN upres.id_estado = 2 THEN
            SUM((ISNULL(upres.cantidad, 0) / 1000) * ((DATEDIFF(minute,
                       CONVERT(datetime, CONCAT(upres.fecha_apertura,' ', CONVERT(varchar, upres.hora_apertura,108)), 120),
                       CONVERT(datetime, CONCAT(upres.fecha_cierre,' ', CONVERT(varchar, upres.hora_cierre,108)), 120)) / 60 )))
            ELSE
                0
        END AS to_cal
        FROM LAST_PRESCRIPCION AS lp
        INNER JOIN FIRST_PRESCRIPCION AS fp
        ON lp.id_atencion = fp.id_atencion
        LEFT JOIN LAST_CAL AS lc ON fp.id_atencion = lp.id_atencion
        LEFT JOIN TO_CALC_PRESCRIPCIONES AS upres ON lp.id_atencion = upres.id_atencion
        GROUP BY lp.id,lp.id_empleado_prescribe, lp.id_atencion, lp.id_paciente, lp.id_estado, lp.cantidad, lc.fecha_calculo, lp.fecha_cierre, lp.fecha_apertura, lp.hora_apertura,
        lp.hora_cierre, fp.fecha_apertura, fp.hora_apertura, upres.id_estado;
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
