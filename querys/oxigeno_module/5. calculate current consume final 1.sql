USE [SISJAEN]
GO

/****** Object:  View [dbo].[v_ox_prescripciones_generales]    Script Date: 10/06/2021 08:44:03 a. m. ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO


        CREATE VIEW [dbo].[v_ox_prescripciones_generales]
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
			    -----TOTAL DE CANTIDADES TOTALES CALCULADAS------
                ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0)

			WHEN lp.id_estado IN (2) THEN
			    -----TOTAL DE CANTIDADES TOTALES CALCULADAS------
			    ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0) +
				------TOTAL DE PRESCRIPCION POR CALCULAR QUE YA AH TENIDO UN CALCULO PREVIO------
				ISNULL(( SELECT ((to_cal_pres.cantidad / 1000) *
				          ( DATEDIFF( MINUTE,
						              CONVERT(datetime, CONCAT(to_cal_pres.fecha_last_cal,' ', CONVERT(varchar, to_cal_pres.hora_last_cal,108)), 120),
									  CONVERT(datetime, CONCAT(to_cal_pres.fecha_cierre,' ', CONVERT(varchar, to_cal_pres.hora_cierre,108)), 120))/60/*END DATEDIFF*/ )) /*END SELECT*/
				  FROM TO_CALC_PRESCRIPCIONES AS to_cal_pres WHERE to_cal_pres.id_atencion = lp.id_atencion AND to_cal_pres.fecha_last_cal IS NOT NULL),0) +
				------TOTAL DE PRESCRIPCIONES POR CALCULAR QUE NO TIENEN CALCULO PREVIO------
				ISNULL(( SELECT SUM((to_cal_pres.cantidad / 1000) *
				          ( DATEDIFF( MINUTE,
						              CONVERT(datetime, CONCAT(to_cal_pres.fecha_apertura,' ', CONVERT(varchar, to_cal_pres.hora_apertura,108)), 120),
									  CONVERT(datetime, CONCAT(to_cal_pres.fecha_cierre,' ', CONVERT(varchar, to_cal_pres.hora_cierre,108)), 120))/60/*END DATEDIFF*/ )) /*END SELECT*/
				  FROM TO_CALC_PRESCRIPCIONES AS to_cal_pres WHERE to_cal_pres.id_atencion = lp.id_atencion AND to_cal_pres.fecha_last_cal IS NULL),0)

			ELSE
			     CASE
				    WHEN lp.fecha_last_cal IS NOT NULL THEN
			        -----TOTAL DE CANTIDADES TOTALES CALCULADAS------
			        ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0) +
				    ------TOTAL DE CANTIDAD  CONSUMIDA HASTA EL MOMENTO DESDE EL ULTIMO CALCULO------
				    ISNULL( ( (lp.cantidad / 1000) *
					          ( DATEDIFF( MINUTE, CONVERT(datetime, CONCAT(lp.fecha_last_cal,' ', CONVERT(varchar, lp.hora_last_cal,108)), 120),
									      GETDATE())/60/*END DATEDIFF*/ )),0)
					ELSE
					-----TOTAL DE CANTIDADES TOTALES CALCULADAS------
			        ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0) +
				    ------TOTAL DE CANTIDAD  CONSUMIDA HASTA EL MOMENTO DESDE APERTURA------
				    ISNULL( ( (lp.cantidad / 1000) *
					          ( DATEDIFF( MINUTE, CONVERT(datetime, CONCAT(lp.fecha_apertura,' ', CONVERT(varchar, lp.hora_apertura,108)), 120),
									      GETDATE())/60/*END DATEDIFF*/ )),0) +
				     ------TOTAL DE PRESCRIPCION POR CALCULAR QUE YA AH TENIDO UN CALCULO PREVIO------
					ISNULL(( SELECT ((to_cal_pres.cantidad / 1000) *
					          ( DATEDIFF( MINUTE,
						              CONVERT(datetime, CONCAT(to_cal_pres.fecha_last_cal,' ', CONVERT(varchar, to_cal_pres.hora_last_cal,108)), 120),
										  CONVERT(datetime, CONCAT(to_cal_pres.fecha_cierre,' ', CONVERT(varchar, to_cal_pres.hora_cierre,108)), 120))/60/*END DATEDIFF*/ )) /*END SELECT*/
				        	  FROM TO_CALC_PRESCRIPCIONES AS to_cal_pres WHERE to_cal_pres.id_atencion = lp.id_atencion AND to_cal_pres.fecha_last_cal IS NOT NULL),0) +
					------TOTAL DE PRESCRIPCIONES POR CALCULAR QUE NO TIENEN CALCULO PREVIO------
					ISNULL(( SELECT SUM((to_cal_pres.cantidad / 1000) *
					          ( DATEDIFF( MINUTE,
							              CONVERT(datetime, CONCAT(to_cal_pres.fecha_apertura,' ', CONVERT(varchar, to_cal_pres.hora_apertura,108)), 120),
										  CONVERT(datetime, CONCAT(to_cal_pres.fecha_cierre,' ', CONVERT(varchar, to_cal_pres.hora_cierre,108)), 120))/60/*END DATEDIFF*/ )) /*END SELECT*/
				        	 FROM TO_CALC_PRESCRIPCIONES AS to_cal_pres WHERE to_cal_pres.id_atencion = lp.id_atencion AND to_cal_pres.fecha_last_cal IS NULL),0)

				 END
        END
        AS total,
        CASE
            WHEN upres.id_estado = 2 THEN
				------TOTAL DE PRESCRIPCION POR CALCULAR QUE YA AH TENIDO UN CALCULO PREVIO------
				ISNULL(( SELECT ((to_cal_pres.cantidad / 1000) *
				          ( DATEDIFF( MINUTE,
						              CONVERT(datetime, CONCAT(to_cal_pres.fecha_last_cal,' ', CONVERT(varchar, to_cal_pres.hora_last_cal,108)), 120),
									  CONVERT(datetime, CONCAT(to_cal_pres.fecha_cierre,' ', CONVERT(varchar, to_cal_pres.hora_cierre,108)), 120))/60/*END DATEDIFF*/ )) /*END SELECT*/
				  FROM TO_CALC_PRESCRIPCIONES AS to_cal_pres WHERE to_cal_pres.id_atencion = lp.id_atencion AND to_cal_pres.fecha_last_cal IS NOT NULL),0) +
				------TOTAL DE PRESCRIPCIONES POR CALCULAR QUE NO TIENEN CALCULO PREVIO------
				ISNULL(( SELECT SUM((to_cal_pres.cantidad / 1000) *
				          ( DATEDIFF( MINUTE,
						              CONVERT(datetime, CONCAT(to_cal_pres.fecha_apertura,' ', CONVERT(varchar, to_cal_pres.hora_apertura,108)), 120),
									  CONVERT(datetime, CONCAT(to_cal_pres.fecha_cierre,' ', CONVERT(varchar, to_cal_pres.hora_cierre,108)), 120))/60/*END DATEDIFF*/ )) /*END SELECT*/
				  FROM TO_CALC_PRESCRIPCIONES AS to_cal_pres WHERE to_cal_pres.id_atencion = lp.id_atencion AND to_cal_pres.fecha_last_cal IS NULL),0)
            ELSE
                0
        END AS to_cal
        FROM LAST_PRESCRIPCION AS lp
        INNER JOIN FIRST_PRESCRIPCION AS fp
        ON lp.id_atencion = fp.id_atencion
        LEFT JOIN LAST_CAL AS lc ON fp.id_atencion = lp.id_atencion
        LEFT JOIN TO_CALC_PRESCRIPCIONES AS upres ON lp.id_atencion = upres.id_atencion
        GROUP BY lp.id,lp.id_empleado_prescribe, lp.id_atencion, lp.id_paciente, lp.id_estado, lp.cantidad, lc.fecha_calculo, lp.fecha_cierre, lp.fecha_apertura, lp.hora_apertura,
        lp.hora_cierre, fp.fecha_apertura, fp.hora_apertura, upres.id_estado, lp.fecha_last_cal,lp.hora_last_cal;

GO
