CREATE PROCEDURE HGJ_HOMOLOGAR_ID_CUENTA_ATENCION
AS
BEGIN
    SET NOCOUNT ON;

    DECLARE @currentValue INT;
    SELECT @currentValue = IDENT_CURRENT('FacturacionCuentasAtencion');
    DBCC CHECKIDENT('Atenciones', RESEED, @currentValue);

    SET NOCOUNT OFF;
END
