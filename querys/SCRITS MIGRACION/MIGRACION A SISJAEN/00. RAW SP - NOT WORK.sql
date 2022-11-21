CREATE PROCEDURE
    [dbo].[FarmDevuelveSaldosConSinLotesPorAlmacen](@IdAlmacen varchar(max),
                                                    @Orden int, --ordenado por    1=nombre, 0=codigo
                                                    @Reporte varchar(50), --1->saldos consolidados sin lotes          0->saldos detallados con lotes
                                                    @Filtro varchar(1) --filtrado  por      1->StockMinimo<=saldo    0->nada
)
AS
SET NOCOUNT ON 
    if @Reporte = '1'
        begin
            --saldos consolidados
            if
                    @Orden = 1
                begin
                    --ordenado por Nombre
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldo.idAlmacen,
                                   farmSaldo.idProducto,
                                   farmSaldo.Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   farmSaldo.cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldo.IdTipoSalidaBienInsumo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                     LEFT OUTER JOIN
                                 SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                 ON farmSaldo.idProducto =FactCatalogoBienesInsumos.IdProducto
                            where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > farmSaldo.cantidad
                            order by FactCatalogoBienesInsumos.Nombre
                        end
                    else
                        -- ABCDEFGHIJKLWXYZ
                        begin
                            if @IdAlmacen = '-1' BEGIN
                                exec SISJAEN.dbo.FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General @Orden;
                            END
                            ELSE BEGIN
                                SELECT farmSaldo.idAlmacen,
                                       farmSaldo.idProducto,
                                       farmSaldo.Precio,
                                       FactCatalogoBienesInsumos.Codigo,
                                       FactCatalogoBienesInsumos.Nombre,
                                       farmSaldo.cantidad,
                                       FactCatalogoBienesInsumos.StockMinimo,
                                       farmSaldo.IdTipoSalidaBienInsumo,
                                       FactCatalogoBienesInsumos.TipoProducto,
                                       FactCatalogoBienesInsumos.FormaFarmaceutica,
                                       FactCatalogoBienesInsumos.PrecioDistribucion
                                FROM SIGH.dbo.farmSaldo AS farmSaldo
                                         LEFT OUTER JOIN
                                     SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     ON farmSaldo.idProducto = FactCatalogoBienesInsumos.IdProducto
                                where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                order by FactCatalogoBienesInsumos.Nombre
                            END;
                        end
                end
            else
                begin
                    --ordenado por Codigo
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldo.idAlmacen,
                                   farmSaldo.idProducto,
                                   farmSaldo.Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   farmSaldo.cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldo.IdTipoSalidaBienInsumo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                     LEFT OUTER JOIN
                                 SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                 ON farmSaldo.idProducto = FactCatalogoBienesInsumos.IdProducto
                            where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > farmSaldo.cantidad
                            order by FactCatalogoBienesInsumos.codigo
                        end
                    else

                        begin
                            if @IdAlmacen = '-1' BEGIN
                                exec SISJAEN.dbo.FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General @Orden;
                            END
                            ELSE BEGIN
                                SELECT farmSaldo.idAlmacen,
                                       farmSaldo.idProducto,
                                       farmSaldo.Precio,
                                       FactCatalogoBienesInsumos.Codigo,
                                       FactCatalogoBienesInsumos.Nombre,
                                       farmSaldo.cantidad,
                                       FactCatalogoBienesInsumos.StockMinimo,
                                       farmSaldo.IdTipoSalidaBienInsumo,
                                       FactCatalogoBienesInsumos.TipoProducto,
                                       FactCatalogoBienesInsumos.FormaFarmaceutica,
                                       FactCatalogoBienesInsumos.PrecioDistribucion
                                FROM SIGH.dbo.farmSaldo AS farmSaldo
                                         LEFT OUTER JOIN
                                     SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     ON farmSaldo.idProducto = FactCatalogoBienesInsumos.IdProducto
                                where farmSaldo.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                order by FactCatalogoBienesInsumos.codigo
                            END;
                        end

                end
        end
    else
        begin
            --SALDOS DETALLADOS CON LOTES
            if
                    @Orden = 1
                begin
                    --ordenado por Nombre
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldoDetallado.idAlmacen,
                                   farmSaldoDetallado.idProducto,
                                   (SELECT farmSaldo.precio
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   (SELECT farmSaldo.cantidad
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldoDetallado.Lote,
                                   farmSaldoDetallado.FechaVencimiento,
                                   farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     RIGHT OUTER JOIN
                                 SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                 ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                            where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > cantidad
                            order by FactCatalogoBienesInsumos.Nombre
                        end
                    else
                        begin

                            -- LISTAR DE TODOS LOS ALMACENES Y FARMACIAS
                            if @IdAlmacen = '-1'
                                begin
                                    exec SISJAEN.dbo.FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_Detallado @Orden;
                                end
                            else
                                begin

                                    SELECT farmSaldoDetallado.idAlmacen,
                                           farmSaldoDetallado.idProducto,
                                           (SELECT farmSaldo.precio
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                           FactCatalogoBienesInsumos.Codigo,
                                           FactCatalogoBienesInsumos.Nombre,
                                           (SELECT farmSaldo.cantidad
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                           FactCatalogoBienesInsumos.StockMinimo,
                                           farmSaldoDetallado.Lote,
                                           farmSaldoDetallado.FechaVencimiento,
                                           farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                           FactCatalogoBienesInsumos.TipoProducto,
                                           FactCatalogoBienesInsumos.FormaFarmaceutica,
                                           FactCatalogoBienesInsumos.PrecioDistribucion
                                    FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                             RIGHT OUTER JOIN
                                         SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                         ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                                    where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                    order by FactCatalogoBienesInsumos.Nombre
                                end;
                        end
                end
            else
                begin
                    --ordenado por Codigo
                    if
                            @Filtro = '1'
                        begin
                            --StockMinimo<=saldo
                            SELECT farmSaldoDetallado.idAlmacen,
                                   farmSaldoDetallado.idProducto,
                                   (SELECT farmSaldo.precio
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                   FactCatalogoBienesInsumos.Codigo,
                                   FactCatalogoBienesInsumos.Nombre,
                                   (SELECT farmSaldo.cantidad
                                    FROM SIGH.dbo.farmSaldo AS farmSaldo
                                    WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                      AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                      AND farmSaldo.idTipoSalidaBienInsumo =
                                          farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                   FactCatalogoBienesInsumos.StockMinimo,
                                   farmSaldoDetallado.Lote,
                                   farmSaldoDetallado.FechaVencimiento,
                                   farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                   farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                   FactCatalogoBienesInsumos.TipoProducto,
                                   FactCatalogoBienesInsumos.FormaFarmaceutica,
                                   FactCatalogoBienesInsumos.PrecioDistribucion
                            FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                     RIGHT OUTER JOIN
                                 SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                 ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                            where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                              and FactCatalogoBienesInsumos.StockMinimo > cantidad
                            order by FactCatalogoBienesInsumos.codigo
                        end
                    else
                        begin

                            -- LISTAR DE TODOS LOS ALMACENES Y FARMACIAS
                            if @IdAlmacen = '-1'
                                begin
                                    exec SISJAEN.dbo.FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_Detallado @Orden;
                                end
                            else
                                begin
                                    SELECT farmSaldoDetallado.idAlmacen,
                                           farmSaldoDetallado.idProducto,
                                           (SELECT farmSaldo.precio
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Precio,
                                           FactCatalogoBienesInsumos.Codigo,
                                           FactCatalogoBienesInsumos.Nombre,
                                           (SELECT farmSaldo.cantidad
                                            FROM SIGH.dbo.farmSaldo AS farmSaldo
                                            WHERE farmSaldo.idProducto = farmSaldoDetallado.idProducto
                                              AND farmSaldo.idAlmacen = farmSaldoDetallado.idAlmacen
                                              AND farmSaldo.idTipoSalidaBienInsumo =
                                                  farmSaldoDetallado.idTipoSalidaBienInsumo) AS Cantidad,
                                           FactCatalogoBienesInsumos.StockMinimo,
                                           farmSaldoDetallado.Lote,
                                           farmSaldoDetallado.FechaVencimiento,
                                           farmSaldoDetallado.Cantidad                       AS CantidadLote,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumo,
                                           farmSaldoDetallado.IdTipoSalidaBienInsumo         AS IdTipoSalidaBienInsumoSaldo,
                                           FactCatalogoBienesInsumos.TipoProducto,
                                           FactCatalogoBienesInsumos.FormaFarmaceutica,
                                           FactCatalogoBienesInsumos.PrecioDistribucion

                                    FROM SIGH.dbo.FactCatalogoBienesInsumos AS FactCatalogoBienesInsumos
                                             RIGHT OUTER JOIN
                                         SIGH.dbo.farmSaldoDetallado AS farmSaldoDetallado
                                         ON FactCatalogoBienesInsumos.IdProducto = farmSaldoDetallado.idProducto
                                    where farmSaldoDetallado.IdAlmacen IN (SELECT Name FROM dbo.splitstring(@IdAlmacen, ','))
                                    order by FactCatalogoBienesInsumos.codigo
                                end;
                        end

                end
        end