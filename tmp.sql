ALTER PROCEDURE [dbo].[TriajeValorNormalesSegunParamtros] @EdadInicialEnDia int,
@SexoPaciente int,
@FechaVigencia datetime,
@EstadoPaciente int AS DECLARE @EdadDias300Anios int;

-- 109500 edad equivalente a 300 aÃ±os
SET
    @EdadDias300Anios = 300 * 365;

SELECT
    IdTriajeValorNormal,
    EdadInicialEnDia,
    EdadFinalEnDia,
    ValorNormalMinimo,
    ValorNormalMaximo,
    ValorCoherenteMinimo,
    ValorCoherenteMaximo,
    IdTriajeVariable,
    EstadoPaciente,
    SexoPaciente,
    FechaVigencia
FROM
    dbo.TriajeValorNormal AS TVN
WHERE
    ( @EdadInicialEnDia >= EdadInicialEnDia AND @EdadInicialEnDia <= ISNULL(EdadFinalEnDia, @EdadDias300Anios) )
    AND ( SexoPaciente = @SexoPaciente OR SexoPaciente = 0 )
    AND ( EstadoPaciente = @EstadoPaciente OR @EstadoPaciente = 0 );