
exec SunasaTiposParentescoSeleccionarTodos 
exec SunasaTiposOperacionSeleccionarTodos 
exec SunasaTiposAfiliacionSeleccionarTodos 
exec SunasaTiposRegimenSeleccionarTodos

-- Documento
exec TiposDocIdentidadSeleccionarTodos 

exec PaisesSeleccionarTodos 




-- Tipo Servicio
exec TiposServicioSeleccionarDeEmergencia 
-- Origen
exec TiposOrigenAtencionSeleccionarViasDeConsultoriosEmergencia
-- Gravedad
exec TiposGravedadAtencionSeleccionarTodos 

-- FINANCIAMIENTO
-- Fte.Financiamiento
exec FuentesFinanciamientoSegunFiltro 'UtilizadoEn=2 or UtilizadoEn=3'
-- Tipo Referencia
exec TiposReferenciaSeleccionarTodos 


-- PARA PACIENTES
-- Idioma
exec TiposIdiomasSeleccionarTodos 
-- Sexo
exec TiposSexoSeleccionarTodos 
-- Etnia
exec EtniaHISseleccionarTodos

-- Documento
exec TiposDocIdentidadSeleccionarTodos 

-- Edad Actual
exec TiposEdadSeleccionarTodos 



-- Causa externa de morbilidad
exec EmergenciaCausaExternaMorbilidadSeleccionarTodos

-- Nro Historia
exec TiposNumeracionHistoriaSeleccionarTodos 

-- Procedencia
exec TiposProcedenciaTodos 

-- Gr Instruccion
exec TiposGradoInstruccionTodos 

-- Estado Civil
exec TiposEstadoCivilTodos 

exec TiposDocIdentidadSeleccionarTodosIncSinTipoDoc 

-- Ocupacion
exec TiposOcupacionTodos 

 
-- Idioma
exec TiposIdiomasSeleccionarTodos 


exec TiposFinanciamientoSegunFiltro 'esFuenteFinanciamiento=1'


exec TiposCondicionRecienNacidoSeleccionarTodos 
exec SubclasificacionDiagnosticosSeleccionarDxHospMuerteFetal 

-- Servicio de referencia
exec SuSalud_upsSeleccionarTodos 

-- Provincia
exec ProvinciasSeleccionarPorDepartamento 6

exec SisServiciosSeleccionarPorFiltro ''

exec TiposNumeracionHistoriaSeleccionarDeEmergencia 

exec TipoFormatoSIS 
exec atencionesDatosAdicionalesXfiltro '  left(dbo.AtencionesDatosAdicionales.emergenciaCorrelativo,4)=''2022'' order by dbo.AtencionesDatosAdicionales.emergenciaCorrelativo desc'
----------------------------------------------------------------------------------------------------------------------
-- Buscar diagnostico (default)
exec DiagnosticosFiltrar ' Where  not (descripcionMINSA is null) and  EsActivo = 1  order by  Descripcion,CodigoCIE2004 ',0
-- Buscar diagnostico (por nombre)
exec DiagnosticosFiltrar ' Where  Descripcion like ''%ost%'' and  not (descripcionMINSA is null) and  EsActivo = 1  order by  Descripcion,CodigoCIE2004 ',0
-- Buscar diagnostico (por codigo)
exec DiagnosticosFiltrar ' Where  CodigoCIE2004 like ''M15%'' and  not (descripcionMINSA is null) and  EsActivo = 1  order by  Descripcion,CodigoCIE2004 ',0

----------------------------------------------------------------------------------------------------------------------
-- Dialog: Busqueda de medicos
-- Buscar: default
exec MedicosFiltrar ' order by Empleados.ApellidoPaterno, Empleados.ApellidoMaterno, Empleados.Nombres'
-- Buscar: por codigo
exec MedicosFiltrar ' where  Empleados.CodigoPlanilla = ''44''  order by Empleados.ApellidoPaterno, Empleados.ApellidoMaterno, Empleados.Nombres'
-- Buscar: por nombre (adicional codiog)
exec MedicosFiltrar ' where  Empleados.ApellidoPaterno like ''DIAZ%'' and  Empleados.CodigoPlanilla = ''46582193''  order by Empleados.ApellidoPaterno, Empleados.ApellidoMaterno, Empleados.Nombres'