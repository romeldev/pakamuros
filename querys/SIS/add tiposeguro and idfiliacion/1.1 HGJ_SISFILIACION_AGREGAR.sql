CREATE procedure [dbo].[HGJ_SISFILIACION_AGREGAR]
(@idSiasis int,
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
@IdUsuarioAuditoria int,
@IdTipoSeguro VARCHAR(3),
@IdPlan int)
 as
 INSERT INTO
 SIGH_EXTERNA..SisFiliaciones (idSiasis,Codigo,AfiliacionDisa,AfiliacionTipoFormato,AfiliacionNroFormato,AfiliacionNroIntegrante,DocumentoTipo,
 CodigoEstablAdscripcion,AfiliacionFecha,Paterno,Materno,Pnombre,Onombres,Genero,Fnacimiento,IdDistritoDomicilio,Estado,Fbaja,DocumentoNumero,MotivoBaja, IdTipoSeguro, IdPlan)
 values (@idSiasis,@Codigo,@AfiliacionDisa,@AfiliacionTipoFormato,@AfiliacionNroFormato,@AfiliacionNroIntegrante,@DocumentoTipo,@CodigoEstablAdscripcion,
 @AfiliacionFecha,@Paterno,@Materno,@Pnombre,@Onombres,@Genero,@Fnacimiento,@IdDistritoDomicilio,@Estado,@Fbaja,@DocumentoNumero,@MotivoBaja, @IdTipoSeguro, @IdPlan)
--exec AuditoriaAgregar @IdUsuarioAuditoria ,'A',@idSiasis,'SisFiliaciones'
