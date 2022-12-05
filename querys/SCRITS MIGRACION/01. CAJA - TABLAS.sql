USE [SISJAEN];
CREATE TABLE [HGJ_FACTURACION_TIPO_OPERACION] (
  [id] INT IDENTITY PRIMARY KEY,
  [descripcion] varchar(50) COLLATE Modern_Spanish_CI_AS NOT NULL,
);

INSERT INTO [HGJ_FACTURACION_TIPO_OPERACION] ([descripcion]) VALUES ('ENVÍO');
INSERT INTO [HGJ_FACTURACION_TIPO_OPERACION] ([descripcion]) VALUES ('ANULACIÓN');


CREATE TABLE [HGJ_FACTURACION_ELECTRONICA_CONTROL] (
  [id] int IDENTITY(1, 1) NOT NULL,
  [id_tipo_comprobante] int NOT NULL,
  [idComprobantePago] int NOT NULL,
  [tipo_operacion] int NOT NULL,
  [fecha] datetime DEFAULT getdate() NOT NULL,
  [enviado] int DEFAULT 0 NOT NULL,
  [respuesta] text COLLATE Modern_Spanish_CI_AS NULL,
  [respuesta_tiket] text COLLATE Modern_Spanish_CI_AS NULL,
  [origen] nvarchar(255) COLLATE Modern_Spanish_CI_AS DEFAULT 'CAJA' NOT NULL,
  CONSTRAINT [FK__HGJ_FACTU__tipo___31104EE9] FOREIGN KEY ([tipo_operacion]) REFERENCES [HGJ_FACTURACION_TIPO_OPERACION] ([id]) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT [PK__HGJ_FACT__3213E83F444BE736] PRIMARY KEY CLUSTERED ([id]) WITH (
    PAD_INDEX = OFF,
    STATISTICS_NORECOMPUTE = OFF,
    IGNORE_DUP_KEY = OFF,
    ALLOW_ROW_LOCKS = ON,
    ALLOW_PAGE_LOCKS = ON
  )
);

ALTER TABLE HGJ_FACTURACION_ELECTRONICA_CONTROL
ADD procesado int DEFAULT 0 NOT NULL;

USE [SIGH];
/*INSERT IGV IN PARAMETRO*/
INSERT INTO [Parametros] ([IdParametro], [Tipo], [Codigo], [ValorTexto], [ValorInt], [ValorFloat], [Descripcion], [Grupo])
VALUES ( 533,  'CAJA', 'FActuraIGV', 'N', NULL, NULL, 'S (El importe de la FACTURA se incrementa en 18% (igv))', 'Caja');

INSERT INTO [Parametros] ([IdParametro], [Tipo], [Codigo], [ValorTexto], [ValorInt], [ValorFloat], [Descripcion], [Grupo])
VALUES (377, 'CAJA', 'SOLO_FACTURA_BOLETA', 'S', NULL, NULL, 'S=(Caja solo emite Boletas y Facturas)', 'SUNAT');
/*UPDATES CAJAS A BOLETA*/
UPDATE CajaCaja SET IdTipoComprobante = 3 WHERE IdCaja IN (2,14,17);
UPDATE CajaTiposComprobante SET Descripcion= 'Boleta' WHERE IdTipoComprobante = 4;
UPDATE CajaTiposComprobante SET Descripcion= 'Boleta NO USAR' WHERE IdTipoComprobante = 3;

ALTER TABLE SIGH.DBO.CajaDevoluciones
ADD  IdGestionCaja int,
IdEstadoComprobante int,
notaCreditoNumero nvarchar(255),
external_id nvarchar(255);

ALTER TABLE SIGH.DBO.CajaNroDocumento
ADD FacturaSinIGV bit DEFAULT 0 NOT NULL;
