CREATE TABLE [HGJ_HISTORIAS_CLINICAS_BITACORA] (
  [id] INT NOT NULL IDENTITY(1,1) PRIMARY KEY,
  [NroHistoriaClinicaAnterior] int  NOT NULL,
  [NroHistoriaClinicaNueva] int  NOT NULL,
  [IdPaciente] int  NOT NULL,
  [FechaHora] datetime DEFAULT getdate() NOT NULL
)
