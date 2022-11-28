ALTER PROCEDURE [dbo].[Enfermeria_ConsultarMedicamentosVisita] (
    @IdCuentaAtencion as integer,
    @IdVisita as integer
) AS
SELECT
    dbo.RecetaCabecera.idReceta,
    dbo.RecetaCabecera.idMedicoReceta,
    dbo.RecetaDetalle.idEstadoDetalle,
    dbo.RecetaEstadosDetalle.Estado,
    dbo.Medicos.IdEmpleado,
    dbo.Empleados.ApellidoPaterno,
    dbo.Empleados.ApellidoMaterno,
    dbo.Empleados.Nombres,
    dbo.RecetaDetalle.idItem,
    dbo.FactCatalogoBienesInsumos.Codigo,
    dbo.FactCatalogoBienesInsumos.Nombre as Medicamento,
    dbo.RecetaDetalle.CantidadPedida,
    dbo.RecetaDetalle.CantidadDespachada,
    dbo.RecetaDetalle.idDosisRecetada,
    dbo.RecetaDetalle.MotivoAnulacionMedico,
    dbo.Enfermeria_TratamientoDosis.Dosis,
    dbo.Enfermeria_TratamientoDosis.DatoProrenata
FROM
    dbo.Enfermeria_TratamientoDosis
    INNER JOIN dbo.RecetaCabecera ON dbo.Enfermeria_TratamientoDosis.idReceta = dbo.RecetaCabecera.idReceta
    AND dbo.Enfermeria_TratamientoDosis.idCuentaAtencion = dbo.RecetaCabecera.idCuentaAtencion
    INNER JOIN dbo.RecetaDetalle ON dbo.RecetaCabecera.idReceta = dbo.RecetaDetalle.idReceta
    AND dbo.Enfermeria_TratamientoDosis.idItem = dbo.RecetaDetalle.idItem
    INNER JOIN dbo.RecetaEstadosDetalle ON dbo.RecetaDetalle.idEstadoDetalle = dbo.RecetaEstadosDetalle.idEstadoDetalle
    INNER JOIN dbo.FactCatalogoBienesInsumos ON dbo.RecetaDetalle.idItem = dbo.FactCatalogoBienesInsumos.IdProducto
    INNER JOIN dbo.Medicos ON dbo.RecetaCabecera.idMedicoReceta = dbo.Medicos.IdMedico
    INNER JOIN dbo.Empleados ON dbo.Medicos.IdEmpleado = dbo.Empleados.IdEmpleado
WHERE
    dbo.RecetaCabecera.IdPuntoCarga = 5
    AND dbo.RecetaDetalle.idDosisRecetada is not null
    AND dbo.Enfermeria_TratamientoDosis.idCuentaAtencion = @IdCuentaAtencion
    AND dbo.Enfermeria_TratamientoDosis.IdVisita = @IdVisita
    
    
    
ALTER PROCEDURE [dbo].[Enfermeria_RecetasDespachadasPorCuenta] (
        @IdCuentaAtencion integer,
        @FechaVisita as datetime
    ) AS
SELECT
    dbo.RecetaCabecera.idReceta,
    dbo.RecetaCabecera.idMedicoReceta,
    dbo.RecetaDetalle.idEstadoDetalle,
    dbo.RecetaEstadosDetalle.Estado,
    dbo.Medicos.IdEmpleado,
    dbo.Empleados.ApellidoPaterno,
    dbo.Empleados.ApellidoMaterno,
    dbo.Empleados.Nombres,
    dbo.RecetaDetalle.idItem,
    dbo.FactCatalogoBienesInsumos.Codigo,
    dbo.FactCatalogoBienesInsumos.Nombre as Medicamento,
    dbo.RecetaDetalle.CantidadPedida,
    dbo.RecetaDetalle.CantidadDespachada,
    dbo.RecetaDetalle.idDosisRecetada,
    dbo.RecetaDetalle.MotivoAnulacionMedico,
    '' as Dosis,
    '' as DatoProrenata
FROM
    dbo.RecetaCabecera
    INNER JOIN dbo.RecetaDetalle ON dbo.RecetaCabecera.idReceta = dbo.RecetaDetalle.idReceta
    INNER JOIN dbo.RecetaEstadosDetalle ON dbo.RecetaDetalle.idEstadoDetalle = dbo.RecetaEstadosDetalle.idEstadoDetalle
    INNER JOIN dbo.FactCatalogoBienesInsumos ON dbo.RecetaDetalle.idItem = dbo.FactCatalogoBienesInsumos.IdProducto
    INNER JOIN dbo.Medicos ON dbo.RecetaCabecera.idMedicoReceta = dbo.Medicos.IdMedico
    INNER JOIN dbo.Empleados ON dbo.Medicos.IdEmpleado = dbo.Empleados.IdEmpleado
WHERE
    (dbo.RecetaCabecera.IdPuntoCarga = 5)
    AND (
        dbo.RecetaCabecera.idCuentaAtencion = @IdCuentaAtencion
        and dbo.RecetaDetalle.idDosisRecetada is not null
    )
    and dbo.RecetaCabecera.IdEstado = 2
    AND dbo.RecetaCabecera.FechaReceta <= @FechaVisita
    and not dbo.RecetaDetalle.CantidadDespachada is null