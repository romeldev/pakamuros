exec FarmAlmacenFiltrar 'idTipoLocales<>''X'' and idEstado=1'
go
exec sp_reset_connection
go
exec FactPuntosCargaSeleccionarPorFiltro 'TipoPunto=''I'''
go
exec FactPuntosCargaSeleccionarPorFiltro 'TipoPunto=''L'''
go
exec sp_reset_connection
go
exec TiposFinanciamientoSegunFiltro 'esOficina=1'
go
exec DevuelveEspecialidadesDelHospitalfiltro '(1)'
go
exec sp_reset_connection
go
exec DevuelveEspecialidadesDelHospitalfiltro '(3)'
go
exec DevuelveEspecialidadesDelHospitalfiltro '(4)'
go
exec DevuelveEspecialidadesDelHospitalfiltro '(2)'
go
exec AreaTramitaSegurosDevuelveTodosSegunFiltro ''
go


-- 1. Almacen o Farmacia
exec FarmAlmacenFiltrar 'idTipoLocales<>''X'' and idEstado=1'

-- 2. Imagenologia
exec FactPuntosCargaSeleccionarPorFiltro 'TipoPunto=''I'''

-- 3. Laboratorio
exec FactPuntosCargaSeleccionarPorFiltro 'TipoPunto=''L'''

-- 4. Seguros
exec TiposFinanciamientoSegunFiltro 'esOficina=1'

-- 5. Especialidades de CE
exec DevuelveEspecialidadesDelHospitalfiltro '(1)'

-- 6. Especialidades de Hospitalizacion
exec DevuelveEspecialidadesDelHospitalfiltro '(3)'

-- 7. Especialidades de Emergencia - Observacion
exec DevuelveEspecialidadesDelHospitalfiltro '(4)'

-- 8. Especialidades de Emergencia - Consultorios
exec DevuelveEspecialidadesDelHospitalfiltro '(2)'

-- 9. Area Tramita seguros
exec AreaTramitaSegurosDevuelveTodosSegunFiltro ''
