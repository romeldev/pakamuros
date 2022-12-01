USE [SISFILIACION]
CREATE PROCEDURE HGJ_CREATE_OR_UPDATE_SISFILIACION(
   @idSiasis int,
   @Codigo VarChar(2),
   @AfiliacionDisa VarChar(3),
   @AfiliacionTipoFormato VarChar(2),
   @AfiliacionNroFormato VarChar(10),
   @AfiliacionNroIntegrante VarChar(2),
   @DocumentoTipo VarChar(1),
   @CodigoEstablAdscripcion VarChar(10),
   @AfiliacionFecha DateTime,
   @Paterno VarChar(40),
   @Materno VarChar(40),
   @Pnombre VarChar(70),
   @Onombres VarChar(70),
   @Genero VarChar(1),
   @Fnacimiento DateTime,
   @IdDistritoDomicilio VarChar(6),
   @Estado VarChar(1),
   @Fbaja VarChar(10),
   @DocumentoNumero VarChar(10),
   @MotivoBaja VarChar(70),
   @IdUsuarioAuditoria int
) AS BEGIN DECLARE @contador AS int = 0;

SELECT
   @contador = COUNT(*)
FROM
   SIGH_EXTERNA.dbo.SisFiliaciones
WHERE
   idSiasis = @idSiasis;

IF @contador = 0 BEGIN EXEC SIGH_EXTERNA.dbo.SisFiliacionesAgregar @idSiasis,
@Codigo,
@AfiliacionDisa,
@AfiliacionTipoFormato,
@AfiliacionNroFormato,
@AfiliacionNroIntegrante,
@DocumentoTipo,
@CodigoEstablAdscripcion,
@AfiliacionFecha,
@Paterno,
@Materno,
@Pnombre,
@Onombres,
@Genero,
@Fnacimiento,
@IdDistritoDomicilio,
@Estado,
@Fbaja,
@DocumentoNumero,
@MotivoBaja,
@IdUsuarioAuditoria;

END
ELSE BEGIN EXEC SIGH_EXTERNA.dbo.SisFiliacionesModificar @idSiasis,
@Codigo,
@AfiliacionDisa,
@AfiliacionTipoFormato,
@AfiliacionNroFormato,
@AfiliacionNroIntegrante,
@DocumentoTipo,
@CodigoEstablAdscripcion,
@AfiliacionFecha,
@Paterno,
@Materno,
@Pnombre,
@Onombres,
@Genero,
@Fnacimiento,
@IdDistritoDomicilio,
@Estado,
@Fbaja,
@DocumentoNumero,
@MotivoBaja,
@IdUsuarioAuditoria;

END
END


GO
ALTER PROCEDURE [dbo].[HGJ_CREATE_OR_UPDATE_SEGUROSIS]
	(@tipoDocumento int,
	@NroDocumento varchar(15),
	@apePaterno varchar(50),
	@apeMaterno varchar(50),
	@nombres varchar(50),
	@nombres2 varchar(50),
	@fecAfiliacion date,
	@EESS varchar(50),
	@descEESS varchar(50),
	@EESSUbigeo varchar(100),
	@descEESSUbigeo varchar(50),
	@regimen varchar(50),
	@tipoSeguro varchar(50),
	@descTipoSeguro varchar(100),
	@contrato varchar(100),
	@fecCaducidad varchar(50),
	@estado varchar(50),
	@msgConfidencial varchar(200),
	@tabla varchar(50),
	@idNumReg varchar(50),
	@genero varchar(50),
	@fecNacimiento datetime,
	@idUbigeo varchar(10),
	@disa varchar(50),
	@tipoFormato varchar(50),
	@nroContrato varchar(50),
	@correlativo varchar(50),
	@idPlan varchar(50),
	@idGrupoPoblacional varchar(50),
	@idsuario int,
	@estadoDato int)
AS
BEGIN
   DECLARE @contador AS int = 0;
   DECLARE @id AS int;
   DECLARE @fecha AS date = CURRENT_TIMESTAMP;
   SELECT @id = id from sigh.dbo.SeguroSis
   WHERE NroDocumento=@NroDocumento and tipoDocumento=@tipoDocumento;

IF @id IS NULL
    BEGIN EXEC SIGH_PROC.dbo.seguroSis_insertar
	@tipoDocumento,	@NroDocumento, @apePaterno,	@apeMaterno, @nombres, @nombres2,
	@fecAfiliacion,	@EESS, @descEESS, @EESSUbigeo, @descEESSUbigeo,	@regimen,
	@tipoSeguro, @descTipoSeguro, @contrato, @fecCaducidad, @estado, @msgConfidencial ,
	@tabla,	@idNumReg, @genero, @fecNacimiento, @idUbigeo, @disa, @tipoFormato, @nroContrato,
	@correlativo, @idPlan, @idGrupoPoblacional, @idsuario, @estadoDato, @fecha;
	END
ELSE
	BEGIN EXEC SIGH_PROC.dbo.seguroSis_update
	@id, @tipoDocumento,	@NroDocumento, @apePaterno,	@apeMaterno, @nombres, @nombres2,
	@fecAfiliacion,	@EESS, @descEESS, @EESSUbigeo, @descEESSUbigeo,	@regimen,
	@tipoSeguro, @descTipoSeguro, @contrato, @fecCaducidad, @estado, @msgConfidencial ,
	@tabla,	@idNumReg, @genero, @fecNacimiento, @idUbigeo, @disa, @tipoFormato, @nroContrato,
	@correlativo, @idPlan, @idGrupoPoblacional, @idsuario, @estadoDato, @fecha;

	END
EXEC SISJAEN.dbo.HGJ_CREATE_OR_UPDATE_SISFILIACION @idNumReg, @tabla,@disa, @tipoFormato,@nroContrato,
     @correlativo,@tipoDocumento,@EESS, @fecAfiliacion, @apePaterno, @apeMaterno, @nombres, @nombres2,
	 @genero, @fecNacimiento, @idUbigeo, @estado, @fecCaducidad, @NroDocumento, '',@idsuario;
END
