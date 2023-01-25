ALTER procedure [dbo].[AtencionesEliminarAlta] ----abrircuenta         
(
    @IdAtencion int,
    @motivo VarChar(1000),
    @idusuario int
) as declare @esregistro integer declare @idcuentaatencion integer
set
    @esregistro =(
        select
            COUNT(*)
        from
            sigh..AtencionesMotivoEliminarAlta
        where
            IdAtencion = @IdAtencion
    )
set
    @idcuentaatencion =(
        select
            idcuentaatencion
        from
            sigh..Atenciones
        where
            IdAtencion = @IdAtencion
    )
if @esregistro <> 0 begin
    update
        sigh..AtencionesMotivoEliminarAlta
    set
        motivo = @motivo,
        idusuario = @idusuario,
        fecha = getdate()
    where
        idatencion = @IdAtencion
end
else begin
    insert into
        sigh..AtencionesMotivoEliminarAlta (idatencion, motivo, idusuario, fecha)
    values
        (
            @idatencion,
            @motivo,
            @idusuario,
            getdate()
        )
end

update
    sigh..Atenciones
    set
        IdDestinoAtencion = null,
        IdMedicoEgreso = null,
        FechaEgreso = null,
        HoraEgreso = null,
        IdCondicionAlta = null,
        IdTipoAlta = null,
        idEstadoAtencion = 1
    where
        IdAtencion = @IdAtencion

update
    sigh..FacturacionCuentasAtencion
    set
        IdEstado = 1
    where
        IdCuentaAtencion = @idcuentaatencion

delete sigh..AtencionesDiagnosticos
    where
        IdAtencion = @IdAtencion
        and IdClasificacionDx = 3

delete sigh..AtencionesDatosAdicionalesAlta
    where
        idAtencion = @IdAtencion