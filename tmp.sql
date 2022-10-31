ALTER PROCEDURE [dbo].[AtencionesSeleccionarPorIdPaciente] (@idPaciente int, @idTipoServicio int) AS
if @idTipoServicio = 1 or @idTipoServicio = 3
    SELECT
        dbo.Atenciones.*,
        dbo.FacturacionCuentasAtencion.IdEstado,
        dbo.FuentesFinanciamiento.Descripcion AS dPlan
    FROM
        dbo.Atenciones
        INNER JOIN dbo.FacturacionCuentasAtencion ON dbo.Atenciones.IdCuentaAtencion = dbo.FacturacionCuentasAtencion.IdCuentaAtencion
        LEFT OUTER JOIN dbo.FuentesFinanciamiento ON dbo.Atenciones.idFuenteFinanciamiento = dbo.FuentesFinanciamiento.IdFuenteFinanciamiento
    WHERE
        dbo.Atenciones.idPaciente = @idPaciente
        and dbo.Atenciones.idTipoServicio = @idTipoServicio
    order by
        dbo.Atenciones.fechaIngreso,
        dbo.Atenciones.horaIngreso
else
    SELECT
        dbo.Atenciones.*,
        dbo.FacturacionCuentasAtencion.IdEstado,
        dbo.FuentesFinanciamiento.Descripcion AS dPlan
    FROM
        dbo.Atenciones
        INNER JOIN dbo.FacturacionCuentasAtencion ON dbo.Atenciones.IdCuentaAtencion = dbo.FacturacionCuentasAtencion.IdCuentaAtencion
        LEFT OUTER JOIN dbo.FuentesFinanciamiento ON dbo.Atenciones.idFuenteFinanciamiento = dbo.FuentesFinanciamiento.IdFuenteFinanciamiento
    WHERE
        dbo.Atenciones.idPaciente = @idPaciente
        and dbo.Atenciones.idTipoServicio in (2, 4)
    order by
        dbo.Atenciones.IdCuentaAtencion desc