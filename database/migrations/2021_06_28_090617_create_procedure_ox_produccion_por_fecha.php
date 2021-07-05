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
    {
        DB::statement("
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
                                          /*LA FECHA DE GENERACION DE REPORTE ES EL DIA ACTUAL*/
                                THEN CASE WHEN CONVERT(DATE, GETDATE(), 23) = @DATE THEN
                                          (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                            GETDATE()) /*END DATEDIFF*/)*
                                          (pres.cantidad / 1000)
                                          ELSE
                                          (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                           CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) +1 /*END DATEDIFF*/)*
                                          (pres.cantidad / 1000)
                                      END
                                 ELSE /*La fecha y hora de cierre es mayor a la fecha de busqueda*/
                                 CASE WHEN CONVERT(datetime, CONCAT(pres.fecha_cierre,' ', CONVERT(varchar, pres.hora_cierre,108)), 120) >
                                           CONVERT(datetime,CONCAT(@DATE,' ', '23:59:59'),120)
                                      THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                            CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) +1 /*END DATEDIFF*/)*
                                           (pres.cantidad / 1000)
                                           /*La fecha de cierre no es mayor a la fecha de busqueda*/
                                       ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                             CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_cierre,108)), 120)) /*END DATEDIFF*/)*
                                             (pres.cantidad / 1000)
                                END
                           END AS total
                    FROM CURRENT_PRESCRIPCION AS pres
                  ),
				  CAL_LAST_PREVIOUS_PRESCRIPCION AS (
				    SELECT lpp.*,
					            /*La prescripcion se encuentra abierta o no encuentra prescripciones registradas en la fecha de busqueda*/
                           CASE WHEN lpp.id_estado IN (1) OR fcp.id_atencion IS NULL
                                          /*LA FECHA DE GENERACION DE REPORTE ES EL DIA ACTUAL*/
                                THEN CASE WHEN CONVERT(DATE, GETDATE(), 23) = @DATE THEN
                                          (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
                                            GETDATE()) /*END DATEDIFF*/)*
                                          (lpp.cantidad / 1000)
                                          ELSE
                                          (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
                                           CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) /*END DATEDIFF*/)*
                                          (lpp.cantidad / 1000)
                                      END
							     /*la prescripcion previa no esta abierta o encontro un prescripcion registrada el dia de hoy*/
                                 ELSE
                                      (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
                                       CONVERT(datetime, CONCAT(fcp.fecha_apertura,' ', CONVERT(varchar, fcp.hora_apertura,108)), 120)) /*END DATEDIFF*/)*
                                      (lpp.cantidad / 1000)
                           END AS total
					FROM FILTER_PRESCRIPCION AS fp
					LEFT JOIN  FIRST_CURRENT_PRESCRIPCION AS fcp ON fp.id_atencion = fcp.id_atencion
					INNER JOIN LAST_PREVIUS_PRESCRIPCION AS lpp ON fp.id_atencion = lpp.id_atencion
				  ), TOTAL_PRESCRIPTION AS (
                      SELECT * FROM  CAL_LAST_PREVIOUS_PRESCRIPCION
			          UNION
			          SELECT * FROM  CALC_CURRECT_PRESCRIPCION
				  ),
                  CALC_PRESCRIPCION AS(
                     SELECT pres.id_atencion, f_pres.fecha_apertura, pres.id_paciente, SUM(ISNULL(pres.total,0)) AS total
                     FROM TOTAL_PRESCRIPTION AS pres
					 INNER JOIN FIRST_PRESCRIPCION AS f_pres ON pres.id_atencion = f_pres.id_atencion
					 WHERE pres.id_estado NOT IN (5)
					 GROUP BY pres.id_atencion, f_pres.fecha_apertura, pres.id_paciente
                   )
             SELECT pres.*,pac.ApellidoPaterno, pac.ApellidoMaterno, pac.PrimerNombre, pac.NroDocumento, pac.Telefono, pac.NroHistoriaClinica
             from CALC_PRESCRIPCION AS pres
		      LEFT JOIN SIGH.dbo.Pacientes AS pac ON pres.id_paciente = pac.IdPaciente
		     Order by pac.ApellidoPaterno DESC,pac.ApellidoMaterno DESC,pac.PrimerNombre DESC;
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
