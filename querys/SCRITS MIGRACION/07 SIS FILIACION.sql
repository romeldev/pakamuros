CREATE PROCEDURE [dbo].[HGJ_CREATE_OR_UPDATE_SEGUROSIS]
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
END