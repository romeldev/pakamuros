CREATE VIEW HGJ_VIEW_ATENCION_ORDENES_MEDICAS_CE AS
SELECT ate.*
FROM SIGH.dbo.Atenciones AS ate
WHERE IdTipoServicio = 1
AND (
			EXISTS (SELECT IdSolicitudEspecialidad FROM SIGH.dbo.AtencionesSolicitudEspecialidades WHERE IdAtencion = ate.IdAtencion AND IdEstado = 1 )
			OR ( EXISTS (SELECT IdInterconsulta FROM SISJAEN.dbo.interconsultas WHERE IdAtencion = ate.IdAtencion AND Estado = 1) )
			OR (EXISTS (SELECT idReceta FROM SIGH.dbo.RecetaCabecera WHERE idCuentaAtencion = ate.IdCuentaAtencion AND idEstado != 0))
		)
