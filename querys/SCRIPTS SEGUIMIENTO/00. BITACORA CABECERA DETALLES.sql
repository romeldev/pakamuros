CREATE TABLE [HGJ_CABECERA_DETALLES_BITACORA] (
  [id] INT NOT NULL IDENTITY(1,1) PRIMARY KEY,
  [idReceta] varchar(max) NULL,
  [idItem] varchar(max) NULL,
  [IdUsuarioAuditoria] varchar(max) NULL,
  [accion] varchar(max) NULL,
  [FechaHora] datetime DEFAULT getdate() NOT NULL
);

GO

ALTER procedure [dbo].[RecetaDetalleAgregar]
(@idReceta int,
@idItem int,
@CantidadPedida int,
@Precio Money,
@Total Money,
@SaldoEnRegistroReceta int,
@SaldoEnDespachoReceta int,
@CantidadDespachada int,
@idDosisRecetada int,
@idEstadoDetalle int,
@MotivoAnulacionMedico varchar(300),
@observaciones varchar(300),
@IdViaAdministracion int,
@iddiagnostico int,
@IdUsuarioAuditoria int)
 as
INSERT INTO HGJ_CABECERA_DETALLES_BITACORA(idReceta,idItem,IdUsuarioAuditoria,accion)  VALUES (@idReceta, @idItem, @IdUsuarioAuditoria, 'INSERTAR');
insert into RecetaDetalle (
idReceta,idItem,CantidadPedida,Precio,Total,SaldoEnRegistroReceta,SaldoEnDespachoReceta,CantidadDespachada,idDosisRecetada,
idEstadoDetalle,MotivoAnulacionMedico,IdViaAdministracion,observaciones,iddiagnostico
) values (
@idReceta,@idItem,@CantidadPedida,@Precio,@Total,@SaldoEnRegistroReceta,@SaldoEnDespachoReceta,@CantidadDespachada,@idDosisRecetada,
@idEstadoDetalle,@MotivoAnulacionMedico,@IdViaAdministracion,@observaciones,@iddiagnostico
)
exec AuditoriaAgregar @IdUsuarioAuditoria ,'A',@idReceta,'RecetaDetalle';

GO;

ALTER procedure [dbo].[RecetaDetalleModificar]
(@idReceta int,
@idItem int,
@CantidadPedida int,
@Precio Money,
@Total Money,
@SaldoEnRegistroReceta int,
@SaldoEnDespachoReceta int,
@CantidadDespachada int,
@idDosisRecetada int,
@idEstadoDetalle int,
@MotivoAnulacionMedico varchar(300),
@observaciones varchar(300),
@IdViaAdministracion int,
@IdUsuarioAuditoria int,
@WhereIdRecetaItem int,
@iddiagnostico int)
as
INSERT INTO HGJ_CABECERA_DETALLES_BITACORA(idReceta,idItem,IdUsuarioAuditoria,accion)  VALUES (@idReceta, @idItem, @IdUsuarioAuditoria, 'ACTUALIZAR');
if @WhereIdRecetaItem=1
 update RecetaDetalle
 set
 CantidadPedida = @CantidadPedida,
 Precio = @Precio,
 Total = @Total,
 SaldoEnRegistroReceta = @SaldoEnRegistroReceta,
 SaldoEnDespachoReceta = @SaldoEnDespachoReceta,
 CantidadDespachada = @CantidadDespachada,
 idDosisRecetada=@idDosisRecetada,
 idEstadoDetalle=@idEstadoDetalle,
 MotivoAnulacionMedico=@MotivoAnulacionMedico,
 IdViaAdministracion=@IdViaAdministracion,
 observaciones=@observaciones,
 iddiagnostico=@iddiagnostico
 where idReceta = @idReceta and idItem=@idItem
else
 update RecetaDetalle
 set
 CantidadPedida = @CantidadPedida,
 Precio = @Precio,
 Total = @Total,
 SaldoEnRegistroReceta = @SaldoEnRegistroReceta,
 SaldoEnDespachoReceta = @SaldoEnDespachoReceta,
 CantidadDespachada = @CantidadDespachada,
 idDosisRecetada=@idDosisRecetada,
 idEstadoDetalle=@idEstadoDetalle,
 MotivoAnulacionMedico=@MotivoAnulacionMedico,
 IdViaAdministracion=@IdViaAdministracion,
 observaciones=@observaciones ,
 iddiagnostico=@iddiagnostico
 where idReceta = @idReceta
exec AuditoriaAgregar @IdUsuarioAuditoria ,'M',@idReceta,'RecetaDetalle'
