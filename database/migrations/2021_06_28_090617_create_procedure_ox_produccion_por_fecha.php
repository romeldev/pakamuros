<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcedureOxProduccionPorFecha extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {DB::statement("
        CREATE procedure [dbo].[Ox_ProduccionOxigenoPorFecha]
        (@DATE date)
        AS
        BEGIN
        WITH FIRST_PRESCRIPCION AS (
                    SELECT presOne.*
                    FROM ox_prescripciones AS presOne
                    LEFT JOIN ox_prescripciones AS presTwo
                    ON (presOne.id_atencion = presTwo.id_atencion AND
                    CONVERT(datetime, CONCAT(presOne.fecha_apertura,' ', CONVERT(varchar, presOne.hora_apertura,108)), 120)
                    > CONVERT(datetime, CONCAT(presTwo.fecha_apertura,' ', CONVERT(varchar, presTwo.hora_apertura,108)), 120))
                    WHERE presTwo.fecha_apertura is null
             ),LAST_PRESCRIPCION AS(
                    SELECT presOne.*
                    FROM ox_prescripciones AS presOne
                    LEFT JOIN ox_prescripciones AS presTwo
                    ON (presOne.id_atencion = presTwo.id_atencion AND
                    CONVERT(datetime, CONCAT(presOne.fecha_apertura,' ', CONVERT(varchar, presOne.hora_apertura,108)), 120)
                    < CONVERT(datetime, CONCAT(presTwo.fecha_apertura,' ', CONVERT(varchar, presTwo.hora_apertura,108)), 120))
                    WHERE presTwo.fecha_apertura is null
             ), PREVIUS_PRESCRIPCION AS (
             select * from ox_prescripciones where fecha_apertura < @DATE
             ),LAST_PREVIUS_PRESCRIPCION AS(
                    SELECT presOne.*
                    FROM PREVIUS_PRESCRIPCION AS presOne
                    LEFT JOIN PREVIUS_PRESCRIPCION AS presTwo
                    ON (presOne.id_atencion = presTwo.id_atencion AND
                    CONVERT(datetime, CONCAT(presOne.fecha_apertura,' ', CONVERT(varchar, presOne.hora_apertura,108)), 120)
                    < CONVERT(datetime, CONCAT(presTwo.fecha_apertura,' ', CONVERT(varchar, presTwo.hora_apertura,108)), 120))
                    WHERE presTwo.fecha_apertura is null
              ),FILTER_PRESCRIPCION AS (
                   SELECT fp.id_atencion,fp.fecha_apertura,fp.hora_apertura,fp.id_estado,lp.fecha_apertura as flp,lp.id_estado as elp,
                          fp.id_paciente
                   FROM FIRST_PRESCRIPCION AS fp
                   INNER JOIN LAST_PRESCRIPCION AS lp ON fp.id_atencion = lp.id_atencion
                   WHERE @DATE BETWEEN fp.fecha_apertura AND
                                        (CASE WHEN lp.id_estado IN (1)
                                                  THEN GETDATE()
                                             ELSE lp.fecha_cierre
                                         END)
              ), CURRENT_PRESCRIPCION AS (
                   SELECT current_p.* FROM ox_prescripciones AS current_p WHERE current_p.fecha_apertura = @DATE
              ),
              FIRST_CURRENT_PRESCRIPCION AS (
                    SELECT presOne.*
                    FROM CURRENT_PRESCRIPCION AS presOne
                    LEFT JOIN CURRENT_PRESCRIPCION AS presTwo
                    ON (presOne.id_atencion = presTwo.id_atencion AND
                    CONVERT(datetime, CONCAT(presOne.fecha_apertura,' ', CONVERT(varchar, presOne.hora_apertura,108)), 120)
                    > CONVERT(datetime, CONCAT(presTwo.fecha_apertura,' ', CONVERT(varchar, presTwo.hora_apertura,108)), 120))
                    WHERE presTwo.fecha_apertura is null
             ),CALC_CURRECT_PRESCRIPCION AS(
               SELECT pres.*,
                           /*La prescripcion se encuentra abierta*/
                      CASE WHEN pres.id_estado IN (1)
                           THEN
                           (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                            CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) /*END DATEDIFF*/)*
                           (pres.cantidad / 1000)
                            ELSE /*La fecha y hora de cierre es mayor a la fecha de busqueda*/
                            CASE WHEN CONVERT(datetime, CONCAT(pres.fecha_cierre,' ', CONVERT(varchar, pres.hora_cierre,108)), 120) >
                                      CONVERT(datetime,CONCAT(@DATE,' ', '23:59:59'),120)
                                 THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                       CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) /*END DATEDIFF*/)*
                                      (pres.cantidad / 1000)
                                  ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                        CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_cierre,108)), 120)) /*END DATEDIFF*/)*
                                        (pres.cantidad / 1000)
                           END
                      END AS total
               FROM CURRENT_PRESCRIPCION AS pres
             ),
             CALC_PRESCRIPCION AS(
                SELECT fil_pres.id_atencion, fil_pres.fecha_apertura, fil_pres.id_paciente,
                     /*no existe prescripciones en el momento*/
                CASE WHEN current_p.fecha_apertura IS NULL
                     THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', '00:00:00'), 120),
                           CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) /*END DATEDIFF*/)*
                           (last_pp.cantidad / 1000)
                     /*Existen prescripciones en el momento*/
                     ELSE
                          /*Existe una prescripcion previa*/
                          CASE WHEN last_pp.cantidad IS NOT NULL
                               THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', '00:00:00'), 120),
                                     CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, f_current_p.hora_apertura,108)), 120)) /*END DATEDIFF*/)*
                                     (last_pp.cantidad / 1000)
                               ELSE 0
                          END +
                          SUM(ISNULL(c_c_p_activas.total,0))
                END AS total, last_pp.cantidad
                FROM FILTER_PRESCRIPCION AS fil_pres
                LEFT JOIN LAST_PREVIUS_PRESCRIPCION AS last_pp ON fil_pres.id_atencion = last_pp.id_atencion
                LEFT JOIN CURRENT_PRESCRIPCION AS current_p ON fil_pres.id_atencion = current_p.id_atencion
                LEFT JOIN FIRST_CURRENT_PRESCRIPCION AS f_current_p ON fil_pres.id_atencion = f_current_p.id_atencion
                LEFT JOIN CALC_CURRECT_PRESCRIPCION AS c_c_p_activas ON fil_pres.id_atencion = c_c_p_activas.id_atencion AND c_c_p_activas.id_estado NOT IN (5)
                GROUP BY fil_pres.id_atencion, fil_pres.fecha_apertura, fil_pres.id_paciente,current_p.fecha_apertura,
                         last_pp.cantidad, last_pp.fecha_cierre, f_current_p.fecha_apertura, f_current_p.hora_apertura
              )
        SELECT pres.*,pac.ApellidoPaterno, pac.ApellidoMaterno, pac.PrimerNombre, pac.NroDocumento, pac.Telefono, pac.NroHistoriaClinica
        From CALC_PRESCRIPCION AS pres
        LEFT JOIN SIGH.dbo.Pacientes AS pac ON pres.id_paciente = pac.IdPaciente
        Order by pac.ApellidoPaterno,pac.ApellidoMaterno,pac.PrimerNombre;
        END
               ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE Ox_ProduccionOxigenoPorFecha");
    }
}
