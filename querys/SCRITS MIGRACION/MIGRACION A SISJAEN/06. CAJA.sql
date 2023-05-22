--fix fact_doc_id
DECLARE @RUC VARCHAR(11)
DECLARE @fact_doc_id INT

DECLARE cursor_name CURSOR FOR
SELECT RUC, fact_doc_id
FROM CajaComprobantesPago
WHERE fact_doc_id IS NULL

OPEN cursor_name

FETCH NEXT FROM cursor_name INTO @RUC, @fact_doc_id

WHILE @@FETCH_STATUS = 0
BEGIN
    IF LEN(@RUC) = 8
        SET @fact_doc_id = 1
    ELSE IF LEN(@RUC) = 11
        SET @fact_doc_id = 6
    ELSE
        SET @fact_doc_id = 0

    UPDATE CajaComprobantesPago
    SET fact_doc_id = @fact_doc_id
    WHERE CURRENT OF cursor_name

    FETCH NEXT FROM cursor_name INTO @RUC, @fact_doc_id
END

CLOSE cursor_name
DEALLOCATE cursor_name
