ALTER VIEW v_ox_prescripciones_generales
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
    WHERE  upres.id_estado = 2 AND upres.fecha_last_cal IS NULL
)

SELECT lp.id,lp.id_empleado_prescribe, lp.id_atencion, lp.id_paciente, lp.id_estado, fp.fecha_apertura, fp.hora_apertura, lc.fecha_calculo,
lp.fecha_cierre, lp.hora_cierre, lp.cantidad,
CASE
    WHEN lp.id_estado IN (3,4,5) THEN
	    ---------suma de los totales calculados----------
        ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0)
	WHEN lp.id_estado IN (2) THEN
	    ---------suma de los totales calculados----------
        ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0) +
		------------calculamos los que tiene estado por contabilizar y tienen fecha de ultimo calculo-----
		(SELECT ( (ISNULL(ox_pres.cantidad, 0) / 1000) *
		          ( DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_pres.fecha_apertura,' ', CONVERT(varchar, ox_pres.hora_apertura,108)), 120),
						    CONVERT(datetime, CONCAT(ox_pres.fecha_cierre,' ', CONVERT(varchar, ox_pres.hora_cierre,108)), 120))/*end datediff*/))/*end select*/
		FROM ox_prescripciones AS ox_pres WHERE ox_pres.id_atencion = lp.id_atencion AND ox_pres.id_estado = 2 and ox_pres.fecha_last_cal IS NOT NULL) +
		------------calculamos los que tiene estado por contabilizar y no tienen fecha de ultimo calculo-----
		(SUM( (ISNULL(upres.cantidad, 0) / 1000) * ((DATEDIFF(minute, CONVERT(datetime, CONCAT(upres.fecha_apertura,' ', CONVERT(varchar, upres.hora_apertura,108)), 120),
               CONVERT(datetime, CONCAT(upres.fecha_cierre,' ', CONVERT(varchar, upres.hora_cierre,108)), 120)) / 60 ))))
	ELSE
	    CASE
           WHEN lp.fecha_last_cal IS NOT NULL THEN
	           ---------suma de los totales calculados----------
               ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0) +
			   ------------calculamos los que tiene estado por contabilizar y tienen fecha de ultimo calculo-----
		       (SELECT ( (ISNULL(ox_pres.cantidad, 0) / 1000) *
		       (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_pres.fecha_apertura,' ', CONVERT(varchar, ox_pres.hora_apertura,108)), 120),
				CONVERT(datetime, CONCAT(ox_pres.fecha_cierre,' ', CONVERT(varchar, ox_pres.hora_cierre,108)), 120))/*end datediff*/))/*end select*/
		        FROM ox_prescripciones AS ox_pres WHERE ox_pres.id_atencion = lp.id_atencion AND ox_pres.id_estado = 2 and ox_pres.fecha_last_cal IS NOT NULL) +
		        ------------calculamos los que tiene estado por contabilizar y no tienen fecha de ultimo calculo-----
		        (SUM( (ISNULL(upres.cantidad, 0) / 1000) * ((DATEDIFF(minute, CONVERT(datetime, CONCAT(upres.fecha_apertura,' ', CONVERT(varchar, upres.hora_apertura,108)), 120),
                CONVERT(datetime, CONCAT(upres.fecha_cierre,' ', CONVERT(varchar, upres.hora_cierre,108)), 120)) / 60 )))) +
				------------ calculamos el consumo que aun esta pendiente de calculo ------
			    ((DATEDIFF(minute, lc.fecha_calculo, GETDATE()) / 60 ) * (lp.cantidad / 1000))
           ELSE
               ---------suma de los totales calculados----------
               ISNULL((SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion), 0) +
			   ------------calculamos los que tiene estado por contabilizar y tienen fecha de ultimo calculo-----
		       (SELECT ( (ISNULL(ox_pres.cantidad, 0) / 1000) *
		       (DATEDIFF(minute, CONVERT(datetime, CONCAT(ox_pres.fecha_apertura,' ', CONVERT(varchar, ox_pres.hora_apertura,108)), 120),
				CONVERT(datetime, CONCAT(ox_pres.fecha_cierre,' ', CONVERT(varchar, ox_pres.hora_cierre,108)), 120))/*end datediff*/))/*end select*/
		        FROM ox_prescripciones AS ox_pres WHERE ox_pres.id_atencion = lp.id_atencion AND ox_pres.id_estado = 2 and ox_pres.fecha_last_cal IS NOT NULL) +
		        ------------calculamos los que tiene estado por contabilizar y no tienen fecha de ultimo calculo-----
		        (SUM( (ISNULL(upres.cantidad, 0) / 1000) * ((DATEDIFF(minute, CONVERT(datetime, CONCAT(upres.fecha_apertura,' ', CONVERT(varchar, upres.hora_apertura,108)), 120),
                CONVERT(datetime, CONCAT(upres.fecha_cierre,' ', CONVERT(varchar, upres.hora_cierre,108)), 120)) / 60 )))) +
				------------ calculamos el consumo que aun esta pendiente de calculo ------
			    ((DATEDIFF(minute, CONVERT(datetime, CONCAT(lp.fecha_apertura,' ', CONVERT(varchar, lp.hora_apertura,108)), 120) , GETDATE()) / 60 ) * (lp.cantidad / 1000))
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
END AS to_cal ,
(SELECT sum(cantidad_total) FROM ox_prescripcion_control_cal where id_atencion = lp.id_atencion) as calculated,
( (DATEDIFF(minute, lc.fecha_calculo, GETDATE()) / 60 ) * (lp.cantidad / 1000)) as curren
FROM LAST_PRESCRIPCION AS lp
INNER JOIN FIRST_PRESCRIPCION AS fp
ON lp.id_atencion = fp.id_atencion
LEFT JOIN LAST_CAL AS lc ON fp.id_atencion = lp.id_atencion
LEFT JOIN TO_CALC_PRESCRIPCIONES AS upres ON lp.id_atencion = upres.id_atencion
GROUP BY lp.id,lp.id_empleado_prescribe, lp.id_atencion, lp.id_paciente, lp.id_estado, lp.cantidad,lp.fecha_last_cal, lc.fecha_calculo, lp.fecha_cierre, lp.fecha_apertura, lp.hora_apertura,
lp.hora_cierre, fp.fecha_apertura, fp.hora_apertura, upres.id_estado;
