SELECT
    dbo.m_servicios.ser_CodSer AS dServicioCodigo,
    dbo.m_servicios.ser_Descripcion AS dServicio,
    dbo.m_servicios.ser_Hosp AS Hosp,
    rc.rc01_IdSexo,
    rc.rc01_EdadMin,
    rc.rc01_EdadMax
FROM
    dbo.a_detallereglasconvenio
    INNER JOIN dbo.a_serviciosconvenio ON dbo.a_serviciosconvenio.src_IdRCC = dbo.a_detallereglasconvenio.rcc_IdRCC
    INNER JOIN dbo.a_rc01 rc ON dbo.a_serviciosconvenio.src_IdRegla = rc.rc01_IdRegla
    INNER JOIN dbo.m_servicios ON dbo.m_servicios.ser_IdServicio = rc.rc01_IdServicio
WHERE
    dbo.a_detallereglasconvenio.rcc_IdRCC = '001'
    AND dbo.a_detallereglasconvenio.rcc_IdConvenio = '0'
ORDER BY
    dbo.m_servicios.ser_CodSer