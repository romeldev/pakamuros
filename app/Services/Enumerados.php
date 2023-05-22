<?php
// namespace App\Services;

// class Enumerados {

	const sghOpciones_sghAgregar = 1;
	const sghOpciones_sghModificar = 2;
	const sghOpciones_sghConsultar = 3;
	const sghOpciones_sghEliminar = 4;
	const sghOpciones_sghBuscar = 6;
	const sghOpciones_sghImprimir = 7;

	const sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaAutomatica = 1;
	const sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaManual = 2;
	const sghTipoNumeracionDeNroHistoria_sghHistoriaDefinitivaReciclada = 3;
	const sghTipoNumeracionDeNroHistoria_sghHistoriaTemporalCOnsultaExterna = 4;
	const sghTipoNumeracionDeNroHistoria_sghHistoriaTemporalEmergencia = 5;
	const sghTipoNumeracionDeNroHistoria_sghHistoriaTemporalAlojamiento = 6;
	const sghTipoNumeracionDeNroHistoria_sghHistoriaTemporalServiciosIntermedios = 7;
	const sghTipoNumeracionDeNroHistoria_sghSinHistoria = 9;

	const sghTipoServicio_sghConsultaExterna = 1;
	const sghTipoServicio_sghEmergenciaConsultorios = 2;
	const sghTipoServicio_sghHospitalizacion = 3;
	const sghTipoServicio_sghEmergenciaObservacion = 4;

	const sghBotonDetallePresionado_sghAceptar = 10;
	const sghBotonDetallePresionado_sghCancelar = 20;

	const sghTipoFiltroPacientes_sghFiltrarTodos = 10;
	const sghTipoFiltroPacientes_sghFiltrarConHistoriasTemporales = 20;
	const sghTipoFiltroPacientes_sghFiltrarConHistoriasDefinitivas = 30;

	const sghTipoFiltroAdmision_sghFiltrarConsultaExterna = 10;
	const sghTipoFiltroAdmision_sghFiltrarHospitalizacion = 20;
	const sghTipoFiltroAdmision_sghFiltrarConsultorioEmergencia = 30;
	const sghTipoFiltroAdmision_sghFiltrarObservacionEmergencia = 40;
	const sghTipoFiltroAdmision_sghFiltrarEmergencia = 50;

	const sghEtapaPrestamoHistoriaClinica_sghSolicitud = 1;
	const sghEtapaPrestamoHistoriaClinica_sghEnvio = 2;
	const sghEtapaPrestamoHistoriaClinica_sghDevolucion = 3;

	const sghTipoBusquedaPrestamoHistoria_sghTodasHistorias = 1;
	const sghTipoBusquedaPrestamoHistoria_sghHistoriaSolicitadas = 2;
	const sghTipoBusquedaPrestamoHistoria_sghHistoriaEnPrestamo = 3;
	const sghTipoBusquedaPrestamoHistoria_sghHistoriaDevueltas = 4;

	const sghTipoVistaFormAtenciones_sghVistaAdmision = 1;
	const sghTipoVistaFormAtenciones_sghVistaAtencion = 2;

	const sghTiposDiagnostico_sghAtencionConsultaExterna = 1;
	const sghTiposDiagnostico_sghHospitalizacionIngreso = 2;
	const sghTiposDiagnostico_sghHospitalizacionEgreso = 3;
	const sghTiposDiagnostico_sghHospitalizacionMortalidad = 4;
	const sghTiposDiagnostico_sghHospitalizacionNacimiento = 5;
	const sghTiposDiagnostico_sghHospitalizacionComplicaciones = 6;
	const sghTiposDiagnostico_sghInterconsultas = 7;

	const sghTipoAccionEmergenciaYHospitalizacion_sghAdmisionNormal = 1;
	const sghTipoAccionEmergenciaYHospitalizacion_sghEnviarAObservacion = 2;
	const sghTipoAccionEmergenciaYHospitalizacion_sghTrasladarAHospitalizacion = 3;
	const sghTipoAccionEmergenciaYHospitalizacion_sghDarDeAlta = 4;
	const sghTipoAccionEmergenciaYHospitalizacion_sghIngresarUnAlojamientoConjunto = 5;
	const sghTipoAccionEmergenciaYHospitalizacion_sghTransferencias = 6;

	const sghTiposReporteHospitalizacion_sghReporteEgresosHospitalario = 1;
	const sghTiposReporteHospitalizacion_sghReporteIngresosHospitalario = 2;

	const sghTipoDetalleComprobante_sghDetalleComprobanteServicios = 1;
	const sghTipoDetalleComprobante_sghDetalleComprobanteInsumos = 2;

	const sghEstadoFacturacion_sghAtendido = 1;
	const sghEstadoFacturacion_sghPendientePago = 3;
	const sghEstadoFacturacion_sghPagadoYatendido = 4;
	const sghEstadoFacturacion_sghDevolver = 5;
	const sghEstadoFacturacion_sghDevuelto = 6;
	const sghEstadoFacturacion_sghAnulado = 9;
	const sghEstadoFacturacion_sghAutorizAutom�tica = 10;
	const sghEstadoFacturacion_sghDespachado = 11;
	const sghEstadoFacturacion_sghRegistrado = 12;
	const sghEstadoFacturacion_sghReembolsoParcial = 15;
	const sghEstadoFacturacion_sghConPreVenta = 16;

	const sghTipoEstadoAtencion_sghEstadoAtencionSolicitado = 1;
	const sghTipoEstadoAtencion_sghEstadoAtencionAtendido = 2;

	const sghEstadoCuenta_sghAbierto = 1;
	const sghEstadoCuenta_sghPagado = 4;
	const sghEstadoCuenta_sghCerrado = 5;
	const sghEstadoCuenta_sghAnulado = 9;
	const sghEstadoCuenta_sghConAltaMedica = 10;
	const sghEstadoCuenta_sghPendientePagoSeguros = 11;
	const sghEstadoCuenta_sghNoLlegaAlServicioHospitalizado = 12;

	const sghTipoFacturacionServicio_sghFacturacionServicioPorEstancia = 1;
	const sghTipoFacturacionServicio_sghFacturacionServicioPorProcedimiento = 2;
	const sghTipoFacturacionServicio_sghFacturacionServicioTotal = 3;

	const sghTipoFinanciamiento_sghBase = 0;
	const sghTipoFinanciamiento_sghPacienteNormal = 1;
	const sghTipoFinanciamiento_sghSis = 2;
	const sghTipoFinanciamiento_sghSOAT = 3;
	const sghTipoFinanciamiento_sghConvenios = 4;
	const sghTipoFinanciamiento_sghCreditoHospitalario = 5;
	const sghTipoFinanciamiento_sghDefensaNacional = 6;
	const sghTipoFinanciamiento_sghServicioSocial = 9;
	const sghTipoFinanciamiento_sghCreditoPersonal = 10;

	const sghFuenteFinanciamiento_sghFFPaciente = 1;
	const sghFuenteFinanciamiento_sghFFSIS = 3;
	const sghFuenteFinanciamiento_sghFFSoat = 2;
	const sghFuenteFinanciamiento_sghFFParticularHospitalizado = 5;
	const sghFuenteFinanciamiento_sghFFFospoli = 6;

	const sghTipoEmpleado_sghCajero = 1;
	const sghTipoEmpleado_sghCuentaCorriente = 2;
	const sghTipoEmpleado_sghSis = 3;
	const sghTipoEmpleado_sghConvenio = 4;
	const sghTipoEmpleado_sghAsistenta = 5;
	const sghTipoEmpleado_sghSOAT = 6;
	const sghTipoEmpleado_sghOtros = 7;

	const sghTipoProducto_sghbien = 1;
	const sghTipoProducto_sghServicio = 2;
	const sghTipoProducto_sghAmbos = 3;

	const sghOpcionesPago_sghNuevoPagoConHistoria = 1;
	const sghOpcionesPago_sghNuevoPagoSinHistoria = 2;
	const sghOpcionesPago_sghPagarOrdenExistente = 3;
	const sghOpcionesPago_sghPagarCuentaExistente = 4;
	const sghOpcionesPago_sghDevolucion = 5;
	const sghOpcionesPago_sghAnulacion = 6;
	const sghOpcionesPago_sghReimprimirComprobante = 7;
	const sghOpcionesPago_sghPagarOrdenExistenteF = 8;
	const sghOpcionesPago_sghPagarOrdenExistenteFS = 9;
	const sghOpcionesPago_sghPagarCuentaTotalFS = 10;
	const sghOpcionesPago_sghDevolucionINO = 11;
	const sghOpcionesPago_sghAnularDevolucionINO = 12;

	const sghAreasLaboraEmpleado_sghAlmacenFarmacia = 1;
	const sghAreasLaboraEmpleado_sghImageneolog�a = 2;
	const sghAreasLaboraEmpleado_sghLaboratorio = 3;
	const sghAreasLaboraEmpleado_sghSeguros = 4;
	const sghAreasLaboraEmpleado_sghEspecialidadesCE = 5;
	const sghAreasLaboraEmpleado_sghEspecialidadesHosp = 6;
	const sghAreasLaboraEmpleado_sghEspecialidadesEmergObs = 7;
	const sghAreasLaboraEmpleado_sghEspecialidadesEmergCons = 8;
	const sghAreasLaboraEmpleado_sghAreaTramitaSeguros = 9;

	const sghTipoOrden_sghPorCodigo = 1;
	const sghTipoOrden_sghPorDescripcion = 2;
	const sghTipoOrden_sghPorIdProductoMasFecha = 3;
	const sghTipoOrden_sghPorFechaYhora = 4;
	const sghTipoOrden_sghPorIdProductoMasIdServiciopaciente = 5;
	const sghTipoOrden_sghPorIdFuenteFinanciamientoIdTipoServicio = 6;
	const sghTipoOrden_sghPorServicioNombre = 7;
	const sghTipoOrden_sghPorDepartamentoEspecialidadServicioNombre = 8;

	const sghEstadoTabla_sghAnulado = 0;
	const sghEstadoTabla_sghRegistrado = 1;
	const sghEstadoTabla_sghCerrado = 2;

	const sghTipoServicioOfrecidos_sghSoloInsumos = 0;
	const sghTipoServicioOfrecidos_sghSoloCPT = 1;
	const sghTipoServicioOfrecidos_sghInsumosYcpt = 2;

	const sghImpresion_sghPantalla = 0;
	const sghImpresion_sghImpresoraBoletaContinua = 1;
	const sghImpresion_sghImpresoraBoletaPorBoleta = 2;
	const sghImpresion_sghImpresora = 3;
	const sghImpresion_sghExcel = 4;
	const sghImpresion_sghImpresionFactura = 5;

	const sghDatoDelEmpleado_sghIniciales = 0;
	const sghDatoDelEmpleado_sghUsuario = 1;
	const sghDatoDelEmpleado_sghApellidosYnombres = 2;

	const sghTipoServicioHospitalizacion_sghSoloPacHospitalizados = 1;
	const sghTipoServicioHospitalizacion_sghSoloPacAlojados = 2;
	const sghTipoServicioHospitalizacion_sghTodos = 3;

	const sghTipoEdades_sghAno = 1;
	const sghTipoEdades_sghMeses = 2;
	const sghTipoEdades_sghDias = 3;
	const sghTipoEdades_sghHoras = 4;

	const sghTipoEstados_sghFiltraSoloAnulados = 0;
	const sghTipoEstados_sghFiltraSoloActivos = 1;
	const sghTipoEstados_sghFiltraAnuladosYactivos = 2;

	const sghOrdenDeServiciosHospital_sghPorDescTipoServicio = 1;
	const sghOrdenDeServiciosHospital_sghPorDescServicio = 2;

	const sghTipoFinanciamientoGeneraPago_sghTodosLosQuePaganEnCaja = 1;
	const sghTipoFinanciamientoGeneraPago_sghTodosLosQueTienenAlgunSeguro = 5;
	const sghTipoFinanciamientoGeneraPago_sghSoloSeguroSIS = 2;
	const sghTipoFinanciamientoGeneraPago_sghSoloSeguroSOAT = 3;
	const sghTipoFinanciamientoGeneraPago_sghSoloSeguroConvenios = 4;

	const sghComoSeTrabajaEnEstadoCuentaLosSeguros_sghTrabajaNinguno = 0;
	const sghComoSeTrabajaEnEstadoCuentaLosSeguros_sghTrabajaParticular = 1;
	const sghComoSeTrabajaEnEstadoCuentaLosSeguros_sghTrabajaSeguroSIS = 2;
	const sghComoSeTrabajaEnEstadoCuentaLosSeguros_sghTrabajaSeguroSOAT = 3;
	const sghComoSeTrabajaEnEstadoCuentaLosSeguros_sghTrabajaSeguroConvenios = 4;
	const sghComoSeTrabajaEnEstadoCuentaLosSeguros_sghTrabajaServicioSocial = 9;

	const sghPuntosCargaBasicos_sghPtoCargaAdmisionEmergencia = 10;
	const sghPuntosCargaBasicos_sghPtoCargaAdmisionHospitalizacion = 9;
	const sghPuntosCargaBasicos_sghPtoCargaAdmisionCE = 6;
	const sghPuntosCargaBasicos_sghPtoCargaServicioHospitalizacion = 1;
	const sghPuntosCargaBasicos_sghPtoCargaCaja = 99;
	const sghPuntosCargaBasicos_sghPtoCargaRayosX = 21;
	const sghPuntosCargaBasicos_sghPtoCargaTomografia = 22;
	const sghPuntosCargaBasicos_sghPtoCargaEcogObstetrica = 23;
	const sghPuntosCargaBasicos_sghPtoCargaEcogGeneral = 20;
	const sghPuntosCargaBasicos_sghPtoCargaPatologiaClinica = 2;
	const sghPuntosCargaBasicos_sghPtoCargaAnatomiaPatologica1 = 3;
	const sghPuntosCargaBasicos_sghPtoCargaAnatomiaPatologica2 = 32;
	const sghPuntosCargaBasicos_sghPtoCargaBancoSangre1 = 11;
	const sghPuntosCargaBasicos_sghPtoCargaBancoSangre2 = 38;
	const sghPuntosCargaBasicos_sghPtoCargaFarmacia = 5;
	const sghPuntosCargaBasicos_sghPtoCargaCentroQx = 622;
	const sghPuntosCargaBasicos_sghPtoCargaCtp = 2500;

	const sghTipoPaquetes_sghTipoPaqueteSoloServicio = 1;
	const sghTipoPaquetes_sghTipoPaqueteSoloFarmacia = 2;
	const sghTipoPaquetes_sghTipoPaqueteServicioYfarmacia = 3;

	const sghTipoPrecioFarmacia_sghPrecioCompra = 1;
	const sghTipoPrecioFarmacia_sghPrecioDistribucion = 2;
	const sghTipoPrecioFarmacia_sghPrecioVentaContado = 3;
	const sghTipoPrecioFarmacia_sghPrecioDonacion = 4;

	const sghTipoConceptoImagen_sghImgTCingreso = 1;
	const sghTipoConceptoImagen_sghImgTCsalidaDeterioro = 2;
	const sghTipoConceptoImagen_sghImgTCsalida = 3;

	const sghTipoDx_sghTipoDxNINGUNO = 0;
	const sghTipoDx_sghTipoDxDefinitivo = 1;
	const sghTipoDx_sghTipoDxPresuntivo = 2;

	const sghTipoSalidaItemFarmacia_sghSoloVenta = 1;
	const sghTipoSalidaItemFarmacia_sghSoloEstrategico = 2;
	const sghTipoSalidaItemFarmacia_sghVentaEstrategico = 3;
	const sghTipoSalidaItemFarmacia_sghDonaciones = 4;

	const sghBaseDatosExterna_sghJamo = 273;
	const sghBaseDatosExterna_sghSis = 325;
	const sghBaseDatosExterna_visitasH = 372; //JR

	const sghFiltraCpt_sghMuestraTodosCpt = 0;
	const sghFiltraCpt_sghCptSoloLaboratorio = 1;
	const sghFiltraCpt_sghCptSoloRayosX = 2;
	const sghFiltraCpt_sghCptSoloTomografia = 3;
	const sghFiltraCpt_sghCptSoloEcografiaObstetrica = 4;
	const sghFiltraCpt_sghCptSoloEcografiaGeneral = 5;

	const sghPerinatalModulos_sighHasta28Dias = 1;
	const sghPerinatalModulos_sighDesde29diasHasta1anio = 2;
	const sghPerinatalModulos_sighDesde1Hasta4anios = 3;
	const sghPerinatalModulos_sighDesde5Hasta9anios = 4;
	const sghPerinatalModulos_sighDesde10Hasta11anios = 5;
	const sghPerinatalModulos_sighDesde12Hasta17anios = 6;
	const sghPerinatalModulos_sighDesde18anios = 7;

	const sghPerinatalListas_sighInmunizaciones = 1;
	const sghPerinatalListas_sighCptFrecuentes = 2;
	const sghPerinatalListas_sighMorbilidadDesarrollo = 3;
	const sghPerinatalListas_sighMorbilidadFrecuente = 4;

	const sghDxDefinitivos_sighDxCeDefinitivo = 102;
	const sghDxDefinitivos_sighDxHospEmergPrincipal = 301;
	const sghDxDefinitivos_sighDxHospEmergCausaFinal = 303;
	const sghDxDefinitivos_sighDxHospEmergDefinitivo = 402;

	const sghRecetaEstados_sighRecetaAnulada = 0;
	const sghRecetaEstados_sighRecetaRegistrada = 1;
	const sghRecetaEstados_sighRecetaDespachada = 2;
	const sghRecetaEstados_sighRecetaConBoleta = 3;

	const sghEstadosComprobante_sighEstadosComprobantePagado = 4;
	const sghEstadosComprobante_sighEstadosComprobanteDevuelto = 6;
	const sghEstadosComprobante_sighEstadosComprobanteAnulado = 9;

	const sghTipoConceptoFarmacia_sghTipoConceptoSIS = 13;
	const sghTipoConceptoFarmacia_sghTipoConceptoSOAT = 14;
	const sghTipoConceptoFarmacia_sghTipoConceptoConvenios = 23;

	const sghOpcionGalenHos_sghRegistroCitaCE = 102;
	const sghOpcionGalenHos_sghRegistroAtencionCE = 103;
	const sghOpcionGalenHos_sghEstadoDeCuenta = 613;
	const sghOpcionGalenHos_sghFormatoFUA = 1345;
	const sghOpcionGalenHos_sghAdmisionEmergencia = 202;
	const sghOpcionGalenHos_sghAdmisionHospitalizacion = 302;
	const sghOpcionGalenHos_sghVentasFarmacia = 1307;
	const sghOpcionGalenHos_sghConsumoEnServicio = 601;
	const sghOpcionGalenHos_sghLaboratorioAP = 1321;
	const sghOpcionGalenHos_sghLaboratorioPC = 1312;
	const sghOpcionGalenHos_sghLaboratorioBS = 1322;
	const sghOpcionGalenHos_sghImagenEcogO = 1320;
	const sghOpcionGalenHos_sghImagenEcogG = 1317;
	const sghOpcionGalenHos_sghImagenRayosX = 1318;
	const sghOpcionGalenHos_sghImagenTomografia = 1319;
	const sghOpcionGalenHos_sghPacienteExternoConSeguro = 1339;
	const sghOpcionGalenHos_sghGestionGaja = 702; //'mgaray201504

	const sghTipoCondicion_sghTipoCondicionNuevo = 1;
	const sghTipoCondicion_sghTipoCondicionReingresante = 2;
	const sghTipoCondicion_sghTipoCondicionContinuador = 3;

	const sghUltimaBusqueda_sghEnBoleta = 1;
	const sghUltimaBusqueda_sghEnNroCuenta = 2;

	const sghHISTipoActividad_Atencion = 1;
	const sghHISTipoActividad_ActividadPreventivaPromocional = 2;
	const sghHISTipoActividad_ActividadMasiva = 3;
	const sghHISTipoActividad_ActividadConAnimales = 4;

	const sghHISTipoEdades_dias = 1;
	const sghHISTipoEdades_meses = 2;
	const sghHISTipoEdades_Anios = 3;

	const sghHISEstados_Nuevo = 1;
	const sghHISEstados_Reingreso = 2;
	const sghHISEstados_Continuador = 3;

	const sghCitaWebEstados_CupoANULADO = 0;
	const sghCitaWebEstados_CupoLlenadoEnCitaGalenHos = 1;
	const sghCitaWebEstados_CupoDisponibleEnCitaWeb = 2;
	const sghCitaWebEstados_CupoConfirmadoEnCitaWeb = 3;
	const sghCitaWebEstados_CupoConfirmadoYconCitaEnGalenhos = 4;
	const sghCitaWebEstados_CupoDisponibleEnRefCon = 5;
	const sghCitaWebEstados_CupoConfirmadoEnRefCon = 6;

	const sghSIScodigo_sghAfiliacionLPISpago = 1;
	const sghSIScodigo_sghInscripcionLPIS = 2;
	const sghSIScodigo_sghAfiliacionLPISgratis = 3;
	const sghSIScodigo_sghAfiliacionLPISgratisAntiguo = 4;
	const sghSIScodigo_sghAfiliacionAUXgratis = 7;
	const sghSIScodigo_sghInscripcionAUX = 8;

	const sghColores_sghRojo = 1;
	const sghColores_sghAzul = 2;
	const sghColores_sghNegro = 3;
	const sghColores_sghVerde = 4;
	const sghColores_sghBlanco = 5;

	const sghRecetasEstadosDetalle_sghAnuladoPorMedico = 0;
	const sghRecetasEstadosDetalle_sghRecetado = 1;
	const sghRecetasEstadosDetalle_sghDespachado = 2;
	const sghRecetasEstadosDetalle_sghEnDosisAlPaciente = 3;
	const sghRecetasEstadosDetalle_sghConcluido = 4;

	const sghVersionBD_sighSql2000 = 0;
	const sghVersionBD_sighSql2008 = 1;
	const sghVersionBD_sighPosgreSql = 2;

	const sghDefaultVentana_sighApellidoPaterno = 0;
	const sghDefaultVentana_sighDNI = 1;
	const sghDefaultVentana_sighHistoria = 2;

	const sghFuaTipo_sghFuaTipoManual = 1;
	const sghFuaTipo_sghFuaTipoAutomatico = 2;

	const sghTipoProceso_sghProcesaYgraba = 1;
	const sghTipoProceso_sghSoloParaReporte = 2;

	const sghCategoriaEstablecimiento_sghOtros = 0;
	const sghCategoriaEstablecimiento_sghHospital = 1;
	const sghCategoriaEstablecimiento_sghCS = 2;
	const sghCategoriaEstablecimiento_sghPS = 3;

	const sighTriajeOrigen_Triaje = 1;
	const sighTriajeOrigen_ConsultaExterna = 2;
	const sighTriajeOrigen_Emergencia = 3;
	const sighTriajeOrigen_Hospitalizacion = 4;

	const sighTriajeVariable_Peso = 1;
	const sighTriajeVariable_Talla = 2;
	const sighTriajeVariable_PerimCefalico = 3;
	const sighTriajeVariable_PresArtSistolica = 4;
	const sighTriajeVariable_PresArtDiastolica = 5;
	const sighTriajeVariable_Temperatura = 6;
	const sighTriajeVariable_FrecCardiaca = 7;
	const sighTriajeVariable_FrecRespiratoria = 8;
	const sighTriajeVariable_Pulso = 9;
	const sighTriajeVariable_Saturacion = 10;

	const sighTriajeEstadoPaciente_NoRequerido = 0;
	const sighTriajeEstadoPaciente_Despierto = 1;
	const sighTriajeEstadoPaciente_Dormido = 2;

	const sighGrupoEdad_Nino = 1;
	const sighGrupoEdad_Adolescente = 2;
	const sighGrupoEdad_Joven = 3;
	const sighGrupoEdad_Adulto = 4;
	const sighGrupoEdad_AdultoMayor = 5;

	const sighTipoDatoRespuesta_Texto = 1;
	const sighTipoDatoRespuesta_Numerico = 2;
	const sighTipoDatoRespuesta_fecha = 3;

	const sighItemPlanIntegral_Inmunizacion = 1;
	const sighItemPlanIntegral_Crecimiento = 2;
	const sighItemPlanIntegral_Desarrollo = 3;
	const sighItemPlanIntegral_SuplementoNutricional = 4;
	const sighItemPlanIntegral_Tamizaje = 5;

	const sghOrdenServicio_sghPorEspecialidad = 0;
	const sghOrdenServicio_sghPorNombreServicio = 1;

	const sghCitasWebEstados_sghCWebAnulado = 0;
	const sghCitasWebEstados_sghCWebCitaEnGalenhos = 1;
	const sghCitasWebEstados_sghCWebCupoPCitaWeb = 2;
	const sghCitasWebEstados_sghCWebCitaWebConfirmado = 3;
	const sghCitasWebEstados_sghCWebCitaWebConfirmadoYcitado = 4;

	const sghCitaDesde_sghReprogramarFecha = 1;
	const sghCitaDesde_sghReprogramarMedico = 2;
	const sghCitaDesde_sghMantenimientoCita = 3;

	const sghIntegracionTipoSistema_sghRisPacs = 1;

	const sghIntegracionProveedorSistema_sghCarestream = 1;

	const sghSexo_Masculino = 1;
	const sghSexo_Femenino = 2;

	const sghInventarioTipo_sghManual = 1;
	const sghInventarioTipo_sghAutomatico = 2;

	const sghDesviacion_sghDesviacionMenos2 = -2;
	const sghDesviacion_sghDesviacionMenos1 = -1;
	const sghDesviacion_sghNormal = 0;
	const sghDesviacion_sghDesviacion1 = 1;
	const sghDesviacion_sghDesviacion2 = 2;

	const sghDesviacionColor_sghDesviacionMenos3 = '&H0&';
	const sghDesviacionColor_sghDesviacionMenos2 = '&HFF&';
	const sghDesviacionColor_sghDesviacionMenos1 = '&H80FF&';
	const sghDesviacionColor_sghNormal = '&H8000&';
	const sghDesviacionColor_sghDesviacion1 = '&H80FF&';
	const sghDesviacionColor_sghDesviacion2 = '&HFF&';
	const sghDesviacionColor_sghDesviacion3 = '&H0&';
	const sghDesviacionColor_sghValorTriaje = '&H400000';

	const sghIdesTipoFinanciador_PersonaNatural = 1;
	const sghIdesTipoFinanciador_PersonaJuridica = 2;
	const sghIdesTipoFinanciador_Extranjero = 3;

	const sghRENAESFuente_SIS = 1;
	const sghRENAESFuente_SUNASA = 2;
	const sghRENAESFuente_GALENHOS = 3;
	const sghRENAESFuente_RENAESNORMA = 4;

	const sghTipoEstablecimiento_Hospital = 1;
	const sghTipoEstablecimiento_CentroSalud = 2;
	const sghTipoEstablecimiento_PuestoSalud = 3;

	const sghEstadoPeticionHttp_RespuestaOk = 200;
	const sghEstadoPeticionHttp_PagNoEncontrada = 404;
	const sghEstadoPeticionHttp_ErrorInternoServidor = 500;
	const sghEstadoPeticionHttp_ServidorNoEncontrado = 502;
	const sghEstadoPeticionHttp_TiempoEsperaAgotado = 504;
	const sghEstadoPeticionHttp_SinConexion = 12029;

	const sghEstadoNotaCredito_PorAprobar = 0;
	const sghEstadoNotaCredito_Aprobado = 1;
	const sghEstadoNotaCredito_anulado = 2;
	const sghEstadoNotaCredito_Canjeado = 3;

	const sghTipoFiltroProcedimientosMQ_sghFiltrarTodosMQ = 10;

	const sghTipoFiltroMotivoAtencionEmergencia_sghFiltrarTodosAtencionEmergencia = 10;

	const sghCodigoRenaesHospitales_sghHospitalLoayza = 10;

// }

