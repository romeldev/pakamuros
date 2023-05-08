SELECT Almacen.descripcion, Bien.idProducto,Bien.Codigo, Bien.Nombre, SaldoDet.Lote, cast( SaldoDet.FechaVencimiento AS DATE) AS FechaVencimiento,
SUM(SaldoDet.Cantidad) AS Cantidad, SaldoDet.Precio,
STUFF((SELECT ' - (' + RTRIM(FMD.RegistroSanitario)+') '
            FROM farmMovimientoDetalle as FMD
			INNER JOIN farmMovimiento AS FM
			ON FM.MovNumero = FMD.MovNumero AND FM.MovTipo = FMD.MovTipo
			WHERE FM.MovTipo = 'E' AND FM.idAlmacenOrigen IN (1,2,3)
			AND FM.idEstadoMovimiento = 1
			AND FMD.RegistroSanitario IS NOT NULL
			AND FMD.idProducto = Bien.IdProducto
			GROUP BY FMD.RegistroSanitario
			ORDER BY FMD.RegistroSanitario
              FOR XML PATH(''),TYPE).value('(./text())[1]','VARCHAR(MAX)'),1,2,'') AS RegistroSanitario
FROM farmSaldoDetallado AS SaldoDet
INNER JOIN FactCatalogoBienesInsumos AS Bien ON SaldoDet.idProducto = Bien.IdProducto
INNER JOIN farmAlmacen AS Almacen ON Almacen.idAlmacen = SaldoDet.idAlmacen
GROUP BY Almacen.descripcion,Bien.idProducto, Bien.Codigo,Bien.Codigo, Bien.Nombre, SaldoDet.Lote, cast( SaldoDet.FechaVencimiento AS DATE),
SaldoDet.Cantidad, SaldoDet.Precio
ORDER BY Bien.Nombre ASC
