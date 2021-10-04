<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProcedureOxProduccionPorFechaDetallado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        ALTER procedure [dbo].[Ox_ProduccionOxigenoPorFechaDetallado]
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
                                           CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120))  + 1/*END DATEDIFF*/)*
                                          (pres.cantidad / 1000)
                                      END
                                 ELSE /*La fecha y hora de cierre es mayor a la fecha de busqueda*/
                                 CASE WHEN CONVERT(datetime, CONCAT(pres.fecha_cierre,' ', CONVERT(varchar, pres.hora_cierre,108)), 120) >
                                           CONVERT(datetime,CONCAT(@DATE,' ', '23:59:59'),120)
                                      THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                            CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120))  + 1/*END DATEDIFF*/)*
                                           (pres.cantidad / 1000)
                                           /*La fecha de cierre no es mayor a la fecha de busqueda*/
                                       ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                             CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_cierre,108)), 120)) /*END DATEDIFF*/)*
                                             (pres.cantidad / 1000)
                                END
                           END AS total,
					       CASE WHEN pres.id_estado IN (1)
                                          /*LA FECHA DE GENERACION DE REPORTE ES EL DIA ACTUAL*/
                                THEN CASE WHEN CONVERT(DATE, GETDATE(), 23) = @DATE THEN
                                          (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                            GETDATE()) /*END DATEDIFF*/)
                                          ELSE
                                          (DATEDIFF(minute, CONVERT(datetime, CONCAT(pres.fecha_apertura,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                           CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120))  + 1 /*END DATEDIFF*/)
                                      END
                                 ELSE /*La fecha y hora de cierre es mayor a la fecha de busqueda*/
                                 CASE WHEN CONVERT(datetime, CONCAT(pres.fecha_cierre,' ', CONVERT(varchar, pres.hora_cierre,108)), 120) >
                                           CONVERT(datetime,CONCAT(@DATE,' ', '23:59:59'),120)
                                      THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                            CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120))  + 1/*END DATEDIFF*/)
                                           /*La fecha de cierre no es mayor a la fecha de busqueda*/
                                       ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_apertura,108)), 120),
                                             CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, pres.hora_cierre,108)), 120)) /*END DATEDIFF*/)
                                END
							END AS elapsed_time_in_min
                    FROM CURRENT_PRESCRIPCION AS pres
                  ),
				  CAL_LAST_PREVIOUS_PRESCRIPCION AS (
				    SELECT lpp.*,
                           CASE
						        WHEN fcp.id_atencion IS NULL /*NO SE ENCUENTRAN PRESCRIPCIONES REGISTRADAS EN LA FECHA DE BUSQUEDA*/
								THEN
                                     CASE
									      WHEN lpp.id_estado IN (1) /*LA ULTIMA PRESCRIPCION PREVIA AL DIA DE REPORTE SE ENCUENTRA ABIERTA*/
									      THEN
										       CASE
											        WHEN CONVERT(DATE, GETDATE(), 23) = @DATE /*LA FECHA DE GENERACION DE REPORTE ES EL DIA ACTUAL*/
											        THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       GETDATE()) /*END DATEDIFF*/)*(lpp.cantidad / 1000)
													ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) + 1 /*END DATEDIFF*/)*(lpp.cantidad / 1000)
                                               END
										  ELSE /*ESTADO DE PRESCRIPCION DIFERENTE DE ABIERTA*/
										      CASE
											        WHEN CONVERT(DATE, lpp.fecha_cierre, 23) > @DATE /*LA FECHA DE CIERRE DE LA PRESCRIPCION ES MAYOR A LA FECHA DE GENERACION DEL REPORTE*/
											        THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) + 1 /*END DATEDIFF*/)*(lpp.cantidad / 1000)
													ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       CONVERT(datetime, CONCAT(lpp.fecha_cierre,' ', CONVERT(varchar, lpp.hora_cierre,108)), 120)) /*END DATEDIFF*/)*(lpp.cantidad / 1000)
                                               END
								      END
							     /*SE ENCONTRARON PRESCRIPCIONES REGISTRADAS EN EL DIA DE BUSQUEDA*/
                                 ELSE
                                      (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
                                       CONVERT(datetime, CONCAT(fcp.fecha_apertura,' ', CONVERT(varchar, fcp.hora_apertura,108)), 120)) /*END DATEDIFF*/)*
                                      (lpp.cantidad / 1000)
                           END AS total,
						   CASE
						        WHEN fcp.id_atencion IS NULL /*NO SE ENCUENTRAN PRESCRIPCIONES REGISTRADAS EN LA FECHA DE BUSQUEDA*/
								THEN
                                     CASE
									      WHEN lpp.id_estado IN (1) /*LA ULTIMA PRESCRIPCION PREVIA AL DIA DE REPORTE SE ENCUENTRA ABIERTA*/
									      THEN
										       CASE
											        WHEN CONVERT(DATE, GETDATE(), 23) = @DATE /*LA FECHA DE GENERACION DE REPORTE ES EL DIA ACTUAL*/
											        THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       GETDATE()) /*END DATEDIFF*/)
													ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) + 1 /*END DATEDIFF*/)
                                               END
										  ELSE /*ESTADO DE PRESCRIPCION DIFERENTE DE ABIERTA*/
										      CASE
											        WHEN CONVERT(DATE, lpp.fecha_cierre, 23) > @DATE /*LA FECHA DE CIERRE DE LA PRESCRIPCION ES MAYOR A LA FECHA DE GENERACION DEL REPORTE*/
											        THEN (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       CONVERT(datetime, CONCAT(@DATE,' ', '23:59:59'), 120)) + 1 /*END DATEDIFF*/)
													ELSE (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
													                       CONVERT(datetime, CONCAT(lpp.fecha_cierre,' ', CONVERT(varchar, lpp.hora_cierre,108)), 120)) /*END DATEDIFF*/)
                                               END
								      END
							     /*SE ENCONTRARON PRESCRIPCIONES REGISTRADAS EN EL DIA DE BUSQUEDA*/
                                 ELSE
                                      (DATEDIFF(minute, CONVERT(datetime, CONCAT(@DATE,' ', CONVERT(varchar, '00:00:00',108)), 120),
                                       CONVERT(datetime, CONCAT(fcp.fecha_apertura,' ', CONVERT(varchar, fcp.hora_apertura,108)), 120)) /*END DATEDIFF*/)
                           END AS elapsed_time_in_min
					FROM FILTER_PRESCRIPCION AS fp
					LEFT JOIN  FIRST_CURRENT_PRESCRIPCION AS fcp ON fp.id_atencion = fcp.id_atencion
					INNER JOIN LAST_PREVIUS_PRESCRIPCION AS lpp ON fp.id_atencion = lpp.id_atencion
				  ), TOTAL_PRESCRIPTION AS (
                      SELECT * FROM  CAL_LAST_PREVIOUS_PRESCRIPCION
			          UNION
			          SELECT * FROM  CALC_CURRECT_PRESCRIPCION
				  )

				  SELECT tp.*,CASE WHEN CONVERT(DATE, tp.fecha_apertura, 23) < @DATE THEN @DATE ELSE tp.fecha_apertura END AS new_fecha_apertura,
				              CASE WHEN CONVERT(DATE, tp.fecha_apertura, 23) < @DATE THEN '00:00:00' ELSE tp.hora_apertura END AS new_hora_apertura,
							  CASE WHEN CONVERT(DATE, tp.fecha_cierre, 23) > @DATE THEN @DATE ELSE tp.fecha_cierre END AS new_fecha_cierre,
				              CASE WHEN CONVERT(DATE, tp.fecha_cierre, 23) > @DATE THEN '23:59:59' ELSE tp.hora_cierre END AS new_hora_cierre,
				         p_est.nombre AS estado,serv.Nombre AS servicio,
				         pac.ApellidoPaterno + ' ' + pac.ApellidoMaterno + ' ' + COALESCE(pac.PrimerNombre,'')+ ' '
                               + COALESCE(pac.SegundoNombre,'')+ ' ' + COALESCE(pac.TercerNombre,'') AS paciente,
					     emp_pres.ApellidoPaterno + ' ' + emp_pres.ApellidoMaterno + ' ' + COALESCE(emp_pres.Nombres,'') AS prescriptor
				  FROM TOTAL_PRESCRIPTION AS tp
				  INNER JOIN ox_prescripcion_estados AS p_est ON tp.id_estado = p_est.id
		          LEFT JOIN SIGH.dbo.Pacientes AS pac ON tp.id_paciente = pac.IdPaciente
				  LEFT JOIN SIGH.dbo.Empleados AS emp_pres ON tp.id_empleado_prescribe = emp_pres.IdEmpleado
				  LEFT JOIN SIGH.dbo.Atenciones AS ate ON ate.IdAtencion  = tp.id_atencion
                  LEFT JOIN SIGH.dbo.Servicios AS serv ON ate.IdServicioIngreso  = serv.IdServicio
				  ORDER BY tp.id_atencion, tp.fecha_apertura ASC, tp.hora_apertura ASC;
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
    }
}
