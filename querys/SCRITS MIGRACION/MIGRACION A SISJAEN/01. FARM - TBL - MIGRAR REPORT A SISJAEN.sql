-- // Ejecutar procedimiento
CREATE TABLE [HGJ_FARM_REPORTE_PACIENTE] (
  [token] varchar(255) COLLATE Modern_Spanish_CI_AS  NULL,
  [fecha] date  NULL,
  [idProducto] int  NULL,
  [codigo] varchar(20) COLLATE Modern_Spanish_CI_AS  NULL,
  [denominacion] varchar(500) COLLATE Modern_Spanish_CI_AS  NULL,
  [cantidad] int  NULL,
  [precio] money  NULL,
  [cod_diagnostico] varchar(10) COLLATE Modern_Spanish_CI_AS  NULL,
  [diagnostico] varchar(500) COLLATE Modern_Spanish_CI_AS  NULL
)

GO