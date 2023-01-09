ALTER PROCEDURE [dbo].[sisFuaAtencionUltimoCorrelativo]
AS
DECLARE @FUADISA INTEGER, @FUALOTE INTEGER;
SELECT TOP 1 @FUADISA = fuadisa,@FUALOTE = FuaLote  FROM SisFua;
SELECT  TOP 1 fuanumero FROM sisFuaAtencion WHERE FuaDisa = @FUADISA and FuaLote=@FUALOTE ORDER BY fuanumero DESC;