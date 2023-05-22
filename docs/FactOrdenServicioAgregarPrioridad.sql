ALTER procedure [dbo].[FactOrdenServicioAgregarPrioridad] (
    @IdOrden int output,
    @IdPuntoCarga int,
    @IdPaciente int,
    @IdCuentaAtencion int,
    @IdServicioPaciente int,
    @idTipoFinanciamiento int,
    @idFuenteFinanciamiento int,
    @FechaCreacion DateTime,
    @IdUsuario int,
    @FechaDespacho DateTime,
    @IdUsuarioDespacho int,
    @IdEstadoFacturacion int,
    @FechaHoraRealizaCpt datetime,
    @IdUsuarioAuditoria int,
    @IdPrioridad int
) as declare @idproducto int declare @precio money declare @idordenB int declare @esregistro int
set
    @IdOrden = 0 if @IdPrioridad = 1 begin
Set
    @idproducto = (
        SELECT
            sigh.dbo.FactCatalogoServicios.idproducto
        FROM
            sigh.dbo.FactCatalogoServicios
        WHERE
            sigh.dbo.FactCatalogoServicios.codigoSIS = '99285'
    )
set
    @precio = (
        select
            sigh.dbo.FactCatalogoServiciosHosp.PrecioUnitario
        from
            sigh.dbo.FactCatalogoServiciosHosp
        where
            sigh.dbo.FactCatalogoServiciosHosp.IdProducto = @idproducto
            and IdTipoFinanciamiento = @idTipoFinanciamiento
    ) --set @idordenB = (select sigh.dbo.FactOrdenServicio.IdOrden from sigh.dbo.FactOrdenServicio where sigh.dbo.FactOrdenServicio.IdCuentaAtencion=@IdCuentaAtencion and sigh.dbo.FactOrdenServicio.IdPuntoCarga=10)                                      
insert into
    FactOrdenServicio (
        IdPuntoCarga,
        IdPaciente,
        IdCuentaAtencion,
        IdServicioPaciente,
        idTipoFinanciamiento,
        idFuenteFinanciamiento,
        FechaCreacion,
        IdUsuario,
        FechaDespacho,
        IdUsuarioDespacho,
        IdEstadoFacturacion,
        FechaHoraRealizaCpt
    )
values
    (
        1,
        @IdPaciente,
        @IdCuentaAtencion,
        @IdServicioPaciente,
        @idTipoFinanciamiento,
        @idFuenteFinanciamiento,
        @FechaCreacion,
        @IdUsuario,
        @FechaCreacion,
        @IdUsuarioDespacho,
        1,
        @FechaCreacion
    )
set
    @IdOrden = @ @identity
insert into
    FacturacionServicioDespacho(
        idOrden,
        IdProducto,
        Cantidad,
        Precio,
        Total,
        labConfHIS,
        grupoHIS,
        subgrupoHIS
    )
values
    (
        @idOrden,
        @IdProducto,
        1,
        @Precio,
        @Precio,
        '',
        0,
        0
    )
insert into
    FacturacionServicioFinanciamientos (
        idOrden,
        idProducto,
        IdTipoFinanciamiento,
        CantidadFinanciada,
        PrecioFinanciado,
        TotalFinanciado,
        FechaAutoriza,
        IdUsuarioAutoriza,
        IdFuenteFinanciamiento
    )
values
    (
        @idOrden,
        @idproducto,
        @idTipoFinanciamiento,
        1,
        @precio,
        @precio,
        @FechaCreacion,
        @IdUsuario,
        @IdFuenteFinanciamiento
    )
end
else if @IdPrioridad = 2 begin
Set
    @idproducto = (
        SELECT
            sigh.dbo.FactCatalogoServicios.idproducto
        FROM
            sigh.dbo.FactCatalogoServicios
        WHERE
            sigh.dbo.FactCatalogoServicios.codigoSIS = '99284'
    )
set
    @precio = (
        select
            sigh.dbo.FactCatalogoServiciosHosp.PrecioUnitario
        from
            sigh.dbo.FactCatalogoServiciosHosp
        where
            sigh.dbo.FactCatalogoServiciosHosp.IdProducto = @idproducto
            and IdTipoFinanciamiento = @idTipoFinanciamiento
    ) --set @idordenB = (select sigh.dbo.FactOrdenServicio.IdOrden from sigh.dbo.FactOrdenServicio where sigh.dbo.FactOrdenServicio.IdCuentaAtencion=@IdCuentaAtencion and sigh.dbo.FactOrdenServicio.IdPuntoCarga=10)                                      
insert into
    FactOrdenServicio (
        IdPuntoCarga,
        IdPaciente,
        IdCuentaAtencion,
        IdServicioPaciente,
        idTipoFinanciamiento,
        idFuenteFinanciamiento,
        FechaCreacion,
        IdUsuario,
        FechaDespacho,
        IdUsuarioDespacho,
        IdEstadoFacturacion,
        FechaHoraRealizaCpt
    )
values
    (
        1,
        @IdPaciente,
        @IdCuentaAtencion,
        @IdServicioPaciente,
        @idTipoFinanciamiento,
        @idFuenteFinanciamiento,
        @FechaCreacion,
        @IdUsuario,
        @FechaCreacion,
        @IdUsuarioDespacho,
        1,
        @FechaCreacion
    )
set
    @IdOrden = @ @identity
insert into
    FacturacionServicioDespacho(
        idOrden,
        IdProducto,
        Cantidad,
        Precio,
        Total,
        labConfHIS,
        grupoHIS,
        subgrupoHIS
    )
values
    (
        @idOrden,
        @IdProducto,
        1,
        @Precio,
        @Precio,
        '',
        0,
        0
    )
insert into
    FacturacionServicioFinanciamientos (
        idOrden,
        idProducto,
        IdTipoFinanciamiento,
        CantidadFinanciada,
        PrecioFinanciado,
        TotalFinanciado,
        FechaAutoriza,
        IdUsuarioAutoriza,
        IdFuenteFinanciamiento
    )
values
    (
        @idOrden,
        @idproducto,
        @idTipoFinanciamiento,
        1,
        @precio,
        @precio,
        @FechaCreacion,
        @IdUsuario,
        @IdFuenteFinanciamiento
    )
end
else if @IdPrioridad = 3 begin
Set
    @idproducto = (
        SELECT
            sigh.dbo.FactCatalogoServicios.idproducto
        FROM
            sigh.dbo.FactCatalogoServicios
        WHERE
            sigh.dbo.FactCatalogoServicios.codigoSIS = '99283'
    )
set
    @precio = (
        select
            sigh.dbo.FactCatalogoServiciosHosp.PrecioUnitario
        from
            sigh.dbo.FactCatalogoServiciosHosp
        where
            sigh.dbo.FactCatalogoServiciosHosp.IdProducto = @idproducto
            and IdTipoFinanciamiento = @idTipoFinanciamiento
    ) --set @idordenB = (select sigh.dbo.FactOrdenServicio.IdOrden from sigh.dbo.FactOrdenServicio where sigh.dbo.FactOrdenServicio.IdCuentaAtencion=@IdCuentaAtencion and sigh.dbo.FactOrdenServicio.IdPuntoCarga=10)                                      
insert into
    FactOrdenServicio (
        IdPuntoCarga,
        IdPaciente,
        IdCuentaAtencion,
        IdServicioPaciente,
        idTipoFinanciamiento,
        idFuenteFinanciamiento,
        FechaCreacion,
        IdUsuario,
        FechaDespacho,
        IdUsuarioDespacho,
        IdEstadoFacturacion,
        FechaHoraRealizaCpt
    )
values
    (
        1,
        @IdPaciente,
        @IdCuentaAtencion,
        @IdServicioPaciente,
        @idTipoFinanciamiento,
        @idFuenteFinanciamiento,
        @FechaCreacion,
        @IdUsuario,
        @FechaCreacion,
        @IdUsuarioDespacho,
        1,
        @FechaCreacion
    )
set
    @IdOrden = @ @identity
insert into
    FacturacionServicioDespacho(
        idOrden,
        IdProducto,
        Cantidad,
        Precio,
        Total,
        labConfHIS,
        grupoHIS,
        subgrupoHIS
    )
values
    (
        @idOrden,
        @IdProducto,
        1,
        @Precio,
        @Precio,
        '',
        0,
        0
    )
insert into
    FacturacionServicioFinanciamientos (
        idOrden,
        idProducto,
        IdTipoFinanciamiento,
        CantidadFinanciada,
        PrecioFinanciado,
        TotalFinanciado,
        FechaAutoriza,
        IdUsuarioAutoriza,
        IdFuenteFinanciamiento
    )
values
    (
        @idOrden,
        @idproducto,
        @idTipoFinanciamiento,
        1,
        @precio,
        @precio,
        @FechaCreacion,
        @IdUsuario,
        @IdFuenteFinanciamiento
    )
end
else begin
Set
    @idproducto = (
        SELECT
            sigh.dbo.FactCatalogoServicios.idproducto
        FROM
            sigh.dbo.FactCatalogoServicios
        WHERE
            sigh.dbo.FactCatalogoServicios.codigoSIS = '99282'
    )
set
    @precio = (
        select
            sigh.dbo.FactCatalogoServiciosHosp.PrecioUnitario
        from
            sigh.dbo.FactCatalogoServiciosHosp
        where
            sigh.dbo.FactCatalogoServiciosHosp.IdProducto = @idproducto
            and IdTipoFinanciamiento = @idTipoFinanciamiento
    ) --set @idordenB = (select sigh.dbo.FactOrdenServicio.IdOrden from sigh.dbo.FactOrdenServicio where sigh.dbo.FactOrdenServicio.IdCuentaAtencion=@IdCuentaAtencion and sigh.dbo.FactOrdenServicio.IdPuntoCarga=10)                   
insert into
    FactOrdenServicio (
        IdPuntoCarga,
        IdPaciente,
        IdCuentaAtencion,
        IdServicioPaciente,
        idTipoFinanciamiento,
        idFuenteFinanciamiento,
        FechaCreacion,
        IdUsuario,
        FechaDespacho,
        IdUsuarioDespacho,
        IdEstadoFacturacion,
        FechaHoraRealizaCpt
    )
values
    (
        1,
        @IdPaciente,
        @IdCuentaAtencion,
        @IdServicioPaciente,
        @idTipoFinanciamiento,
        @idFuenteFinanciamiento,
        @FechaCreacion,
        @IdUsuario,
        @FechaCreacion,
        @IdUsuarioDespacho,
        1,
        @FechaCreacion
    )
set
    @IdOrden = @ @identity
insert into
    FacturacionServicioDespacho(
        idOrden,
        IdProducto,
        Cantidad,
        Precio,
        Total,
        labConfHIS,
        grupoHIS,
        subgrupoHIS
    )
values
    (
        @idOrden,
        @IdProducto,
        1,
        @Precio,
        @Precio,
        '',
        0,
        0
    )
insert into
    FacturacionServicioFinanciamientos (
        idOrden,
        idProducto,
        IdTipoFinanciamiento,
        CantidadFinanciada,
        PrecioFinanciado,
        TotalFinanciado,
        FechaAutoriza,
        IdUsuarioAutoriza,
        IdFuenteFinanciamiento
    )
values
    (
        @idOrden,
        @idproducto,
        @idTipoFinanciamiento,
        1,
        @precio,
        @precio,
        @FechaCreacion,
        @IdUsuario,
        @IdFuenteFinanciamiento
    )
end
set
    @esregistro = (
        select
            COUNT(*)
        from
            sigh.dbo.FactOrdenServicio
            inner join sigh.dbo.Atenciones on sigh.dbo.FactOrdenServicio.IdCuentaAtencion = sigh.dbo.Atenciones.IdCuentaAtencion
            inner join sigh.dbo.FacturacionServicioDespacho on sigh.dbo.FacturacionServicioDespacho.idOrden = sigh.dbo.FactOrdenServicio.IdOrden
            inner join sigh.dbo.FactCatalogoServicios on sigh.dbo.FactCatalogoServicios.IdProducto = sigh.dbo.FacturacionServicioDespacho.IdProducto
        where
            sigh.dbo.FactCatalogoServicios.codigoSIS in ('062', '063')
            and sigh.dbo.FactOrdenServicio.IdCuentaAtencion = @IdCuentaAtencion
    )
set
    @idorden = 0 if @esregistro = 1 begin
set
    @idordenB = (
        select
            sigh.dbo.FactOrdenServicio.IdOrden
        from
            sigh.dbo.FactOrdenServicio
            inner join sigh.dbo.Atenciones on sigh.dbo.FactOrdenServicio.IdCuentaAtencion = sigh.dbo.Atenciones.IdCuentaAtencion
            inner join sigh.dbo.FacturacionServicioDespacho on sigh.dbo.FacturacionServicioDespacho.idOrden = sigh.dbo.FactOrdenServicio.IdOrden
            inner join sigh.dbo.FactCatalogoServicios on sigh.dbo.FactCatalogoServicios.IdProducto = sigh.dbo.FacturacionServicioDespacho.IdProducto
        where
            sigh.dbo.FactCatalogoServicios.codigoSIS in ('062', '063')
            and sigh.dbo.FactOrdenServicio.IdCuentaAtencion = @IdCuentaAtencion
    ) delete FacturacionServicioFinanciamientos
where
    idOrden = @idordenB delete FacturacionServicioDespacho
where
    IdOrden = @idordenB delete FactOrdenServicio
where
    IdOrden = @idordenB
end