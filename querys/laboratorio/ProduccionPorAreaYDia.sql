USE [SISJAEN]
GO
/****** Object:  StoredProcedure [dbo].[ProduccionLaboratorioPorIdAreaYFecha]    Script Date: 11/05/2021 04:42:01 p. m. ******/
SET ANSI_NULLS OFF
GO
SET QUOTED_IDENTIFIER OFF
GO
CREATE procedure [dbo].[ProduccionLaboratorioPorIdAreaYFecha]
(@IdArea int ,
@PFecha DATE)
as
select Descripcion, Estado,
DAY(@PFecha) AS Dia,
(select count(e.FechaCreacion) from Examenes e where Descripcion = EP.Descripcion
and CAST(e.FechaCreacion as date) =  @PFecha) as Diario,
(select count(e.FechaCreacion) from Examenes e where Descripcion = EP.Descripcion
and MONTH(CAST(e.FechaCreacion as date)) =  MONTH(@PFecha)) as Mensual
FROM ExamenPlantillas EP
LEFT JOIN plantilla_plantilla PP ON PP.child_id = EP.IdExamenPlantilla
WHERE EP.IdAreaLaboratorio = @IdArea AND PP.child_id IS NULL
