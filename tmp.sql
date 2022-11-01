ALTER PROCEDURE [dbo].[CatalogoServiciosSeleccionarSoloConPreciosEnParticular] (@IdPuntoCarga Integer, @IdCuentaAtencion Integer) AS declare @idfuentefinancimiento integer
Set
    @idfuentefinancimiento =(
        select
            idFuenteFinanciamiento
        from
            Atenciones
        where
            IdCuentaAtencion = @IdCuentaAtencion
    )
if @IdCuentaAtencion = 0 begin
    SELECT
        dbo.FactCatalogoServicios.IdProducto,
        dbo.FactCatalogoServicios.Codigo,
        dbo.FactCatalogoServicios.Nombre,
        dbo.FactCatalogoServicios.idEstado
    FROM
        dbo.FactCatalogoServicios
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosPtos ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosPtos.idProducto
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosHosp ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosHosp.IdProducto
    WHERE
        --dbo.FactCatalogoServiciosPtos.idPuntoCarga = @IdPuntoCarga and dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento = 2 AND dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio = 1
        (
            dbo.FactCatalogoServiciosPtos.idPuntoCarga = @IdPuntoCarga
        )
        AND (
            dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento = 2
        )
        AND (
            (dbo.FactCatalogoServiciosHosp.PrecioUnitario > 0)
            OR (dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio = 1)
        )
        AND (dbo.FactCatalogoServicios.EsCPT = 1)
        and dbo.FactCatalogoServicios.idEstado <> 0 -- OR (dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio = 1)
    ORDER BY
        dbo.FactCatalogoServicios.Nombre
    END
else begin IF @idfuentefinancimiento = 3 BEGIN
    SELECT
        dbo.FactCatalogoServicios.IdProducto,
        dbo.FactCatalogoServicios.Codigo,
        dbo.FactCatalogoServicios.Nombre,
        dbo.FactCatalogoServicios.idEstado
    FROM
        dbo.FactCatalogoServicios
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosPtos ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosPtos.idProducto
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosHosp ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosHosp.IdProducto
    WHERE
        --dbo.FactCatalogoServiciosPtos.idPuntoCarga = @IdPuntoCarga and dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento = 2 AND dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio = 1
        (
            dbo.FactCatalogoServiciosPtos.idPuntoCarga = @IdPuntoCarga
        )
        AND (
            dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento = 2
        )
        AND (
            (dbo.FactCatalogoServiciosHosp.PrecioUnitario > 0)
            OR (dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio = 1)
        )
        AND (dbo.FactCatalogoServicios.EsCPT = 1)
        and dbo.FactCatalogoServicios.idEstado <> 0 -- OR (dbo.FactCatalogoServiciosHosp.SeUsaSinPrecio = 1)
    ORDER BY
        dbo.FactCatalogoServicios.Nombre
    END
ELSE BEGIN IF @idfuentefinancimiento = 4
    SELECT
        dbo.FactCatalogoServicios.IdProducto,
        dbo.FactCatalogoServicios.Codigo,
        dbo.FactCatalogoServicios.Nombre,
        dbo.FactCatalogoServicios.idEstado
    FROM
        dbo.FactCatalogoServicios
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosPtos ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosPtos.idProducto
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosHosp ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosHosp.IdProducto
    WHERE
        (
            dbo.FactCatalogoServiciosPtos.idPuntoCarga = @IdPuntoCarga
            AND (
                dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento = 19
            )
            AND (dbo.FactCatalogoServicios.EsCPT = 1)
        )
        and dbo.FactCatalogoServicios.idEstado <> 0
    ORDER BY
        dbo.FactCatalogoServicios.Nombre
else
    SELECT
        dbo.FactCatalogoServicios.IdProducto,
        dbo.FactCatalogoServicios.Codigo,
        dbo.FactCatalogoServicios.Nombre,
        dbo.FactCatalogoServicios.idEstado
    FROM
        dbo.FactCatalogoServicios
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosPtos ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosPtos.idProducto
        RIGHT OUTER JOIN dbo.FactCatalogoServiciosHosp ON dbo.FactCatalogoServicios.IdProducto = dbo.FactCatalogoServiciosHosp.IdProducto
    WHERE
        (
            dbo.FactCatalogoServiciosPtos.idPuntoCarga = @IdPuntoCarga
            AND (
                dbo.FactCatalogoServiciosHosp.IdTipoFinanciamiento = 1
            )
            AND (dbo.FactCatalogoServicios.EsCPT = 1)
        )
        and dbo.FactCatalogoServicios.idEstado <> 0
    ORDER BY
        dbo.FactCatalogoServicios.Nombre
    END
    end
