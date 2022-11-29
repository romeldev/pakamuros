<?php

abstract class sghOpciones
{
	const sghAgregar = 1;
	const sghModificar = 2;
	const sghConsultar = 3;
	const sghEliminar = 4;
	const sghBuscar = 6;
	const sghImprimir = 7;
}

abstract class sghTipoNumeracionDeNroHistoria
{
	const sghHistoriaDefinitivaAutomatica = 1;
	const sghHistoriaDefinitivaManual = 2;
	const sghHistoriaDefinitivaReciclada = 3;
	const sghHistoriaTemporalCOnsultaExterna = 4;
	const sghHistoriaTemporalEmergencia = 5;
	const sghHistoriaTemporalAlojamiento = 6;
	const sghHistoriaTemporalServiciosIntermedios = 7;
	const sghSinHistoria = 9;
}

abstract class sghEmergenciaConsultorios
{
	const sghConsultaExterna = 1;
	const sghEmergenciaConsultorios = 2;
	const sghHospitalizacion = 3;
	const sghEmergenciaObservacion = 4;
}

abstract class sghBotonDetallePresionado
{
	const sghAceptar = 10;
	const sghCancelar = 20;
}

abstract class sghTipoFiltroPacientes
{
	const sghFiltrarTodos = 10;
	const sghFiltrarConHistoriasTemporales = 20;
	const sghFiltrarConHistoriasDefinitivas = 30;
}

abstract class sghTipoFiltroAdmision
{
	const sghFiltrarConsultaExterna = 10;
	const sghFiltrarHospitalizacion = 20;
	const sghFiltrarConsultorioEmergencia = 30;
	const sghFiltrarObservacionEmergencia = 40;
	const sghFiltrarEmergencia = 50;
}

abstract class sghEtapaPrestamoHistoriaClinica
{
	const sghSolicitud = 1;
	const sghEnvio = 2;
	const sghDevolucion = 3;
}

abstract class sghTipoBusquedaPrestamoHistoria
{
	const sghTodasHistorias = 1;
	const sghHistoriaSolicitadas = 2;
	const sghHistoriaEnPrestamo = 3;
	const sghHistoriaDevueltas = 4;
}

abstract class sghTipoVistaFormAtenciones
{
	const sghVistaAdmision = 1;
	const sghVistaAtencion = 2;
}

abstract class sghTiposDiagnostico
{
	const sghAtencionConsultaExterna = 1;
	const sghHospitalizacionIngreso = 2;
	const sghHospitalizacionEgreso = 3;
	const sghHospitalizacionMortalidad = 4;
	const sghHospitalizacionNacimiento = 5;
	const sghHospitalizacionComplicaciones = 6;
	const sghInterconsultas = 7;
}

abstract class sghTipoAccionEmergenciaYHospitalizacion
{
	const sghAdmisionNormal = 1;
	const sghEnviarAObservacion = 2;
	const sghTrasladarAHospitalizacion = 3;
	const sghDarDeAlta = 4;
	const sghIngresarUnAlojamientoConjunto = 5;
	const sghTransferencias = 6;
}

abstract class sghTiposReporteHospitalizacion
{
	const sghReporteEgresosHospitalario = 1;
	const sghReporteIngresosHospitalario = 2;
}

abstract class sghTipoDetalleComprobante
{
	const sghDetalleComprobanteServicios = 1;
	const sghDetalleComprobanteInsumos = 2;
}

abstract class sghEstadoFacturacion
{
	const sghAtendido = 1;
	const sghPendientePago = 3;
	const sghPagadoYatendido = 4;
	const sghDevolver = 5;
	const sghDevuelto = 6;
	const sghAnulado = 9;
	const sghAutorizAutom�tica = 10;
	const sghDespachado = 11;
	const sghRegistrado = 12;
	const sghReembolsoParcial = 15;
	const sghConPreVenta = 16;
}

abstract class sghTipoEstadoAtencion
{
	const sghEstadoAtencionSolicitado = 1;
	const sghEstadoAtencionAtendido = 2;
}

abstract class sghEstadoCuenta
{
	const sghAbierto = 1;
	const sghPagado = 4;
	const sghCerrado = 5;
	const sghAnulado = 9;
	const sghConAltaMedica = 10;
	const sghPendientePagoSeguros = 11;
	const sghNoLlegaAlServicioHospitalizado = 12;
}

abstract class sghTipoFacturacionServicio
{
	const sghFacturacionServicioPorEstancia = 1;
	const sghFacturacionServicioPorProcedimiento = 2;
	const sghFacturacionServicioTotal = 3;
}

abstract class sghTipoFinanciamiento
{
	const sghBase = 0;
	const sghPacienteNormal = 1;
	const sghSis = 2;
	const sghSOAT = 3;
	const sghConvenios = 4;
	const sghCreditoHospitalario = 5;
	const sghDefensaNacional = 6;
	const sghServicioSocial = 9;
	const sghCreditoPersonal = 10;
}

abstract class sghFuenteFinanciamiento
{
	const sghFFPaciente = 1;
	const sghFFSIS = 3;
	const sghFFSoat = 2;
	const sghFFParticularHospitalizado = 5;
	const sghFFFospoli = 6;
}

abstract class sghTipoEmpleado
{
	const sghCajero = 1;
	const sghCuentaCorriente = 2;
	const sghSis = 3;
	const sghConvenio = 4;
	const sghAsistenta = 5;
	const sghSOAT = 6;
	const sghOtros = 7;
}

abstract class sghTipoProducto
{
	const sghbien = 1;
	const sghServicio = 2;
	const sghAmbos = 3;
}

abstract class sghOpcionesPago
{
	const sghNuevoPagoConHistoria = 1;
	const sghNuevoPagoSinHistoria = 2;
	const sghPagarOrdenExistente = 3;
	const sghPagarCuentaExistente = 4;
	const sghDevolucion = 5;
	const sghAnulacion = 6;
	const sghReimprimirComprobante = 7;
	const sghPagarOrdenExistenteF = 8;
	const sghPagarOrdenExistenteFS = 9;
	const sghPagarCuentaTotalFS = 10;
	const sghDevolucionINO = 11;
	const sghAnularDevolucionINO = 12;
}

abstract class sghAreasLaboraEmpleado
{
	const sghAlmacenFarmacia = 1;
	const sghImageneolog�a = 2;
	const sghLaboratorio = 3;
	const sghSeguros = 4;
	const sghEspecialidadesCE = 5;
	const sghEspecialidadesHosp = 6;
	const sghEspecialidadesEmergObs = 7;
	const sghEspecialidadesEmergCons = 8;
	const sghAreaTramitaSeguros = 9;
}

abstract class sghTipoOrden
{
	const sghPorCodigo = 1;
	const sghPorDescripcion = 2;
	const sghPorIdProductoMasFecha = 3;
	const sghPorFechaYhora = 4;
	const sghPorIdProductoMasIdServiciopaciente = 5;
	const sghPorIdFuenteFinanciamientoIdTipoServicio = 6;
	const sghPorServicioNombre = 7;
	const sghPorDepartamentoEspecialidadServicioNombre = 8;
}

abstract class sghEstadoTabla
{
	const sghAnulado = 0;
	const sghRegistrado = 1;
	const sghCerrado = 2;
}

abstract class sghTipoServicioOfrecidos
{
	const sghSoloInsumos = 0;
	const sghSoloCPT = 1;
	const sghInsumosYcpt = 2;
}

abstract class sghImpresion
{
	const sghPantalla = 0;
	const sghImpresoraBoletaContinua = 1;
	const sghImpresoraBoletaPorBoleta = 2;
	const sghImpresora = 3;
	const sghExcel = 4;
	const sghImpresionFactura = 5;
}

abstract class sghDatoDelEmpleado
{
	const sghIniciales = 0;
	const sghUsuario = 1;
	const sghApellidosYnombres = 2;
}

abstract class sghTipoServicioHospitalizacion
{
	const sghSoloPacHospitalizados = 1;
	const sghSoloPacAlojados = 2;
	const sghTodos = 3;
}

abstract class sghTipoEdades
{
	const sghAno = 1;
	const sghMeses = 2;
	const sghDias = 3;
	const sghHoras = 4;
}

abstract class sghTipoEstados
{
	const sghFiltraSoloAnulados = 0;
	const sghFiltraSoloActivos = 1;
	const sghFiltraAnuladosYactivos = 2;
}

abstract class sghOrdenDeServiciosHospital
{
	const sghPorDescTipoServicio = 1;
	const sghPorDescServicio = 2;
}

abstract class sghTipoFinanciamientoGeneraPago
{
	const sghTodosLosQuePaganEnCaja = 1;
	const sghTodosLosQueTienenAlgunSeguro = 5;
	const sghSoloSeguroSIS = 2;
	const sghSoloSeguroSOAT = 3;
	const sghSoloSeguroConvenios = 4;
}

abstract class sghComoSeTrabajaEnEstadoCuentaLosSeguros
{
	const sghTrabajaNinguno = 0;
	const sghTrabajaParticular = 1;
	const sghTrabajaSeguroSIS = 2;
	const sghTrabajaSeguroSOAT = 3;
	const sghTrabajaSeguroConvenios = 4;
	const sghTrabajaServicioSocial = 9;
}

abstract class sghPuntosCargaBasicos
{
	const sghPtoCargaAdmisionEmergencia = 10;
	const sghPtoCargaAdmisionHospitalizacion = 9;
	const sghPtoCargaAdmisionCE = 6;
	const sghPtoCargaServicioHospitalizacion = 1;
	const sghPtoCargaCaja = 99;
	const sghPtoCargaRayosX = 21;
	const sghPtoCargaTomografia = 22;
	const sghPtoCargaEcogObstetrica = 23;
	const sghPtoCargaEcogGeneral = 20;
	const sghPtoCargaPatologiaClinica = 2;
	const sghPtoCargaAnatomiaPatologica1 = 3;
	const sghPtoCargaAnatomiaPatologica2 = 32;
	const sghPtoCargaBancoSangre1 = 11;
	const sghPtoCargaBancoSangre2 = 38;
	const sghPtoCargaFarmacia = 5;
	const sghPtoCargaCentroQx = 622;
	const sghPtoCargaCtp = 2500;
}

abstract class sghTipoPaquetes
{
	const sghTipoPaqueteSoloServicio = 1;
	const sghTipoPaqueteSoloFarmacia = 2;
	const sghTipoPaqueteServicioYfarmacia = 3;
}

abstract class sghTipoPrecioFarmacia
{
	const sghPrecioCompra = 1;
	const sghPrecioDistribucion = 2;
	const sghPrecioVentaContado = 3;
	const sghPrecioDonacion = 4;
}

abstract class sghTipoConceptoImagen
{
	const sghImgTCingreso = 1;
	const sghImgTCsalidaDeterioro = 2;
	const sghImgTCsalida = 3;
}

abstract class sghTipoDx
{
	const sghTipoDxNINGUNO = 0;
	const sghTipoDxDefinitivo = 1;
	const sghTipoDxPresuntivo = 2;
}

abstract class sghTipoSalidaItemFarmacia
{
	const sghSoloVenta = 1;
	const sghSoloEstrategico = 2;
	const sghVentaEstrategico = 3;
	const sghDonaciones = 4;
}

abstract class sghBaseDatosExterna
{
	const sghJamo = 273;
	const sghSis = 325;
	const visitasH = 372; //JR
}

abstract class sghFiltraCpt
{
	const sghMuestraTodosCpt = 0;
	const sghCptSoloLaboratorio = 1;
	const sghCptSoloRayosX = 2;
	const sghCptSoloTomografia = 3;
	const sghCptSoloEcografiaObstetrica = 4;
	const sghCptSoloEcografiaGeneral = 5;
}

abstract class sghPerinatalModulos
{
	const sighHasta28Dias = 1;
	const sighDesde29diasHasta1anio = 2;
	const sighDesde1Hasta4anios = 3;
	const sighDesde5Hasta9anios = 4;
	const sighDesde10Hasta11anios = 5;
	const sighDesde12Hasta17anios = 6;
	const sighDesde18anios = 7;
}

abstract class sghPerinatalListas
{
	const sighInmunizaciones = 1;
	const sighCptFrecuentes = 2;
	const sighMorbilidadDesarrollo = 3;
	const sighMorbilidadFrecuente = 4;
}

abstract class sghDxDefinitivos
{
	const sighDxCeDefinitivo = 102;
	const sighDxHospEmergPrincipal = 301;
	const sighDxHospEmergCausaFinal = 303;
	const sighDxHospEmergDefinitivo = 402;
}

abstract class sghRecetaEstados
{
	const sighRecetaAnulada = 0;
	const sighRecetaRegistrada = 1;
	const sighRecetaDespachada = 2;
	const sighRecetaConBoleta = 3;
}

abstract class sghEstadosComprobante
{
	const sighEstadosComprobantePagado = 4;
	const sighEstadosComprobanteDevuelto = 6;
	const sighEstadosComprobanteAnulado = 9;
}

abstract class sghTipoConceptoFarmacia
{
	const sghTipoConceptoSIS = 13;
	const sghTipoConceptoSOAT = 14;
	const sghTipoConceptoConvenios = 23;
}

abstract class sghOpcionGalenHos
{
	const sghRegistroCitaCE = 102;
	const sghRegistroAtencionCE = 103;
	const sghEstadoDeCuenta = 613;
	const sghFormatoFUA = 1345;
	const sghAdmisionEmergencia = 202;
	const sghAdmisionHospitalizacion = 302;
	const sghVentasFarmacia = 1307;
	const sghConsumoEnServicio = 601;
	const sghLaboratorioAP = 1321;
	const sghLaboratorioPC = 1312;
	const sghLaboratorioBS = 1322;
	const sghImagenEcogO = 1320;
	const sghImagenEcogG = 1317;
	const sghImagenRayosX = 1318;
	const sghImagenTomografia = 1319;
	const sghPacienteExternoConSeguro = 1339;
	const sghGestionGaja = 702; //'mgaray201504
}

abstract class sghTipoCondicion
{
	const sghTipoCondicionNuevo = 1;
	const sghTipoCondicionReingresante = 2;
	const sghTipoCondicionContinuador = 3;
}

abstract class sghUltimaBusqueda
{
	const sghEnBoleta = 1;
	const sghEnNroCuenta = 2;
}

abstract class sghHISTipoActividad
{
	const Atencion = 1;
	const ActividadPreventivaPromocional = 2;
	const ActividadMasiva = 3;
	const ActividadConAnimales = 4;
}

abstract class sghHISTipoEdades
{
	const dias = 1;
	const meses = 2;
	const A�os = 3;
}

abstract class sghHISEstados
{
	const Nuevo = 1;
	const Reingreso = 2;
	const Continuador = 3;
}

abstract class sghCitaWebEstados
{
	const CupoANULADO = 0;
	const CupoLlenadoEnCitaGalenHos = 1;
	const CupoDisponibleEnCitaWeb = 2;
	const CupoConfirmadoEnCitaWeb = 3;
	const CupoConfirmadoYconCitaEnGalenhos = 4;
	const CupoDisponibleEnRefCon = 5;
	const CupoConfirmadoEnRefCon = 6;
}

abstract class sghSIScodigo
{
	const sghAfiliacionLPISpago = 1;
	const sghInscripcionLPIS = 2;
	const sghAfiliacionLPISgratis = 3;
	const sghAfiliacionLPISgratisAntiguo = 4;
	const sghAfiliacionAUXgratis = 7;
	const sghInscripcionAUX = 8;
}

abstract class sghColores
{
	const sghRojo = 1;
	const sghAzul = 2;
	const sghNegro = 3;
	const sghVerde = 4;
	const sghBlanco = 5;
}

abstract class sghRecetasEstadosDetalle
{
	const sghAnuladoPorMedico = 0;
	const sghRecetado = 1;
	const sghDespachado = 2;
	const sghEnDosisAlPaciente = 3;
	const sghConcluido = 4;
}

abstract class sghVersionBD
{
	const sighSql2000 = 0;
	const sighSql2008 = 1;
	const sighPosgreSql = 2;
}

abstract class sghDefaultVentana
{
	const sighApellidoPaterno = 0;
	const sighDNI = 1;
	const sighHistoria = 2;
}

abstract class sghFuaTipo
{
	const sghFuaTipoManual = 1;
	const sghFuaTipoAutomatico = 2;
}

abstract class sghTipoProceso
{
	const sghProcesaYgraba = 1;
	const sghSoloParaReporte = 2;
}

abstract class sghCategoriaEstablecimiento
{
	const sghOtros = 0;
	const sghHospital = 1;
	const sghCS = 2;
	const sghPS = 3;
}

abstract class sighTriajeOrigen
{
	const Triaje = 1;
	const ConsultaExterna = 2;
	const Emergencia = 3;
	const Hospitalizacion = 4;
}

abstract class sighTriajeVariable
{
	const Peso = 1;
	const Talla = 2;
	const PerimCefalico = 3;
	const PresArtSistolica = 4;
	const PresArtDiastolica = 5;
	const Temperatura = 6;
	const FrecCardiaca = 7;
	const FrecRespiratoria = 8;
	const Pulso = 9;
	const Saturacion = 10;
}

abstract class sighTriajeEstadoPaciente
{
	const NoRequerido = 0;
	const Despierto = 1;
	const Dormido = 2;
}

abstract class sighGrupoEdad
{
	const Nino = 1;
	const Adolescente = 2;
	const Joven = 3;
	const Adulto = 4;
	const AdultoMayor = 5;
}

abstract class sighTipoDatoRespuesta
{
	const Texto = 1;
	const Numerico = 2;
	const fecha = 3;
}

abstract class sighItemPlanIntegral
{
	const Inmunizacion = 1;
	const Crecimiento = 2;
	const Desarrollo = 3;
	const SuplementoNutricional = 4;
	const Tamizaje = 5;
}

abstract class sghOrdenServicio
{
	const sghPorEspecialidad = 0;
	const sghPorNombreServicio = 1;
}

abstract class sghCitasWebEstados
{
	const sghCWebAnulado = 0;
	const sghCWebCitaEnGalenhos = 1;
	const sghCWebCupoPCitaWeb = 2;
	const sghCWebCitaWebConfirmado = 3;
	const sghCWebCitaWebConfirmadoYcitado = 4;
}

abstract class sghCitaDesde
{
	const sghReprogramarFecha = 1;
	const sghReprogramarMedico = 2;
	const sghMantenimientoCita = 3;
}

abstract class sghIntegracionTipoSistema
{
	const sghRisPacs = 1;
}

abstract class sghIntegracionProveedorSistema
{
	const sghCarestream = 1;
}

abstract class sghSexo
{
	const Masculino = 1;
	const Femenino = 2;
}

abstract class sghInventarioTipo
{
	const sghManual = 1;
	const sghAutomatico = 2;
}

abstract class sghDesviacion
{
	const sghDesviacionMenos2 = -2;
	const sghDesviacionMenos1 = -1;
	const sghNormal = 0;
	const sghDesviacion1 = 1;
	const sghDesviacion2 = 2;
}

abstract class sghDesviacionColor
{
	const sghDesviacionMenos3 = '&H0&';
	const sghDesviacionMenos2 = '&HFF&';
	const sghDesviacionMenos1 = '&H80FF&';
	const sghNormal = '&H8000&';
	const sghDesviacion1 = '&H80FF&';
	const sghDesviacion2 = '&HFF&';
	const sghDesviacion3 = '&H0&';
	const sghValorTriaje = '&H400000';
}

abstract class sghIdesTipoFinanciador
{
	const PersonaNatural = 1;
	const PersonaJuridica = 2;
	const Extranjero = 3;
}

abstract class sghRENAESFuente
{
	const SIS = 1;
	const SUNASA = 2;
	const GALENHOS = 3;
	const RENAESNORMA = 4;
}

abstract class sghTipoEstablecimiento
{
	const Hospital = 1;
	const CentroSalud = 2;
	const PuestoSalud = 3;
}

abstract class sghEstadoPeticionHttp
{
	const RespuestaOk = 200;
	const PagNoEncontrada = 404;
	const ErrorInternoServidor = 500;
	const ServidorNoEncontrado = 502;
	const TiempoEsperaAgotado = 504;
	const SinConexion = 12029;
}

abstract class sghEstadoNotaCredito
{
	const PorAprobar = 0;
	const Aprobado = 1;
	const anulado = 2;
	const Canjeado = 3;
}

abstract class sghTipoFiltroProcedimientosMQ
{
	const sghFiltrarTodosMQ = 10;
}

abstract class sghTipoFiltroMotivoAtencionEmergencia
{
	const sghFiltrarTodosAtencionEmergencia = 10;
}

abstract class sghCodigoRenaesHospitales
{
	const sghHospitalLoayza = 10;
}

