SELECT
    dbo.FuentesFinanciamientoTarifas.idFuenteFinanciamiento,
    dbo.FuentesFinanciamientoTarifas.idTipoFinanciamiento,
    dbo.TiposFinanciamiento.Descripcion
FROM
    dbo.FuentesFinanciamientoTarifas
    LEFT OUTER JOIN dbo.TiposFinanciamiento ON dbo.FuentesFinanciamientoTarifas.idTipoFinanciamiento = dbo.TiposFinanciamiento.IdTipoFinanciamiento
where
    dbo.FuentesFinanciamientoTarifas.idFuenteFinanciamiento = 3
Order by
    dbo.TiposFinanciamiento.Descripcion