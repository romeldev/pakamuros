ALTER PROCEDURE HGJ_HOMOLOGAR_ID_CUENTA_ATENCION
AS
BEGIN
    BEGIN TRANSACTION;
    SET TRANSACTION ISOLATION LEVEL SERIALIZABLE;

	SET LOCK_TIMEOUT 3000;
    DECLARE @IdCuentaAtencion INT;
    DECLARE @IdAtencion INT;
    SELECT @IdCuentaAtencion = IDENT_CURRENT('FacturacionCuentasAtencion');
    SELECT @IdAtencion = IDENT_CURRENT('Atenciones');

		IF @IdCuentaAtencion != @IdAtencion	BEGIN
        DBCC CHECKIDENT('Atenciones', RESEED, @IdCuentaAtencion);
				/*INSERT IN AUDIT*/
				INSERT INTO SISJAEN.dbo.Auditorias (IdEmpleado, Tabla, Accion, IdReferencial, Detalle)
				VALUES ( 738, 'Atenciones', 'Homologar', @IdAtencion, CONCAT('IdCuentaAtencion:', CAST(@IdCuentaAtencion AS VARCHAR)));
		END

    COMMIT;
END
