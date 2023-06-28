DECLARE @idSiasis INT,
@IdTipoSeguro VARCHAR(3),
@IdPlan INT;

DECLARE cursorRegistros CURSOR FOR
SELECT idSiasis
FROM SIGH_EXTERNA..SisFiliaciones
WHERE IdTipoSeguro IS NULL;

OPEN cursorRegistros;

FETCH NEXT FROM cursorRegistros INTO @idSiasis;

-- Recorrer los registros del cursor
WHILE @@FETCH_STATUS = 0
BEGIN
    -- Buscar y actualizar el IdTipoSeguro en la tabla seguroSis
    SELECT @IdTipoSeguro = tipoSeguro, @IdPlan = idPlan
    FROM SIGH..seguroSis
    WHERE idNumReg = @idSiasis;

    if @IdTipoSeguro IS NOT NULL
        -- Actualizar el registro en la tabla SisFiliaciones
        UPDATE SIGH_EXTERNA..SisFiliaciones
        SET IdTipoSeguro = @IdTipoSeguro,
			  IdPlan = @IdPlan
        WHERE idSiasis = @idSiasis;

    FETCH NEXT FROM cursorRegistros INTO @idSiasis;
END;

CLOSE cursorRegistros;
DEALLOCATE cursorRegistros;
