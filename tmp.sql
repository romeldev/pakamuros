WITH UltimaEstancia AS (
	SELECT *
	FROM  AtencionesEstanciaHospitalaria AS Estancias1
	LEFT JOIN AtencionesEstanciaHospitalaria AS Estancias2
	ON (Estancias1.IdAtencion = Estancias2.IdAtencion AND Estancias1.Secuencia < Estancias2.Secuencia)
	WHERE Estancias2.Secuencia IS NULL
)
SELECT * FROM UltimaEstancia


SELECT
	IdEstanciaHospitalaria AS IdEstancia,
    Secuencia AS Secuencia,
    FechaOcupacion AS FechaOcupacion,
    HoraOcupacion AS HoraOcupacion,
    FechaDesocupacion AS FechaDesocupacion,
    HoraDesocupacion AS HoraDesocupacion,
    IdServicio AS IdServicio,
    IdCama AS IdCama,
    DiasEstancia AS DiasEstancia,
    IdMedicoOrdena AS IdMedicoEnvia,
    IdFacturacionServicio AS IdFacturacionServicio,
    IdAtencion AS IdAtencion,
    LlegoAlServicio AS Recibido,
    idProducto AS IdProducto,
    IdMedicoOrdenaOrigen AS IdMedicoRecibe,
    IdDiagnostico AS IdDiagnostico,
    IdUsuarioAuditoria AS IdUsuarioAuditoria
FROM  AtencionesEstanciaHospitalaria