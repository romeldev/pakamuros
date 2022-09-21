<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class Procedure
{
	public static function DB() {
		return DB::connection('sqlsrv_sigh');
	}

	public static function FarmMovimientoSeleccionarPorFechasCabecera($FechaInicial, $HoraInicial, $FechaFinal, $HoraFinal, $TodasFarmacias, $IdAlmacen) { 
		$data = self::DB()->select("EXEC FarmMovimientoSeleccionarPorFechasCabecera ?,?,?,?,?,?", [$FechaInicial, $HoraInicial, $FechaFinal, $HoraFinal, $TodasFarmacias, $IdAlmacen]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionPagada($IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre) { 

		$data = self::DB()->select("EXEC FacturacionCuentasAtencionPagada ?,?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre]); 
		return $data; 
	}

	public static function ConstanciasTipoAgregar($idTipoConstancia, $NombreConstancia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ConstanciasTipoAgregar ?,?,?", [$idTipoConstancia, $NombreConstancia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProHistoricoDatoControlGrafico($IdPrograma, $IdProCabecera, $Idcontrol, $IdControlDatoX, $IdControlDatoY) { 
		$data = self::DB()->select("EXEC ProHistoricoDatoControlGrafico ?,?,?,?,?", [$IdPrograma, $IdProCabecera, $Idcontrol, $IdControlDatoX, $IdControlDatoY]); 
		return $data; 
	}

	public static function FactOrdenesBienesSeleccionarPorMovNumero($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesSeleccionarPorMovNumero ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesSeleccionarMayor5Menor10($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarMayor5Menor10 ?", [$anioCreacion]); 
		return $data; 
	}

	public static function ListbarGruposModificar($Indice, $Clave, $Texto, $IdListGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ListbarGruposModificar ?,?,?,?,?", [$Indice, $Clave, $Texto, $IdListGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConObtenerProgramacionMedica_x($IdServicio, $Fecha, $IdTurno) { 
		$data = self::DB()->select("EXEC RefConObtenerProgramacionMedica_x ?,?,?", [$IdServicio, $Fecha, $IdTurno]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTMQSeleccionarPorId($IdOrdenOperatoriaCPTMQ) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTMQSeleccionarPorId ?", [$IdOrdenOperatoriaCPTMQ]); 
		return $data; 
	}

	public static function FactPuntosCargaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FactPuntosCargaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServiciosModificarV2($IdFacturacionServicio, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdusuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionServiciosModificarV2 ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdFacturacionServicio, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdusuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function TiposOcupacionTodos() { 
		$data = self::DB()->select("EXEC TiposOcupacionTodos ", []); 
		return $data; 
	}

	public static function FactPuntosCargaBienesInsumosSeleccionarPorId($IdPuntoCargaBienInsumo) { 
		$data = self::DB()->select("EXEC FactPuntosCargaBienesInsumosSeleccionarPorId ?", [$IdPuntoCargaBienInsumo]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosPendientesDePagoPorIdOrdenPago($idOrdenPago) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosPendientesDePagoPorIdOrdenPago ?", [$idOrdenPago]); 
		return $data; 
	}

	public static function CitasBloqueadasModificar($IdCitaBloqueada, $HoraBloqueo, $FechaBloqueo, $IdMedico, $HoraFin, $HoraInicio, $Fecha, $IdUsuario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasBloqueadasModificar ?,?,?,?,?,?,?,?,?", [$IdCitaBloqueada, $HoraBloqueo, $FechaBloqueo, $IdMedico, $HoraFin, $HoraInicio, $Fecha, $IdUsuario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosActualizaPrecio($movNumero, $movTipo, $porcentaje) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosActualizaPrecio ?,?,?", [$movNumero, $movTipo, $porcentaje]); 
		return $data; 
	}

	public static function CQxAntecedentesDatosAdicionalesAgregar($Alergias, $EnfermedadActual, $AntecedenteFamiliares, $Otros, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAntecedentesDatosAdicionalesAgregar ?,?,?,?,?,?,?,?,?", [$Alergias, $EnfermedadActual, $AntecedenteFamiliares, $Otros, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesServicioEliminarV3($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenesServicioEliminarV3 ?", [$IdOrden]); 
		return $data; 
	}

	public static function CQxChequeoCirujanoDetModificar($IdChequeoCirujanoDet, $IdChequeoCirujano, $IdChequeoCirujanoCab, $SI, $NO, $No_Aplica, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxChequeoCirujanoDetModificar ?,?,?,?,?,?,?,?,?,?,?", [$IdChequeoCirujanoDet, $IdChequeoCirujano, $IdChequeoCirujanoCab, $SI, $NO, $No_Aplica, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemPlanDesarrolloModificar($IdItemPlanDesarrollo, $IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanDesarrolloModificar ?,?,?,?", [$IdItemPlanDesarrollo, $IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveCantidadCitasYaAsignadas($IdMedico, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC DevuelveCantidadCitasYaAsignadas ?,?,?", [$IdMedico, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function RolesModificar($Nombre, $IdRol, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesModificar ?,?,?", [$Nombre, $IdRol, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosXcodigo($lcCodigo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosXcodigo ?", [$lcCodigo]); 
		return $data; 
	}

	public static function ProcedimientosPorAtencionEliminar($IdFacturacionProcedimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProcedimientosPorAtencionEliminar ?,?", [$IdFacturacionProcedimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSoloServicioXitem($FechaInicio, $FechaFin, $idProducto) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSoloServicioXitem ?,?,?", [$FechaInicio, $FechaFin, $idProducto]); 
		return $data; 
	}

	public static function farmMovimientoAgregar($MovNumero, $MovTipo, $idAlmacenOrigen, $idAlmacenDestino, $idTipoConcepto, $DocumentoIdtipo, $DocumentoNumero, $Observaciones, $Total, $idMotivoAnulacion, $fechaAnulacion, $idUsuarioAnulacion, $fechaCreacion, $idUsuario, $idEstadoMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idAlmacenOrigen, $idAlmacenDestino, $idTipoConcepto, $DocumentoIdtipo, $DocumentoNumero, $Observaciones, $Total, $idMotivoAnulacion, $fechaAnulacion, $idUsuarioAnulacion, $fechaCreacion, $idUsuario, $idEstadoMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ConsultaBloqueaTablaXidTipoFinanciamiento($idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC ConsultaBloqueaTablaXidTipoFinanciamiento ?", [$idTipoFinanciamiento]); 
		return $data; 
	}

	public static function ProgramacionMedicaXMedicoMesAnio($lIdMedico, $iMes, $iAnio) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaXMedicoMesAnio ?,?,?", [$lIdMedico, $iMes, $iAnio]); 
		return $data; 
	}

	public static function FactOrdenesBienesSeleccionarPorIdPreVenta($IdPreVenta) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesSeleccionarPorIdPreVenta ?", [$IdPreVenta]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesSeleccionarTodas() { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesSeleccionarTodas ", []); 
		return $data; 
	}

	public static function PacientesSeleccionarMayor30Menor60($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarMayor30Menor60 ?", [$anioCreacion]); 
		return $data; 
	}

	public static function ListbarGruposEliminar($IdListGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ListbarGruposEliminar ?,?", [$IdListGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteProgramacionMedicaPorMedicoyEspecialidad($FechaInicio, $FechaFin, $IdMedico, $IdEspecialidad) { 
		$data = self::DB()->select("EXEC ReporteProgramacionMedicaPorMedicoyEspecialidad ?,?,?,?", [$FechaInicio, $FechaFin, $IdMedico, $IdEspecialidad]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTMQPOEliminar($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTMQPOEliminar ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function FactPuntosCargaSeleccionarIdServicio($IdServicio) { 
		$data = self::DB()->select("EXEC FactPuntosCargaSeleccionarIdServicio ?", [$IdServicio]); 
		return $data; 
	}

	public static function HGJ_SP_MOVHISTCLI_GENERAR_FECHA_CITAS() { 
		$data = self::DB()->select("EXEC HGJ_SP_MOVHISTCLI_GENERAR_FECHA_CITAS ", []); 
		return $data; 
	}

	public static function FacturacionServiciosModificarServicio($IdFacturacionServicio, $FechaAutorizaSeguro, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $FechaAutorizaPendiente, $IdAtencion, $IdEmpAutorizaPendiente, $IdEmpAutorizaSeguro, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServiciosModificarServicio ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdFacturacionServicio, $FechaAutorizaSeguro, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $FechaAutorizaPendiente, $IdAtencion, $IdEmpAutorizaPendiente, $IdEmpAutorizaSeguro, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposOcupacionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposOcupacionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactPuntosCargaBienesInsumosModificar($IdSubGrupoFarmacologico, $IdPuntoCarga, $IdPuntoCargaBienInsumo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaBienesInsumosModificar ?,?,?,?", [$IdSubGrupoFarmacologico, $IdPuntoCarga, $IdPuntoCargaBienInsumo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosPendientesDePagoPorFechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosPendientesDePagoPorFechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function CitasBloqueadasEliminarXusuario($lIdUsuario) { 
		$data = self::DB()->select("EXEC CitasBloqueadasEliminarXusuario ?", [$lIdUsuario]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosActualizaPrecio($idOrden, $porcentaje) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosActualizaPrecio ?,?", [$idOrden, $porcentaje]); 
		return $data; 
	}

	public static function CQxAntecedenteHabitosDetModificar($IdAntecedenteHabitosDet, $IdAntecedenteHabitos, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAntecedenteHabitosDetModificar ?,?,?,?,?,?,?,?", [$IdAntecedenteHabitosDet, $IdAntecedenteHabitos, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesServicioEliminarV2($IdAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenesServicioEliminarV2 ?", [$IdAtencion]); 
		return $data; 
	}

	public static function CQxAnestesiaGeneralDetAgregar($IdRegistroAnestesiologiaCab, $IdAnestesiaGeneral, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaGeneralDetAgregar ?,?,?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $IdAnestesiaGeneral, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemPlanDesarrolloEliminar($IdItemPlanDesarrollo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanDesarrolloEliminar ?,?", [$IdItemPlanDesarrollo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionCptSeleccionarPorIdPerinatalAtencion($mo_idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCptSeleccionarPorIdPerinatalAtencion ?", [$mo_idPerinatalAtencion]); 
		return $data; 
	}

	public static function RenaesUPServiciosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC RenaesUPServiciosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServicioDespachoSeleccionarXidCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoSeleccionarXidCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function ProcedimientosPorAtencionAgregar($IdDetalleProducto, $IdMedico, $IdServicio, $IdCuentaAtencion, $HoraRealizacion, $FechaRealizacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProcedimientosPorAtencionAgregar ?,?,?,?,?,?,?", [$IdDetalleProducto, $IdMedico, $IdServicio, $IdCuentaAtencion, $HoraRealizacion, $FechaRealizacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarXIdCuentaAtencionIdServicio($IdCuentaAtencion, $IdServicio) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarXIdCuentaAtencionIdServicio ?,?", [$IdCuentaAtencion, $IdServicio]); 
		return $data; 
	}

	public static function DistritoAgregar($IdDistrito, $Nombre, $IdProvincia) { 
		$data = self::DB()->select("EXEC DistritoAgregar ?,?,?", [$IdDistrito, $Nombre, $IdProvincia]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovXcorrelativo($idCorrelativo, $OrdenadoPorConsultorio) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovXcorrelativo ?,?", [$idCorrelativo, $OrdenadoPorConsultorio]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleBienesInsumosModificar($SubTotalPagado, $Cantidad, $PrecioUnitario, $IdComprobanteDetalleBienes, $IdFacturacionBienes, $EsPagoACuenta, $IdComprobantePago, $IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleBienesInsumosModificar ?,?,?,?,?,?,?,?,?", [$SubTotalPagado, $Cantidad, $PrecioUnitario, $IdComprobanteDetalleBienes, $IdFacturacionBienes, $EsPagoACuenta, $IdComprobantePago, $IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesSeleccionarPorIdCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesSeleccionarPorIdCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesSeleccionarPorId($IdPartidaPresupuestal) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesSeleccionarPorId ?", [$IdPartidaPresupuestal]); 
		return $data; 
	}

	public static function PacientesSeleccionarMayor1menor5($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarMayor1menor5 ?", [$anioCreacion]); 
		return $data; 
	}

	public static function ListbarGruposAgregar($Indice, $Clave, $Texto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ListbarGruposAgregar ?,?,?,?", [$Indice, $Clave, $Texto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteProgramacionMedicaPorMedico($FechaInicio, $FechaFin, $IdMedico) { 
		$data = self::DB()->select("EXEC ReporteProgramacionMedicaPorMedico ?,?,?", [$FechaInicio, $FechaFin, $IdMedico]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTMQPOAgregar($IdOrdenOperatoriaMQ, $IdProducto, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTMQPOAgregar ?,?,?,?,?,?", [$IdOrdenOperatoriaMQ, $IdProducto, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactPuntosCargaModificar($IdPuntoCarga, $TipoPunto, $Descripcion, $IdUPS, $idServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaModificar ?,?,?,?,?,?", [$IdPuntoCarga, $TipoPunto, $Descripcion, $IdUPS, $idServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoDevolucionesSeleccionarPorFechas($FechaInicio, $FechaFin, $idAlmacen) { 
		$data = self::DB()->select("EXEC FarmMovimientoDevolucionesSeleccionarPorFechas ?,?,?", [$FechaInicio, $FechaFin, $idAlmacen]); 
		return $data; 
	}

	public static function ImagRecojeExamenSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ImagRecojeExamenSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactPuntosCargaBienesInsumosEliminar($IdPuntoCargaBienInsumo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaBienesInsumosEliminar ?,?", [$IdPuntoCargaBienInsumo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosModificar($idOrdenPago, $idComprobantePago, $idOrden, $FechaCreacion, $IdUsuario, $IdEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosModificar ?,?,?,?,?,?,?,?,?", [$idOrdenPago, $idComprobantePago, $idOrden, $FechaCreacion, $IdUsuario, $IdEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasBloqueadasEliminarPorUsuario($IdUsuario) { 
		$data = self::DB()->select("EXEC CitasBloqueadasEliminarPorUsuario ?", [$IdUsuario]); 
		return $data; 
	}

	public static function farmInventarioParaExportar() { 
		$data = self::DB()->select("EXEC farmInventarioParaExportar ", []); 
		return $data; 
	}

	public static function AtenIntePlanIntegralPacienteModificar($IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdPaciente, $FechaElaboracion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanIntegralPacienteModificar ?,?,?,?,?", [$IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdPaciente, $FechaElaboracion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposDocIdentidadXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC TiposDocIdentidadXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxAnestesiaDetSeleccionarPorId($IdAnestesiaDet) { 
		$data = self::DB()->select("EXEC CQxAnestesiaDetSeleccionarPorId ?", [$IdAnestesiaDet]); 
		return $data; 
	}

	public static function AtenInteItemPlanDesarrolloAgregar($IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanDesarrolloAgregar ?,?,?", [$IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EnfermeriaCargarDatosPacientePorVisita($IdCuentaAtencion, $IdVisita) { 
		$data = self::DB()->select("EXEC EnfermeriaCargarDatosPacientePorVisita ?,?", [$IdCuentaAtencion, $IdVisita]); 
		return $data; 
	}

	public static function RefConTurnosUPSSeleccionarTodos() { 
		$data = self::DB()->select("EXEC RefConTurnosUPSSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServicioDespachoSeleccionarPorIdCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoSeleccionarPorIdCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ProcedimientosModificar($EdadMinDias, $IdProducto, $IdTipoSexo, $DescripcionOPCS, $CodigoOPCS, $EdadMaxDias, $Restriccion, $CodigoCPT2004, $CodigoCPT99, $Descripcion, $IdProcedimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProcedimientosModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$EdadMinDias, $IdProducto, $IdTipoSexo, $DescripcionOPCS, $CodigoOPCS, $EdadMaxDias, $Restriccion, $CodigoCPT2004, $CodigoCPT99, $Descripcion, $IdProcedimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ActualizaRecetaCabeceraYDetalleSoloPagantes($IdComprobantePago) { 
		$data = self::DB()->select("EXEC ActualizaRecetaCabeceraYDetalleSoloPagantes ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function ServiciosDondeSeAtendioElPaciente($idPaciente, $idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosDondeSeAtendioElPaciente ?,?", [$idPaciente, $idAtencion]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleBienesInsumosEliminar($IdComprobanteDetalleBienes, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleBienesInsumosEliminar ?,?", [$IdComprobanteDetalleBienes, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaXmedico($lIdMedico) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaXmedico ?", [$lIdMedico]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosEliminar($MovNumero, $MovTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosEliminar ?,?,?", [$MovNumero, $MovTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesModificar($Descripcion, $Codigo, $IdPartidaPresupuestal, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesModificar ?,?,?,?", [$Descripcion, $Codigo, $IdPartidaPresupuestal, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesSeleccionarMayor18Menor30($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarMayor18Menor30 ?", [$anioCreacion]); 
		return $data; 
	}

	public static function TiposProgramacionModificar($Descripcion, $IdTipoProgramacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposProgramacionModificar ?,?,?", [$Descripcion, $IdTipoProgramacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConProgramMedica() { 
		$data = self::DB()->select("EXEC RefConProgramMedica ", []); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTMQModificar($IdOrdenOperatoriaCPTMQ, $IdOrdenOperatoriaMQ, $IdProducto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTMQModificar ?,?,?,?,?,?,?,?", [$IdOrdenOperatoriaCPTMQ, $IdOrdenOperatoriaMQ, $IdProducto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactPuntosCargaEliminar($IdPuntoCarga, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaEliminar ?,?", [$IdPuntoCarga, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FinanciamientoCatalogoServiciosModificar($Activo, $IdTipoFinanciamiento, $IdProducto, $PrecioUnitario, $IdFinanciamientoCatalogo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FinanciamientoCatalogoServiciosModificar ?,?,?,?,?,?", [$Activo, $IdTipoFinanciamiento, $IdProducto, $PrecioUnitario, $IdFinanciamientoCatalogo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosSeleccionarPorTipo($Tipo) { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarPorTipo ?", [$Tipo]); 
		return $data; 
	}

	public static function FactPuntosCargaBienesInsumosAgregar($IdSubGrupoFarmacologico, $IdPuntoCarga, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaBienesInsumosAgregar ?,?,?", [$IdSubGrupoFarmacologico, $IdPuntoCarga, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosEliminar($idOrdenPago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosEliminar ?,?", [$idOrdenPago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasBloqueadasEliminarPorId($IdCitaBloqueada) { 
		$data = self::DB()->select("EXEC CitasBloqueadasEliminarPorId ?", [$IdCitaBloqueada]); 
		return $data; 
	}

	public static function farmInventarioDetallePorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC farmInventarioDetallePorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function AtenIntePlanIntegralPacienteEliminar($IdPlanIntegralPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanIntegralPacienteEliminar ?,?", [$IdPlanIntegralPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmProveedorFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC FarmProveedorFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxAnestesiaDetModificar($IdAnestesiaDet, $IdRegistroAnestesiologiaCab, $IdAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaDetModificar ?,?,?,?,?,?,?,?", [$IdAnestesiaDet, $IdRegistroAnestesiologiaCab, $IdAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesUsuarioPC($Atencion) { 
		$data = self::DB()->select("EXEC AtencionesUsuarioPC ?", [$Atencion]); 
		return $data; 
	}

	public static function Enfermeria_VisitasSeleccionarPorId($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC Enfermeria_VisitasSeleccionarPorId ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoFiltraPorIdOrden($idOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoFiltraPorIdOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function VisitanesSelPorDoc($IdDocIdentidad, $NroDocumento) { 
		$data = self::DB()->select("EXEC VisitanesSelPorDoc ?,?", [$IdDocIdentidad, $NroDocumento]); 
		return $data; 
	}

	public static function ActualizaRecetaCabeceraYDetalleSoloBoletaAnulada($IdComprobantePago) { 
		$data = self::DB()->select("EXEC ActualizaRecetaCabeceraYDetalleSoloBoletaAnulada ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionDatosPacientePorIdCuentaAtencion($lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionDatosPacientePorIdCuentaAtencion ?", [$lIdCuentaAtencion]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleBienesInsumosAgregar($SubTotalPagado, $Cantidad, $PrecioUnitario, $IdFacturacionBienes, $EsPagoACuenta, $IdComprobantePago, $IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleBienesInsumosAgregar ?,?,?,?,?,?,?,?", [$SubTotalPagado, $Cantidad, $PrecioUnitario, $IdFacturacionBienes, $EsPagoACuenta, $IdComprobantePago, $IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesModificarV2($IdFacturacionBienes, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdusuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionBienesModificarV2 ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdFacturacionBienes, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdusuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosAgregar($MovNumero, $MovTipo, $IdProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosAgregar ?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $IdProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesEliminar($IdPartidaPresupuestal, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesEliminar ?,?", [$IdPartidaPresupuestal, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesSeleccionarMayor12Menor18($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarMayor12Menor18 ?", [$anioCreacion]); 
		return $data; 
	}

	public static function TiposProgramacionEliminar($IdTipoProgramacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposProgramacionEliminar ?,?", [$IdTipoProgramacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaPorIdMedicoMesAnio($lIdMedico, $iMes, $iAnio) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaPorIdMedicoMesAnio ?,?,?", [$lIdMedico, $iMes, $iAnio]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTMQEliminar($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTMQEliminar ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function FactPuntosCargaDevuelveTodos() { 
		$data = self::DB()->select("EXEC FactPuntosCargaDevuelveTodos ", []); 
		return $data; 
	}

	public static function FinanciamientoCatalogoServiciosEliminar($IdFinanciamientoCatalogo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FinanciamientoCatalogoServiciosEliminar ?,?", [$IdFinanciamientoCatalogo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosSeleccionarPorId($IdParametro) { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarPorId ?", [$IdParametro]); 
		return $data; 
	}

	public static function FactPuntosCargaServicioModificar($IdServicioSubGrupo, $IdPuntoCarga, $IdPuntoCargaServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaServicioModificar ?,?,?,?", [$IdServicioSubGrupo, $IdPuntoCarga, $IdPuntoCargaServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosAgregar_x($idComprobantePago, $idOrden, $FechaCreacion, $IdUsuario, $IdEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosAgregar_x ?,?,?,?,?,?,?,?", [$idComprobantePago, $idOrden, $FechaCreacion, $IdUsuario, $IdEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasBloqueadasEliminarPorFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC CitasBloqueadasEliminarPorFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function RecetaDetallePorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC RecetaDetallePorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function AtenIntePlanIntegralPacienteAgregar($IdAtenInteGrupo, $IdPaciente, $FechaElaboracion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanIntegralPacienteAgregar ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $FechaElaboracion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmRelModDevuelveSegunFiltro($Filtro) { 
		$data = self::DB()->select("EXEC FarmRelModDevuelveSegunFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function cqxanestesiadetlistar($idordenoperatoriamq) { 
		$data = self::DB()->select("EXEC cqxanestesiadetlistar ?", [$idordenoperatoriamq]); 
		return $data; 
	}

	public static function AtenInteItemPlanCrecimientoSeleccionarPorId($IdItemPlanCrecimiento) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanCrecimientoSeleccionarPorId ?", [$IdItemPlanCrecimiento]); 
		return $data; 
	}

	public static function Enfermeria_VisitasModificar($IdCuentaAtencion, $IdVisita, $FechaHoraVisita, $IdServicio, $Observaciones, $IdCama, $IdEmpleadoEnfermera, $IdUsuarioAuditoria, $IngresoValorizacion) { 
		$data = self::DB()->select("EXEC Enfermeria_VisitasModificar ?,?,?,?,?,?,?,?,?", [$IdCuentaAtencion, $IdVisita, $FechaHoraVisita, $IdServicio, $Observaciones, $IdCama, $IdEmpleadoEnfermera, $IdUsuarioAuditoria, $IngresoValorizacion]); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarPorIdOrden($idOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarPorIdOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function VisitasFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC VisitasFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function BoletasDeServicioParaSOATxCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC BoletasDeServicioParaSOATxCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ActualizaRecetaCabeceraYDetalle($IdCuentaAtencion, $IdReceta, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC ActualizaRecetaCabeceraYDetalle ?,?,?", [$IdCuentaAtencion, $IdReceta, $IdComprobantePago]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionCerrar($IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionCerrar ?,?,?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente]); 
		return $data; 
	}

	public static function BloqueaTabla() { 
		$data = self::DB()->select("EXEC BloqueaTabla ", []); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarPorMedicoYMes($IdMedico, $Mes, $Anio) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarPorMedicoYMes ?,?,?", [$IdMedico, $Mes, $Anio]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosActualizaIdEstadoFacturacionPorCuenta($lnNuevoIdEstadoFacturacion, $movTipo, $movNumero) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosActualizaIdEstadoFacturacionPorCuenta ?,?,?", [$lnNuevoIdEstadoFacturacion, $movTipo, $movNumero]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesAgregar($Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesAgregar ?,?,?", [$Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionEliminar($idPerinatalAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionEliminar ?,?", [$idPerinatalAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposProgramacionAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposProgramacionAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DonacionesXcuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC DonacionesXcuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTMQAgregar($IdOrdenOperatoriaMQ, $IdProducto, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTMQAgregar ?,?,?,?,?,?", [$IdOrdenOperatoriaMQ, $IdProducto, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactInsumosSubGrupoFarmacologicoXIdGrupoFarmacologico($lIdGrupoFarmacologico) { 
		$data = self::DB()->select("EXEC FactInsumosSubGrupoFarmacologicoXIdGrupoFarmacologico ?", [$lIdGrupoFarmacologico]); 
		return $data; 
	}

	public static function FinanciamientoCatalogoServiciosAgregar($Activo, $IdTipoFinanciamiento, $IdProducto, $PrecioUnitario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FinanciamientoCatalogoServiciosAgregar ?,?,?,?,?", [$Activo, $IdTipoFinanciamiento, $IdProducto, $PrecioUnitario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosSeleccionarPorGrupo($Grupo) { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarPorGrupo ?", [$Grupo]); 
		return $data; 
	}

	public static function FactPuntosCargaServicioEliminar($IdPuntoCargaServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaServicioEliminar ?,?", [$IdPuntoCargaServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosAgregar($idComprobantePago, $idOrden, $FechaCreacion, $IdUsuario, $IdEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosAgregar ?,?,?,?,?,?,?,?", [$idComprobantePago, $idOrden, $FechaCreacion, $IdUsuario, $IdEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasBloqueadasEliminar($IdCitaBloqueada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasBloqueadasEliminar ?,?", [$IdCitaBloqueada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospSeleccionarPorId($IdFinanciamientoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospSeleccionarPorId ?", [$IdFinanciamientoCatalogo]); 
		return $data; 
	}

	public static function FarmRelModActualizaSegunFiltro($filtro, $lcDocumento) { 
		$data = self::DB()->select("EXEC FarmRelModActualizaSegunFiltro ?,?", [$filtro, $lcDocumento]); 
		return $data; 
	}

	public static function CQxAnestesiaDetEliminar($IdAnestesiaDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaDetEliminar ?,?", [$IdAnestesiaDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemPlanCrecimientoModificar($IdItemPlanCrecimiento, $IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanCrecimientoModificar ?,?,?,?", [$IdItemPlanCrecimiento, $IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Enfermeria_CatalogoVisitas($idcuentaatencion) { 
		$data = self::DB()->select("EXEC Enfermeria_CatalogoVisitas ?", [$idcuentaatencion]); 
		return $data; 
	}

	public static function RecetasDevuelveDatosDelDetalle($IdReceta, $IdPuntoCarga, $PtoCargaFarmacia) { 
		$data = self::DB()->select("EXEC RecetasDevuelveDatosDelDetalle ?,?,?", [$IdReceta, $IdPuntoCarga, $PtoCargaFarmacia]); 
		return $data; 
	}

	public static function VisitantesSeleccionarPorId($IdVisitante) { 
		$data = self::DB()->select("EXEC VisitantesSeleccionarPorId ?", [$IdVisitante]); 
		return $data; 
	}

	public static function BoletasDeFarmaciaParaSOATxCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC BoletasDeFarmaciaParaSOATxCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ActualizaRecetaAutomaticaDetalle($IdReceta) { 
		$data = self::DB()->select("EXEC ActualizaRecetaAutomaticaDetalle ?", [$IdReceta]); 
		return $data; 
	}

	public static function farmMovimientoVentasSeleccionarPorFechasYTipoFinanciamiento($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasSeleccionarPorFechasYTipoFinanciamiento ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleServiciosModificar($IdFacturacionServicio, $EsPagoACuenta, $IdProducto, $SubTotalPagado, $Cantidad, $PrecioUnitario, $IdComprobantePago, $IdComprobanteDetalleServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleServiciosModificar ?,?,?,?,?,?,?,?,?", [$IdFacturacionServicio, $EsPagoACuenta, $IdProducto, $SubTotalPagado, $Cantidad, $PrecioUnitario, $IdComprobantePago, $IdComprobanteDetalleServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarPorMedicoFechaServicio($IdServicio, $IdMedico, $Fecha) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarPorMedicoFechaServicio ?,?,?", [$IdServicio, $IdMedico, $Fecha]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosActualizaIdEstadoFacturacion($LcMovTipo, $LcMovNumero, $lnNuevoIdEstadoFacturacion) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosActualizaIdEstadoFacturacion ?,?,?", [$LcMovTipo, $LcMovNumero, $lnNuevoIdEstadoFacturacion]); 
		return $data; 
	}

	public static function FactOrdenServicioXidOrdenConexion($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioXidOrdenConexion ?", [$IdOrden]); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarSoloConPreciosEnSIS() { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarSoloConPreciosEnSIS ", []); 
		return $data; 
	}

	public static function TiposProcedenciaTodos() { 
		$data = self::DB()->select("EXEC TiposProcedenciaTodos ", []); 
		return $data; 
	}

	public static function ProgramacionMedicaModificar($IdEspecialidad, $IdTurno, $Color, $IdServicio, $IdProgramacion, $IdMedico, $IdDepartamento, $IdTipoServicio, $Fecha, $HoraInicio, $HoraFin, $Descripcion, $IdTipoProgramacion, $TiempoPromedioAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdEspecialidad, $IdTurno, $Color, $IdServicio, $IdProgramacion, $IdMedico, $IdDepartamento, $IdTipoServicio, $Fecha, $HoraInicio, $HoraFin, $Descripcion, $IdTipoProgramacion, $TiempoPromedioAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEpisodiosDetalleEliminar($idPaciente, $idEpisodio, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosDetalleEliminar ?,?,?,?", [$idPaciente, $idEpisodio, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactInsumosSubGrupoFarmacologicoSeleccionarPorId($IdGrupoFarmacologico, $IdSubGrupoFarmacologico) { 
		$data = self::DB()->select("EXEC FactInsumosSubGrupoFarmacologicoSeleccionarPorId ?,?", [$IdGrupoFarmacologico, $IdSubGrupoFarmacologico]); 
		return $data; 
	}

	public static function FiltrarHistoriaSolicitadas($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron) { 
		$data = self::DB()->select("EXEC FiltrarHistoriaSolicitadas ?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron]); 
		return $data; 
	}

	public static function ParametrosSeleccionarInterfaseSSES() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarInterfaseSSES ", []); 
		return $data; 
	}

	public static function FactPuntosCargaServicioAgregar($IdServicioSubGrupo, $IdPuntoCarga, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaServicioAgregar ?,?,?", [$IdServicioSubGrupo, $IdPuntoCarga, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasAgregar_x($HoraSolicitud, $FechaSolicitud, $IdProducto, $IdProgramacion, $IdServicio, $HoraFin, $HoraInicio, $Fecha, $IdEstadoCita, $IdMedico, $IdEspecialidad, $IdAtencion, $IdPaciente, $EsCitaAdicional, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasAgregar_x ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$HoraSolicitud, $FechaSolicitud, $IdProducto, $IdProgramacion, $IdServicio, $HoraFin, $HoraInicio, $Fecha, $IdEstadoCita, $IdMedico, $IdEspecialidad, $IdAtencion, $IdPaciente, $EsCitaAdicional, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasBloqueadasAgregar($HoraBloqueo, $FechaBloqueo, $IdMedico, $HoraFin, $HoraInicio, $Fecha, $IdUsuario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasBloqueadasAgregar ?,?,?,?,?,?,?,?", [$HoraBloqueo, $FechaBloqueo, $IdMedico, $HoraFin, $HoraInicio, $Fecha, $IdUsuario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasNormasModificar($NoResolucion, $NoDirectiva, $Institucion, $FechaNorma, $AnioPasivo_N1, $AnioElimin_N2, $FechaVigencia, $Estado) { 
		$data = self::DB()->select("EXEC HistoriasNormasModificar ?,?,?,?,?,?,?,?", [$NoResolucion, $NoDirectiva, $Institucion, $FechaNorma, $AnioPasivo_N1, $AnioElimin_N2, $FechaVigencia, $Estado]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospPorIdProducto($idProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospPorIdProducto ?", [$idProducto]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoXidComprobantePago($lIdComprobantePago) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoXidComprobantePago ?", [$lIdComprobantePago]); 
		return $data; 
	}

	public static function CQxAnestesiaDetAgregar($IdRegistroAnestesiologiaCab, $IdAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaDetAgregar ?,?,?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $IdAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosXcolegiatura($lcCOLEGIATURA) { 
		$data = self::DB()->select("EXEC EmpleadosXcolegiatura ?", [$lcCOLEGIATURA]); 
		return $data; 
	}

	public static function Enfermeria_VisitasAgregar($IdCuentaAtencion, $IdVisita, $FechaHoraVisita, $IdServicio, $Observaciones, $IdCama, $IdEmpleadoEnfermera, $IdUsuarioAuditoria, $IngresoValorizacion) { 
		$data = self::DB()->select("EXEC Enfermeria_VisitasAgregar ?,?,?,?,?,?,?,?,?", [$IdCuentaAtencion, $IdVisita, $FechaHoraVisita, $IdServicio, $Observaciones, $IdCama, $IdEmpleadoEnfermera, $IdUsuarioAuditoria, $IngresoValorizacion]); 
		return $data; 
	}

	public static function RecetasCPTconSinDespachoXcuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC RecetasCPTconSinDespachoXcuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function VisitantesModificar($IdVisitante, $IdDocIdentidad, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $NroDocumento, $IdTipoSexo, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC VisitantesModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdVisitante, $IdDocIdentidad, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $NroDocumento, $IdTipoSexo, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteListarCrecimientoPacientePendientesDet($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarCrecimientoPacientePendientesDet ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function RetornaOpcionesReporteQueTieneAcceso($lnIdUsuario) { 
		$data = self::DB()->select("EXEC RetornaOpcionesReporteQueTieneAcceso ?", [$lnIdUsuario]); 
		return $data; 
	}

	public static function FarmMovimientoVentasFiltrarFechasAlmacIdTipoServ($FechaInicio, $FechaFin, $TipoServicioHosp, $IdAlmacen) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasFiltrarFechasAlmacIdTipoServ ?,?,?,?", [$FechaInicio, $FechaFin, $TipoServicioHosp, $IdAlmacen]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleServiciosEliminar($IdComprobanteDetalleServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleServiciosEliminar ?,?", [$IdComprobanteDetalleServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarPorMedicoEnOtrosServicio($IdServicio, $IdMedico, $Fecha) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarPorMedicoEnOtrosServicio ?,?,?", [$IdServicio, $IdMedico, $Fecha]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosActualizaCantidadPrecioTotal($CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $MovNumero, $IdProducto) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosActualizaCantidadPrecioTotal ?,?,?,?,?", [$CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $MovNumero, $IdProducto]); 
		return $data; 
	}

	public static function his_pacienteXdocumentoNroHijo($NroDocumentoIdentidad, $idDocIdentidad, $NroHijo) { 
		$data = self::DB()->select("EXEC his_pacienteXdocumentoNroHijo ?,?,?", [$NroDocumentoIdentidad, $idDocIdentidad, $NroHijo]); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarSoloConPreciosEnParticular($IdPuntoCarga) { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarSoloConPreciosEnParticular ?", [$IdPuntoCarga]); 
		return $data; 
	}

	public static function TiposProcedenciaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposProcedenciaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ProgramacionMedicaEliminarPorMedicoYMes($IdMedico, $Mes, $Anio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaEliminarPorMedicoYMes ?,?,?,?", [$IdMedico, $Mes, $Anio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEpisodiosDetalleAgregar($idPaciente, $idEpisodio, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosDetalleAgregar ?,?,?,?", [$idPaciente, $idEpisodio, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactInsumosSubGrupoFarmacologicoModificar($IdGrupoFarmacologico, $Descripcion, $IdSubGrupoFarmacologico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactInsumosSubGrupoFarmacologicoModificar ?,?,?,?", [$IdGrupoFarmacologico, $Descripcion, $IdSubGrupoFarmacologico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function His_ExportaDAtosAlHISLote($IdMesElegido, $Anio) { 
		$data = self::DB()->select("EXEC His_ExportaDAtosAlHISLote ?,?", [$IdMesElegido, $Anio]); 
		return $data; 
	}

	public static function ParametrosSeleccionarIdServicioArchivoClinico() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarIdServicioArchivoClinico ", []); 
		return $data; 
	}

	public static function FactPuntosCargaSeleccionarPorIdPuntoCarga($IdPuntoCarga) { 
		$data = self::DB()->select("EXEC FactPuntosCargaSeleccionarPorIdPuntoCarga ?", [$IdPuntoCarga]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosPorIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosPorIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function CajaLoteCuadreModificar($IdLote, $Diferencia, $CuadreUsuario, $Calculado, $IdLoteCuadre, $IdTipoFormaPago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaLoteCuadreModificar ?,?,?,?,?,?,?", [$IdLote, $Diferencia, $CuadreUsuario, $Calculado, $IdLoteCuadre, $IdTipoFormaPago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function historiasnormasSeleccionarTodos() { 
		$data = self::DB()->select("EXEC historiasnormasSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospModificar($IdFinanciamientoCatalogo, $PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $SeUsaSinPrecio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospModificar ?,?,?,?,?,?,?", [$IdFinanciamientoCatalogo, $PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $SeUsaSinPrecio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoSeleccionarPorId($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoSeleccionarPorId ?", [$IdOrden]); 
		return $data; 
	}

	public static function OperacionesSuspendidasListar($idordenoperatoriamq, $IdProgramacionSala) { 
		$data = self::DB()->select("EXEC OperacionesSuspendidasListar ?,?", [$idordenoperatoriamq, $IdProgramacionSala]); 
		return $data; 
	}

	public static function DiagnosticosCategoriasSeleccionarPorId($IdCategoria) { 
		$data = self::DB()->select("EXEC DiagnosticosCategoriasSeleccionarPorId ?", [$IdCategoria]); 
		return $data; 
	}

	public static function CQx_EmpleadosSeleccionarPorId($IdEmpleado) { 
		$data = self::DB()->select("EXEC CQx_EmpleadosSeleccionarPorId ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function RecetasConSinDespachoXcuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC RecetasConSinDespachoXcuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function VisitantesEliminar($IdVisitante, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC VisitantesEliminar ?,?", [$IdVisitante, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanAtecionPacienteEliminaEjecucion($IdAtencion, $idPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanAtecionPacienteEliminaEjecucion ?,?", [$IdAtencion, $idPaciente]); 
		return $data; 
	}

	public static function CQxProgramacionRolesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CQxProgramacionRolesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmMovimientoVentasFiltraTipoServicioHosp($FechaInicio, $FechaFin, $idAlmacenOrigen) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasFiltraTipoServicioHosp ?,?,?", [$FechaInicio, $FechaFin, $idAlmacenOrigen]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleServiciosAgregar($IdFacturacionServicio, $EsPagoACuenta, $IdProducto, $SubTotalPagado, $Cantidad, $PrecioUnitario, $IdComprobantePago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleServiciosAgregar ?,?,?,?,?,?,?,?", [$IdFacturacionServicio, $EsPagoACuenta, $IdProducto, $SubTotalPagado, $Cantidad, $PrecioUnitario, $IdComprobantePago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarPorIdServicio($IdServicio) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarPorIdServicio ?", [$IdServicio]); 
		return $data; 
	}

	public static function AtenIntePlanDesarrolloPacienteSeleccionarPorId($IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesarrolloPacienteSeleccionarPorId ?,?", [$IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente]); 
		return $data; 
	}

	public static function his_pacienteXdocumento($NroDocumentoIdentidad, $idDocIdentidad) { 
		$data = self::DB()->select("EXEC his_pacienteXdocumento ?,?", [$NroDocumentoIdentidad, $idDocIdentidad]); 
		return $data; 
	}

	public static function FactCatalogoServiciosConPrecioMayor() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosConPrecioMayor ", []); 
		return $data; 
	}

	public static function TiposProcedenciaSeleccionarPorId($IdProcedencia) { 
		$data = self::DB()->select("EXEC TiposProcedenciaSeleccionarPorId ?", [$IdProcedencia]); 
		return $data; 
	}

	public static function ProgramacionMedicaEliminarPorId($IdProgramacion) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaEliminarPorId ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function AtencionesEmergenciaXidAtencion($lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaXidAtencion ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function FactInsumosSubGrupoFarmacologicoEliminar($IdGrupoFarmacologico, $IdSubGrupoFarmacologico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactInsumosSubGrupoFarmacologicoEliminar ?,?,?", [$IdGrupoFarmacologico, $IdSubGrupoFarmacologico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriaClinicasXidentificador($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC HistoriaClinicasXidentificador ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function ParametrosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmMovimientoModificarTotal($Total, $MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FarmMovimientoModificarTotal ?,?,?", [$Total, $MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaModificar($IdOrdenOperatoria, $IdMedico, $IdGravedad, $IdServicio, $FechaEstimadaQx, $Observacion, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaModificar ?,?,?,?,?,?,?,?,?", [$IdOrdenOperatoria, $IdMedico, $IdGravedad, $IdServicio, $FechaEstimadaQx, $Observacion, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaLoteCuadreEliminar($IdLoteCuadre, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaLoteCuadreEliminar ?,?", [$IdLoteCuadre, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasClinicasActualizaFmovimiento($idPaciente) { 
		$data = self::DB()->select("EXEC HistoriasClinicasActualizaFmovimiento ?", [$idPaciente]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospFiltraPorPuntoCargaTipoFinanciamiento($idPuntoCarga, $idTipoFinanciamiento, $idFiltroTipo, $Filtro, $TipoServicioOfrecido) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospFiltraPorPuntoCargaTipoFinanciamiento ?,?,?,?,?", [$idPuntoCarga, $idTipoFinanciamiento, $idFiltroTipo, $Filtro, $TipoServicioOfrecido]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoModificar($FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdOrden, $IdEstadoOrden, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdOrden, $IdEstadoOrden, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia]); 
		return $data; 
	}

	public static function pa_CQxCondicionIngresoURPADetAgregar($IdProgramacionSala, $IdCondicionIngresoURPA, $Valor, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC pa_CQxCondicionIngresoURPADetAgregar ?,?,?,?,?", [$IdProgramacionSala, $IdCondicionIngresoURPA, $Valor, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function DiagnosticosCategoriasSeleccionarPorGrupo($IdGrupo) { 
		$data = self::DB()->select("EXEC DiagnosticosCategoriasSeleccionarPorGrupo ?", [$IdGrupo]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaMQEliminar($IdOrdenOperatoriaMQ, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaMQEliminar ?,?", [$IdOrdenOperatoriaMQ, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosFormatosHistoriaClinicaSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC MovimientosFormatosHistoriaClinicaSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function RecetasConCabeceraYdetalleSoloCpt($IdReceta) { 
		$data = self::DB()->select("EXEC RecetasConCabeceraYdetalleSoloCpt ?", [$IdReceta]); 
		return $data; 
	}

	public static function TriajeEmergenciaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function AtenInteGenerarPlanDesarrollo($IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGenerarPlanDesarrollo ?,?,?,?,?", [$IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxProgramacionRolesSeleccionarPorProgramacion($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC CQxProgramacionRolesSeleccionarPorProgramacion ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FacDesagregaCuentasItemsXServHosp($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacDesagregaCuentasItemsXServHosp ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function AtenInteItemPlanSeleccionarPorId($IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanSeleccionarPorId ?", [$IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarPorId($IdProgramacion) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarPorId ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function AtenIntePlanDesarrolloPacienteModificar($IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente, $Evaluacion, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesarrolloPacienteModificar ?,?,?,?,?,?,?,?,?,?,?", [$IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente, $Evaluacion, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function GeneradorNroHistoriaClinicaXidTipoNumeracion($IdTipoNumeracion) { 
		$data = self::DB()->select("EXEC GeneradorNroHistoriaClinicaXidTipoNumeracion ?", [$IdTipoNumeracion]); 
		return $data; 
	}

	public static function HIS_ConsultarDiagnosticosOmitidosHIS($Anio, $Mes) { 
		$data = self::DB()->select("EXEC HIS_ConsultarDiagnosticosOmitidosHIS ?,?", [$Anio, $Mes]); 
		return $data; 
	}

	public static function TiposProcedenciaModificar($Descripcion, $IdProcedencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposProcedenciaModificar ?,?,?", [$Descripcion, $IdProcedencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaEliminar($IdProgramacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaEliminar ?,?", [$IdProgramacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEmergenciaSeleccionarPorId($IdAtencionEmergencia) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaSeleccionarPorId ?", [$IdAtencionEmergencia]); 
		return $data; 
	}

	public static function FactInsumosSubGrupoFarmacologicoAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactInsumosSubGrupoFarmacologicoAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriaClinicasSeleccionarXnrohistoria($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC HistoriaClinicasSeleccionarXnrohistoria ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function UPServiciosActualizar($UPScodigo, $UPSdescripcion) { 
		$data = self::DB()->select("EXEC UPServiciosActualizar ?,?", [$UPScodigo, $UPSdescripcion]); 
		return $data; 
	}

	public static function AtenInteItemPlanCrecimientoEliminar($IdItemPlanCrecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanCrecimientoEliminar ?,?", [$IdItemPlanCrecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasModificar($HoraSolicitud, $FechaSolicitud, $IdProducto, $IdProgramacion, $IdServicio, $HoraFin, $HoraInicio, $IdCita, $Fecha, $IdEstadoCita, $IdMedico, $IdEspecialidad, $IdAtencion, $IdPaciente, $EsCitaAdicional, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$HoraSolicitud, $FechaSolicitud, $IdProducto, $IdProgramacion, $IdServicio, $HoraFin, $HoraInicio, $IdCita, $Fecha, $IdEstadoCita, $IdMedico, $IdEspecialidad, $IdAtencion, $IdPaciente, $EsCitaAdicional, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaLoteCuadreAgregar($IdLote, $Diferencia, $CuadreUsuario, $Calculado, $IdTipoFormaPago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaLoteCuadreAgregar ?,?,?,?,?,?", [$IdLote, $Diferencia, $CuadreUsuario, $Calculado, $IdTipoFormaPago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospFiltraPorPuntoCarga($idPuntoCarga, $idFiltroTipo, $Filtro, $TipoServicioOfrecido) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospFiltraPorPuntoCarga ?,?,?,?", [$idPuntoCarga, $idFiltroTipo, $Filtro, $TipoServicioOfrecido]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxComponentesRecuperacionModificar($IdProgramacionSala, $IdComponentesRecPostAnestesica, $ValorIngreso, $ValorEgreso, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxComponentesRecuperacionModificar ?,?,?,?,?,?", [$IdProgramacionSala, $IdComponentesRecPostAnestesica, $ValorIngreso, $ValorEgreso, $idusuario, $estacion]); 
		return $data; 
	}

	public static function DiagnosticosCategoriasModificar($IdGrupo, $Descripcion, $Codigo, $IdCategoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosCategoriasModificar ?,?,?,?,?", [$IdGrupo, $Descripcion, $Codigo, $IdCategoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaMQAgregar($IdOrdenOperatoria, $IdPaciente, $IdMedico, $IdGravedad, $IdServicio, $Fecha, $Hora, $IdCama, $Programado, $FechaEstimadaQx, $Observacion, $NroOrdenOperatoriaMQ, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaMQAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdOrdenOperatoria, $IdPaciente, $IdMedico, $IdGravedad, $IdServicio, $Fecha, $Hora, $IdCama, $Programado, $FechaEstimadaQx, $Observacion, $NroOrdenOperatoriaMQ, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosFormatosHistoriaClinicaModificar($IdMovimiento, $IdPaciente, $FechaMovimiento, $IdMotivo, $Observacion, $IdServicioOrigen, $IdServicioDestino, $NroFolios, $IdEmpleadoArchivo, $IdEmpleadoTransporte, $IdEmpleadoRecepcion, $IdGrupoMovimiento, $IdAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MovimientosFormatosHistoriaClinicaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdMovimiento, $IdPaciente, $FechaMovimiento, $IdMotivo, $Observacion, $IdServicioOrigen, $IdServicioDestino, $NroFolios, $IdEmpleadoArchivo, $IdEmpleadoTransporte, $IdEmpleadoRecepcion, $IdGrupoMovimiento, $IdAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosXIdProducto($IdServiciosHospitalarios) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosXIdProducto ?", [$IdServiciosHospitalarios]); 
		return $data; 
	}

	public static function TiposTarifaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC TiposTarifaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function AtenInteGenerarPlanCrecimiento($IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGenerarPlanCrecimiento ?,?,?,?,?", [$IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TieneRolAdministrador($lnIdUsuario) { 
		$data = self::DB()->select("EXEC TieneRolAdministrador ?", [$lnIdUsuario]); 
		return $data; 
	}

	public static function SP_CQx_FiltrarPacienteXIdOrdenOperatoria($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC SP_CQx_FiltrarPacienteXIdOrdenOperatoria ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function AtenHospCensoSeleccionarPorId($IdRangoCensoHosp) { 
		$data = self::DB()->select("EXEC AtenHospCensoSeleccionarPorId ?", [$IdRangoCensoHosp]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarPorEspecialidad($idEspecialidad) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarPorEspecialidad ?", [$idEspecialidad]); 
		return $data; 
	}

	public static function AtenIntePlanDesarrolloPacienteModFechaProgramada($IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesarrolloPacienteModFechaProgramada ?,?,?,?", [$IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function GeneradorNroHistoriaClinicaSeleccionarPorId($IdNumerador) { 
		$data = self::DB()->select("EXEC GeneradorNroHistoriaClinicaSeleccionarPorId ?", [$IdNumerador]); 
		return $data; 
	}

	public static function farmMovimientoProgramasXpaciente($lnIdPaciente) { 
		$data = self::DB()->select("EXEC farmMovimientoProgramasXpaciente ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function TiposProcedenciaEliminar($IdProcedencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposProcedenciaEliminar ?,?", [$IdProcedencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaConTiempoPromedioAtencionNULL() { 
		$data = self::DB()->select("EXEC ProgramacionMedicaConTiempoPromedioAtencionNULL ", []); 
		return $data; 
	}

	public static function AtencionesEmergenciaSeleccionarIdPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaSeleccionarIdPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function CajaNroDocumentoEliminar($IdTipoComprobante, $IdCaja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoEliminar ?,?,?", [$IdTipoComprobante, $IdCaja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriaClinicaEsNueva($nroHistoriaClinica, $idTipoNumeracion) { 
		$data = self::DB()->select("EXEC HistoriaClinicaEsNueva ?,?", [$nroHistoriaClinica, $idTipoNumeracion]); 
		return $data; 
	}

	public static function his_tabetniaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC his_tabetniaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtenInteItemPlanCrecimientoAgregar($IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanCrecimientoAgregar ?,?,?", [$IdPlanAtencion, $NumeroSesion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasEliminar($IdCita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasEliminar ?,?", [$IdCita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteHcPreguntasPorGrupo($InIdAtenInteGrupo) { 
		$data = self::DB()->select("EXEC AtenInteHcPreguntasPorGrupo ?", [$InIdAtenInteGrupo]); 
		return $data; 
	}

	public static function CreaTemporalPacientesAdepurar() { 
		$data = self::DB()->select("EXEC CreaTemporalPacientesAdepurar ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospEliminarXtipoFinanciamientoIdProducto($IdtipoFinanciamiento, $IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospEliminarXtipoFinanciamientoIdProducto ?,?", [$IdtipoFinanciamiento, $IdProducto]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoFiltrado($lcFiltro) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoFiltrado ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxComponentesRecPostListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxComponentesRecPostListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function DiagnosticosCategoriasEliminar($IdCategoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosCategoriasEliminar ?,?", [$IdCategoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaMQModificar($IdOrdenOperatoriaMQ, $IdOrdenOperatoria, $IdPaciente, $IdMedico, $IdGravedad, $IdServicio, $Fecha, $Hora, $IdCama, $Programado, $FechaEstimadaQx, $Observacion, $NroOrdenOperatoriaMQ, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaMQModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdOrdenOperatoriaMQ, $IdOrdenOperatoria, $IdPaciente, $IdMedico, $IdGravedad, $IdServicio, $Fecha, $Hora, $IdCama, $Programado, $FechaEstimadaQx, $Observacion, $NroOrdenOperatoriaMQ, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxReporteOperatorioCabListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxReporteOperatorioCabListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FactCatalogoServiciosXIdCuentaAtencionIdFuenteFinanciamiento($IdCuentaAtencion, $IdFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosXIdCuentaAtencionIdFuenteFinanciamiento ?,?", [$IdCuentaAtencion, $IdFuenteFinanciamiento]); 
		return $data; 
	}

	public static function pa_CQxVerificacionCirugiaCabListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxVerificacionCirugiaCabListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function EnfermeriaDatosComboPorVisita($IdCuentaAtencion, $IdVisita) { 
		$data = self::DB()->select("EXEC EnfermeriaDatosComboPorVisita ?,?", [$IdCuentaAtencion, $IdVisita]); 
		return $data; 
	}

	public static function LabMovimientoEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveSiPagoConsultaMedicaEnCaja($IdAtencion, $MotivoSalidaHistoria) { 
		$data = self::DB()->select("EXEC DevuelveSiPagoConsultaMedicaEnCaja ?,?", [$IdAtencion, $MotivoSalidaHistoria]); 
		return $data; 
	}

	public static function AtenHospCensoModificar($IdRangoCensoHosp, $RangoInicial, $RangoFinal, $RGBRojo, $RGBVerde, $RGBAzul, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenHospCensoModificar ?,?,?,?,?,?,?", [$IdRangoCensoHosp, $RangoInicial, $RangoFinal, $RGBRojo, $RGBVerde, $RGBAzul, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConObtenerProgramacionMedica($IdServicio, $Fecha, $IdTurno) { 
		$data = self::DB()->select("EXEC RefConObtenerProgramacionMedica ?,?,?", [$IdServicio, $Fecha, $IdTurno]); 
		return $data; 
	}

	public static function AtenIntePlanDesarrolloPacienteEliminar($IdPlanDesarrolloPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesarrolloPacienteEliminar ?,?", [$IdPlanDesarrolloPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function GeneradorNroHistoriaClinicaModificar($IdTipoNumeracion, $IdNumerador, $NroHistoriaClinica, $Estado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC GeneradorNroHistoriaClinicaModificar ?,?,?,?,?", [$IdTipoNumeracion, $IdNumerador, $NroHistoriaClinica, $Estado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoProgramasSeleccionarPorId($movNumero, $movTipo) { 
		$data = self::DB()->select("EXEC farmMovimientoProgramasSeleccionarPorId ?,?", [$movNumero, $movTipo]); 
		return $data; 
	}

	public static function AtencionesProcedimientosModificar($NroOrden, $IdMedicoRealiza, $IdServicioRealiza, $IdDetalleProducto, $IdCuentaAtencion, $HoraRealizacion, $FechaRealizacion, $IdProcedimiento, $IdAtencionProcedimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesProcedimientosModificar ?,?,?,?,?,?,?,?,?,?", [$NroOrden, $IdMedicoRealiza, $IdServicioRealiza, $IdDetalleProducto, $IdCuentaAtencion, $HoraRealizacion, $FechaRealizacion, $IdProcedimiento, $IdAtencionProcedimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Sunasa_TramaProgramacionAsistencial($FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC Sunasa_TramaProgramacionAsistencial ?,?", [$FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function AtencionesEmergenciaModificar($IdTipoAgenteAGAN, $IdGrupoOcupacionalALAB, $IdPosicionLesionadoALAB, $IdUbicacionLesionado, $IdTipoTransporte, $IdTipoVehiculo, $IdClaseAccidente, $IdRelacionAgresorVictima, $IdSeguridad, $IdTipoEvento, $IdLugarEvento, $IdCausaExternaMorbilidad, $IdAtencion, $IdAtencionEmergencia, $comoLlego, $tipoAtencion, $idEstadoLlegada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdTipoAgenteAGAN, $IdGrupoOcupacionalALAB, $IdPosicionLesionadoALAB, $IdUbicacionLesionado, $IdTipoTransporte, $IdTipoVehiculo, $IdClaseAccidente, $IdRelacionAgresorVictima, $IdSeguridad, $IdTipoEvento, $IdLugarEvento, $IdCausaExternaMorbilidad, $IdAtencion, $IdAtencionEmergencia, $comoLlego, $tipoAtencion, $idEstadoLlegada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HisObtenerListaEstablecimientosMRPorEspecialidad($IdEspecialidad) { 
		$data = self::DB()->select("EXEC HisObtenerListaEstablecimientosMRPorEspecialidad ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function HIS_tabetniaSeleccionarPorId($codetni) { 
		$data = self::DB()->select("EXEC HIS_tabetniaSeleccionarPorId ?", [$codetni]); 
		return $data; 
	}

	public static function LabSeleccionaMedicos() { 
		$data = self::DB()->select("EXEC LabSeleccionaMedicos ", []); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosExonerados($idComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosExonerados ?", [$idComprobantePago]); 
		return $data; 
	}

	public static function AtenInteItemDesarrolloSeleccionarPorId($IdItemDesarrollo) { 
		$data = self::DB()->select("EXEC AtenInteItemDesarrolloSeleccionarPorId ?", [$IdItemDesarrollo]); 
		return $data; 
	}

	public static function CajaComprobantesPagoActualizaFechaCobranza($idComprobantePago, $Fecha) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoActualizaFechaCobranza ?,?", [$idComprobantePago, $Fecha]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospEliminar($IdFinanciamientoCatalogo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospEliminar ?,?", [$IdFinanciamientoCatalogo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoEliminarV3($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoEliminarV3 ?", [$IdOrden]); 
		return $data; 
	}

	public static function pa_CQxChequeoCirujanoAgregar($IdOOpMQ, $IdMedico, $Edad, $IdProgramacion, $IdDiagnostico, $IdUsuario, $Estacion, $IdS) { 
		$data = self::DB()->select("EXEC pa_CQxChequeoCirujanoAgregar ?,?,?,?,?,?,?,?", [$IdOOpMQ, $IdMedico, $Edad, $IdProgramacion, $IdDiagnostico, $IdUsuario, $Estacion, $IdS]); 
		return $data; 
	}

	public static function DiagnosticosCategoriasAgregar($IdGrupo, $Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosCategoriasAgregar ?,?,?,?", [$IdGrupo, $Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SeleccionaServiciosDebb($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC SeleccionaServiciosDebb ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function ProgramaControlReporteFPP($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC ProgramaControlReporteFPP ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function DevuelveEstadoActualDePreventa($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEstadoActualDePreventa ?", [$Filtro]); 
		return $data; 
	}

	public static function Enfermeria_VisitasEliminar($IdCuentaAtencion, $IdVisita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_VisitasEliminar ?,?,?", [$IdCuentaAtencion, $IdVisita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesItemsSeleccionarGruposPorUsuario($lIdUsuario) { 
		$data = self::DB()->select("EXEC RolesItemsSeleccionarGruposPorUsuario ?", [$lIdUsuario]); 
		return $data; 
	}

	public static function FactOrdenServicioPorFechasYTipoFinanciamiento($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPorFechasYTipoFinanciamiento ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function AtenHospCensoEliminar($IdRangoCensoHosp, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenHospCensoEliminar ?,?", [$IdRangoCensoHosp, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarXidentificador($IdProgramacion) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarXidentificador ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function AtenIntePlanDesarrolloPacienteAgregar($IdPlanIntegralPaciente, $Evaluacion, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesarrolloPacienteAgregar ?,?,?,?,?,?,?,?,?,?", [$IdPlanIntegralPaciente, $Evaluacion, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function GeneradorNroHistoriaClinicaEliminar($IdNumerador, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC GeneradorNroHistoriaClinicaEliminar ?,?", [$IdNumerador, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoProgramasSeleccionarPorFechas($FechaInicio, $FechaFin, $idAlmacen) { 
		$data = self::DB()->select("EXEC FarmMovimientoProgramasSeleccionarPorFechas ?,?,?", [$FechaInicio, $FechaFin, $idAlmacen]); 
		return $data; 
	}

	public static function AtencionesProcedimientosEliminar($IdAtencionProcedimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesProcedimientosEliminar ?,?", [$IdAtencionProcedimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosXidEmpleado($lIdEmpleado) { 
		$data = self::DB()->select("EXEC ServiciosXidEmpleado ?", [$lIdEmpleado]); 
		return $data; 
	}

	public static function AtencionesEmergenciaEliminarXidAtencion($lIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaEliminarXidAtencion ?", [$lIdAtencion]); 
		return $data; 
	}

	public static function AtenIntePlantillaItemPlanEliminar($IdPlantillaItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlantillaItemPlanEliminar ?,?", [$IdPlantillaItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HisLotesXEstablecimientos($idestablecimiento) { 
		$data = self::DB()->select("EXEC HisLotesXEstablecimientos ?", [$idestablecimiento]); 
		return $data; 
	}

	public static function HIS_tabetniaModificar($codetni, $desetni, $codgen, $etnias, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_tabetniaModificar ?,?,?,?,?", [$codetni, $desetni, $codgen, $etnias, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaModificar($NroFolios, $IdServicioDestino, $IdServicioOrigen, $Observacion, $IdMotivo, $FechaMovimiento, $IdPaciente, $IdMovimiento, $IdEmpleadoRecepcion, $IdEmpleadoTransporte, $IdEmpleadoArchivo, $IdGrupoMovimiento, $IdUsuarioAuditoria, $idAtencion) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$NroFolios, $IdServicioDestino, $IdServicioOrigen, $Observacion, $IdMotivo, $FechaMovimiento, $IdPaciente, $IdMovimiento, $IdEmpleadoRecepcion, $IdEmpleadoTransporte, $IdEmpleadoArchivo, $IdGrupoMovimiento, $IdUsuarioAuditoria, $idAtencion]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosExoneracionesEnBoleta($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosExoneracionesEnBoleta ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function AtenInteItemDesarrolloModificar($IdItemDesarrollo, $ItemDesarrollo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemDesarrolloModificar ?,?,?", [$IdItemDesarrollo, $ItemDesarrollo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ListaHistoriasParaPasivo($IdEstadoArchivo) { 
		$data = self::DB()->select("EXEC ListaHistoriasParaPasivo ?", [$IdEstadoArchivo]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospAgregar($PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $SeUsaSinPrecio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospAgregar ?,?,?,?,?,?", [$PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $SeUsaSinPrecio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoEliminarV2($IdAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoEliminarV2 ?", [$IdAtencion]); 
		return $data; 
	}

	public static function pa_CQxChequeoCirujanoActualizar($Id, $IdOMP, $IdProgramacion, $si, $no, $No_Aplica) { 
		$data = self::DB()->select("EXEC pa_CQxChequeoCirujanoActualizar ?,?,?,?,?,?", [$Id, $IdOMP, $IdProgramacion, $si, $no, $No_Aplica]); 
		return $data; 
	}

	public static function TodosEmpleadosDeLab() { 
		$data = self::DB()->select("EXEC TodosEmpleadosDeLab ", []); 
		return $data; 
	}

	public static function PerinatalCatalogoCptAutomaticosXidModulo($idModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCptAutomaticosXidModulo ?", [$idModulo]); 
		return $data; 
	}

	public static function pa_CQxObtenerConsentimientos($sparam) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerConsentimientos ?", [$sparam]); 
		return $data; 
	}

	public static function ProgramaControlMaternoConsultarTotalControles($Controles) { 
		$data = self::DB()->select("EXEC ProgramaControlMaternoConsultarTotalControles ?", [$Controles]); 
		return $data; 
	}

	public static function DevuelveEstadoActualDelMovimiento($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEstadoActualDelMovimiento ?", [$Filtro]); 
		return $data; 
	}

	public static function Enfermeria_VariablesEliminar($IdCuentaAtencion, $IdVisita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_VariablesEliminar ?,?,?", [$IdCuentaAtencion, $IdVisita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesItemsModificar($Consultar, $Eliminar, $Modificar, $Agregar, $IdRol, $IdListItem, $IdRolItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesItemsModificar ?,?,?,?,?,?,?,?", [$Consultar, $Eliminar, $Modificar, $Agregar, $IdRol, $IdListItem, $IdRolItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PruebaTieneResultadoItems($Codigo, $IdOrden) { 
		$data = self::DB()->select("EXEC PruebaTieneResultadoItems ?,?", [$Codigo, $IdOrden]); 
		return $data; 
	}

	public static function AtenHospCensoAgregar($IdRangoCensoHosp, $RangoInicial, $RangoFinal, $RGBRojo, $RGBVerde, $RGBAzul, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenHospCensoAgregar ?,?,?,?,?,?,?", [$IdRangoCensoHosp, $RangoInicial, $RangoFinal, $RGBRojo, $RGBVerde, $RGBAzul, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConCitasWebSeleccionarPorIdCitaBloqueada($IdCitaBloqueada) { 
		$data = self::DB()->select("EXEC RefConCitasWebSeleccionarPorIdCitaBloqueada ?", [$IdCitaBloqueada]); 
		return $data; 
	}

	public static function RevertirAprobacion_CCQxProgramacionSala($id) { 
		$data = self::DB()->select("EXEC RevertirAprobacion_CCQxProgramacionSala ?", [$id]); 
		return $data; 
	}

	public static function GeneradorNroHistoriaClinicaAgregar($IdTipoNumeracion, $NroHistoriaClinica, $Estado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC GeneradorNroHistoriaClinicaAgregar ?,?,?,?", [$IdTipoNumeracion, $NroHistoriaClinica, $Estado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoProgramasModificar($movNumero, $movTipo, $idCoordinador, $idPrescriptor, $idDiagnostico, $idPaciente, $idComponente, $idSubComponente, $FechaHoraPrescribe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoProgramasModificar ?,?,?,?,?,?,?,?,?,?", [$movNumero, $movTipo, $idCoordinador, $idPrescriptor, $idDiagnostico, $idPaciente, $idComponente, $idSubComponente, $FechaHoraPrescribe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesProcedimientosAgregar($NroOrden, $IdMedicoRealiza, $IdServicioRealiza, $IdDetalleProducto, $IdCuentaAtencion, $HoraRealizacion, $FechaRealizacion, $IdProcedimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesProcedimientosAgregar ?,?,?,?,?,?,?,?,?", [$NroOrden, $IdMedicoRealiza, $IdServicioRealiza, $IdDetalleProducto, $IdCuentaAtencion, $HoraRealizacion, $FechaRealizacion, $IdProcedimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function VisitantesAgregar($IdDocIdentidad, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $NroDocumento, $IdTipoSexo, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC VisitantesAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdDocIdentidad, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $NroDocumento, $IdTipoSexo, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEmergenciaEliminar($IdAtencionEmergencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaEliminar ?,?", [$IdAtencionEmergencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlantillaItemPlanAgregar($IdAtenInteGrupo, $IdAtenInteItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlantillaItemPlanAgregar ?,?,?", [$IdAtenInteGrupo, $IdAtenInteItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTSeleccionarPorId($IdOrdenOperatoriaCPT) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTSeleccionarPorId ?", [$IdOrdenOperatoriaCPT]); 
		return $data; 
	}

	public static function HIS_tabetniaFiltrarTodos() { 
		$data = self::DB()->select("EXEC HIS_tabetniaFiltrarTodos ", []); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function CitasAgregar($HoraSolicitud, $FechaSolicitud, $IdProducto, $IdProgramacion, $IdServicio, $HoraFin, $HoraInicio, $Fecha, $IdEstadoCita, $IdMedico, $IdEspecialidad, $IdAtencion, $IdPaciente, $EsCitaAdicional, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$HoraSolicitud, $FechaSolicitud, $IdProducto, $IdProgramacion, $IdServicio, $HoraFin, $HoraInicio, $Fecha, $IdEstadoCita, $IdMedico, $IdEspecialidad, $IdAtencion, $IdPaciente, $EsCitaAdicional, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemDesarrolloEliminar($IdItemDesarrollo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemDesarrolloEliminar ?,?", [$IdItemDesarrollo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function atencionesSeleccionarXIdCuentaAtencion($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC atencionesSeleccionarXIdCuentaAtencion ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospActualizaSeUsaSinPrecio() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospActualizaSeUsaSinPrecio ", []); 
		return $data; 
	}

	public static function HistoriasClinicasSegunFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC HistoriasClinicasSegunFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxAccionesEnfermeriaURPADetModificar($IdProgramacionSala, $IdAccionesEnfermeria, $valor, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxAccionesEnfermeriaURPADetModificar ?,?,?,?,?", [$IdProgramacionSala, $IdAccionesEnfermeria, $valor, $idusuario, $estacion]); 
		return $data; 
	}

	public static function UsuariosRolesXidEmpleadoEsDeFarmacia($ml_idUsuario) { 
		$data = self::DB()->select("EXEC UsuariosRolesXidEmpleadoEsDeFarmacia ?", [$ml_idUsuario]); 
		return $data; 
	}

	public static function PerinatalCatalogoCptAutomaticosSeleccionarporIdModulo($IdModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCptAutomaticosSeleccionarporIdModulo ?", [$IdModulo]); 
		return $data; 
	}

	public static function LabItemsEliminar($idItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsEliminar ?,?", [$idItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function OpcsSeleccionarPorCPT($codigoCpt) { 
		$data = self::DB()->select("EXEC OpcsSeleccionarPorCPT ?", [$codigoCpt]); 
		return $data; 
	}

	public static function DevuelveEstadoActualDelInventario($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEstadoActualDelInventario ?", [$Filtro]); 
		return $data; 
	}

	public static function DiagnosticosEliminarValidar($IdDiagnostico) { 
		$data = self::DB()->select("EXEC DiagnosticosEliminarValidar ?", [$IdDiagnostico]); 
		return $data; 
	}

	public static function RolesItemsEliminarXidRol($lIdRol) { 
		$data = self::DB()->select("EXEC RolesItemsEliminarXidRol ?", [$lIdRol]); 
		return $data; 
	}

	public static function HIS_LotesConsultarRegistroFiltroAtenciones($Anio, $IdMes, $IdEstablecimiento, $NombreLote) { 
		$data = self::DB()->select("EXEC HIS_LotesConsultarRegistroFiltroAtenciones ?,?,?,?", [$Anio, $IdMes, $IdEstablecimiento, $NombreLote]); 
		return $data; 
	}

	public static function PerinatalAtencionCred1SeleccionarTodoPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCred1SeleccionarTodoPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function ReembolsosAnular($IdFactReembolso) { 
		$data = self::DB()->select("EXEC ReembolsosAnular ?", [$IdFactReembolso]); 
		return $data; 
	}

	public static function AtencionesFiltraTransferenciasPorIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesFiltraTransferenciasPorIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function GeneradorNroHistoriaClinicaActualizarNroHistoriaClinica($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC GeneradorNroHistoriaClinicaActualizarNroHistoriaClinica ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function FarmMovimientoProgramasFarmAlmacenSeleccionarMovNumeroNULL() { 
		$data = self::DB()->select("EXEC FarmMovimientoProgramasFarmAlmacenSeleccionarMovNumeroNULL ", []); 
		return $data; 
	}

	public static function TiposIdiomasSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposIdiomasSeleccionarTodos ", []); 
		return $data; 
	}

	public static function TriajeEmergenciaAgregar($IdPaciente, $IdMotivoAtencionEmergencia, $IdMedicoTriaje, $IdMedicoTopico, $IdServicio, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdPaciente, $IdMotivoAtencionEmergencia, $IdMedicoTriaje, $IdMedicoTopico, $IdServicio, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEmergenciaAgregar($IdTipoAgenteAGAN, $IdGrupoOcupacionalALAB, $IdPosicionLesionadoALAB, $IdUbicacionLesionado, $IdTipoTransporte, $IdTipoVehiculo, $IdClaseAccidente, $IdRelacionAgresorVictima, $IdSeguridad, $IdTipoEvento, $IdLugarEvento, $IdCausaExternaMorbilidad, $IdAtencion, $comoLlego, $tipoAtencion, $idEstadoLlegada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdTipoAgenteAGAN, $IdGrupoOcupacionalALAB, $IdPosicionLesionadoALAB, $IdUbicacionLesionado, $IdTipoTransporte, $IdTipoVehiculo, $IdClaseAccidente, $IdRelacionAgresorVictima, $IdSeguridad, $IdTipoEvento, $IdLugarEvento, $IdCausaExternaMorbilidad, $IdAtencion, $comoLlego, $tipoAtencion, $idEstadoLlegada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LogueaUsuario($loginEstado, $loginPC, $IdEmpleado) { 
		$data = self::DB()->select("EXEC LogueaUsuario ?,?,?", [$loginEstado, $loginPC, $IdEmpleado]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTModificar($IdOrdenOperatoriaCPT, $IdOrdenOperatoria, $IdProducto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTModificar ?,?,?,?,?,?,?,?", [$IdOrdenOperatoriaCPT, $IdOrdenOperatoria, $IdProducto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_tabetniaEliminar($codetni, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_tabetniaEliminar ?,?", [$codetni, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaPorFiltro($sfechaMovimiento, $lIdServiciodestino, $lnIdPacienteSolo) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaPorFiltro ?,?,?", [$sfechaMovimiento, $lIdServiciodestino, $lnIdPacienteSolo]); 
		return $data; 
	}

	public static function CitasActualizarConIdAtencion($idAtencion, $IdCita) { 
		$data = self::DB()->select("EXEC CitasActualizarConIdAtencion ?,?", [$idAtencion, $IdCita]); 
		return $data; 
	}

	public static function AtenInteItemDesarrolloAgregar($ItemDesarrollo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemDesarrolloAgregar ?,?", [$ItemDesarrollo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FuentesFinanciamientoTarifasSoloTarifa() { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoTarifasSoloTarifa ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospActualizarInformacionPorIdTipoFinanciamientoIdProductoSIS($IdProducto, $IdTipoFinanciamiento, $PrecioUnitario) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospActualizarInformacionPorIdTipoFinanciamientoIdProductoSIS ?,?,?", [$IdProducto, $IdTipoFinanciamiento, $PrecioUnitario]); 
		return $data; 
	}

	public static function PartidasPresupuestalesFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC PartidasPresupuestalesFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxAccionesEnfermeriaURPADetListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxAccionesEnfermeriaURPADetListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function UsuariosRolesSeleccionarPorId($IdUsuarioRol) { 
		$data = self::DB()->select("EXEC UsuariosRolesSeleccionarPorId ?", [$IdUsuarioRol]); 
		return $data; 
	}

	public static function ValidarReglasItem($cod) { 
		$data = self::DB()->select("EXEC ValidarReglasItem ?", [$cod]); 
		return $data; 
	}

	public static function LabItemsGruposSeleccionarPorId($idItemGrupo) { 
		$data = self::DB()->select("EXEC LabItemsGruposSeleccionarPorId ?", [$idItemGrupo]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaSeleccionarPorIdentificador($IdMovimiento) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaSeleccionarPorIdentificador ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function DevuelveEstadoActualDeLaboratorio($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEstadoActualDeLaboratorio ?", [$Filtro]); 
		return $data; 
	}

	public static function Cqx_ExamenFisicoDetListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC Cqx_ExamenFisicoDetListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function RolesItemsEliminar($IdRolItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesItemsEliminar ?,?", [$IdRolItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HGJ_SP_CamasSeleccionarDisponibilidadPorServicioUbicacionActualHospitalizacion($tipoConsulta, $idServicio) { 
		$data = self::DB()->select("EXEC HGJ_SP_CamasSeleccionarDisponibilidadPorServicioUbicacionActualHospitalizacion ?,?", [$tipoConsulta, $idServicio]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoSeleccionarPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoSeleccionarPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function PerinatalAtencionCred1SeleccionarPorId($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCred1SeleccionarPorId ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function ReembolsoDetalleSeleccionaPorIdComprobantePagoIdCuenta($IdComprobantePago, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC ReembolsoDetalleSeleccionaPorIdComprobantePagoIdCuenta ?,?", [$IdComprobantePago, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function AtencionesFiltraDiagnosticosPorIdAtencion($idAtencion, $idTipoServicio) { 
		$data = self::DB()->select("EXEC AtencionesFiltraDiagnosticosPorIdAtencion ?,?", [$idAtencion, $idTipoServicio]); 
		return $data; 
	}

	public static function generadorNroHistoriaClinicaActualizaNroHistoria($lnNroHistoriaClinica) { 
		$data = self::DB()->select("EXEC generadorNroHistoriaClinicaActualizaNroHistoria ?", [$lnNroHistoriaClinica]); 
		return $data; 
	}

	public static function farmMovimientoProgramasEliminar($movNumero, $movTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoProgramasEliminar ?,?,?", [$movNumero, $movTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosCargosEliminar($IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosCargosEliminar ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function Cqx_LabFacturacionServicioDespachoFiltraPorIdOrdenIdPuntoCarga($IdPaciente) { 
		$data = self::DB()->select("EXEC Cqx_LabFacturacionServicioDespachoFiltraPorIdOrdenIdPuntoCarga ?", [$IdPaciente]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosXidCuentaAtencion($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosXidCuentaAtencion ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function LlenaDataComboTipoSalidaBienSegunAlmacen($idAlmacen) { 
		$data = self::DB()->select("EXEC LlenaDataComboTipoSalidaBienSegunAlmacen ?", [$idAlmacen]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTMod($IdOrdenOperatoria, $IdProducto, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTMod ?,?,?,?,?", [$IdOrdenOperatoria, $IdProducto, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_tabetniaAgregar($desetni, $codgen, $etnias, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_tabetniaAgregar ?,?,?,?", [$desetni, $codgen, $etnias, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaEsUltimoMovimiento($IdPaciente, $IdMovimiento) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaEsUltimoMovimiento ?,?", [$IdPaciente, $IdMovimiento]); 
		return $data; 
	}

	public static function CitasActualizarCitaPagadaDEBB($IdAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasActualizarCitaPagadaDEBB ?,?", [$IdAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosSeleccionarComparadorFechas() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarComparadorFechas ", []); 
		return $data; 
	}

	public static function AtencionesEpisodiosDetalleEliminaNull() { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosDetalleEliminaNull ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospActualizarInformacionPorIdTipoFinanciamientoIdProducto($IdProducto, $IdTipoFinanciamiento, $PrecioUnitario) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospActualizarInformacionPorIdTipoFinanciamientoIdProducto ?,?,?", [$IdProducto, $IdTipoFinanciamiento, $PrecioUnitario]); 
		return $data; 
	}

	public static function PartidasPresupuestalesSeleccionarPorId($IdPartidaPresupuestal) { 
		$data = self::DB()->select("EXEC PartidasPresupuestalesSeleccionarPorId ?", [$IdPartidaPresupuestal]); 
		return $data; 
	}

	public static function pa_CQxAccionesEnfermeriaURPADetEliminar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxAccionesEnfermeriaURPADetEliminar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function UsuariosRolesSeleccionarPorEmpleados($IdEmpleado) { 
		$data = self::DB()->select("EXEC UsuariosRolesSeleccionarPorEmpleados ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function ValidarReglasGrupoItem($cod) { 
		$data = self::DB()->select("EXEC ValidarReglasGrupoItem ?", [$cod]); 
		return $data; 
	}

	public static function LabItemsGruposModificar($idItemGrupo, $Grupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsGruposModificar ?,?,?", [$idItemGrupo, $Grupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriasClinicasParaDevolver($idServicioDestino, $FechaMovimiento, $IdUsuario) { 
		$data = self::DB()->select("EXEC MovimientosHistoriasClinicasParaDevolver ?,?,?", [$idServicioDestino, $FechaMovimiento, $IdUsuario]); 
		return $data; 
	}

	public static function DevuelveEstadoActualDeImagen($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEstadoActualDeImagen ?", [$Filtro]); 
		return $data; 
	}

	public static function Cq_EPreAnestesicaListarReporte($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC Cq_EPreAnestesicaListarReporte ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function RolesItemSeleccionarPermisosPorIdEmpleadoYIdListItem($IdEmpleado, $IdListItem) { 
		$data = self::DB()->select("EXEC RolesItemSeleccionarPermisosPorIdEmpleadoYIdListItem ?,?", [$IdEmpleado, $IdListItem]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoXcuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoXcuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function PerinatalAtencionCred1Modificar($idPerinatalAtencion, $idModulo, $EstimulacionTemprana, $AlimentacionComplementaria, $LactanciaMaterna, $PersonalSalud, $DemandaIndividual, $MujerEdadReproductiva, $MujerGestante, $idAtencion, $LactanciaMaternaComp, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCred1Modificar ?,?,?,?,?,?,?,?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $EstimulacionTemprana, $AlimentacionComplementaria, $LactanciaMaterna, $PersonalSalud, $DemandaIndividual, $MujerEdadReproductiva, $MujerGestante, $idAtencion, $LactanciaMaternaComp, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReembolsoDetalleSeleccionaPorIdComprobantePago($lnIdComprobantePago) { 
		$data = self::DB()->select("EXEC ReembolsoDetalleSeleccionaPorIdComprobantePago ?", [$lnIdComprobantePago]); 
		return $data; 
	}

	public static function FactPreventaSeleccionarPorId($idFactPreventa) { 
		$data = self::DB()->select("EXEC FactPreventaSeleccionarPorId ?", [$idFactPreventa]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaImpHISxUPS($ups) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaImpHISxUPS ?", [$ups]); 
		return $data; 
	}

	public static function farmMovimientoProgramasAgregar($movNumero, $movTipo, $idCoordinador, $idPrescriptor, $idDiagnostico, $idPaciente, $idComponente, $idSubComponente, $FechaHoraPrescribe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoProgramasAgregar ?,?,?,?,?,?,?,?,?,?", [$movNumero, $movTipo, $idCoordinador, $idPrescriptor, $idDiagnostico, $idPaciente, $idComponente, $idSubComponente, $FechaHoraPrescribe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosCargosAgregar($IdTipoCargo, $IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosCargosAgregar ?,?", [$IdTipoCargo, $IdEmpleado]); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarPorId($IdDiagnostico) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarPorId ?", [$IdDiagnostico]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosXidAtencion($lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosXidAtencion ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function CQxCorrelativoAgregar($Descripcion, $IdS, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC CQxCorrelativoAgregar ?,?,?,?", [$Descripcion, $IdS, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTEliminar($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTEliminar ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function HIS_situacioSeleccionarTodos() { 
		$data = self::DB()->select("EXEC HIS_situacioSeleccionarTodos ", []); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaEliminarMovIdPaciente($IdMovimiento, $idPaciente) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaEliminarMovIdPaciente ?,?", [$IdMovimiento, $idPaciente]); 
		return $data; 
	}

	public static function CitasActualizarCitaPagada($IdAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasActualizarCitaPagada ?,?", [$IdAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosSeleccionarCadenaConexionSSES() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarCadenaConexionSSES ", []); 
		return $data; 
	}

	public static function atencionesDatosAdicionalesXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC atencionesDatosAdicionalesXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxAntecedenteHabitosDetAgregar($IdAntecedenteHabitos, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAntecedenteHabitosDetAgregar ?,?,?,?,?,?,?", [$IdAntecedenteHabitos, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PartidasPresupuestalesModificar($Descripcion, $Codigo, $IdPartidaPresupuestal, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PartidasPresupuestalesModificar ?,?,?,?", [$Descripcion, $Codigo, $IdPartidaPresupuestal, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxAccionesEnfermeriaURPADetAgregar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxAccionesEnfermeriaURPADetAgregar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function ServiciosXEspecialidadYtipoServicio($IdEspecialidad, $IdTipoServicio) { 
		$data = self::DB()->select("EXEC ServiciosXEspecialidadYtipoServicio ?,?", [$IdEspecialidad, $IdTipoServicio]); 
		return $data; 
	}

	public static function ValidarReglasExamen($cod) { 
		$data = self::DB()->select("EXEC ValidarReglasExamen ?", [$cod]); 
		return $data; 
	}

	public static function LabItemsGruposEliminar($idItemGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsGruposEliminar ?,?", [$idItemGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriasClinicasDetallePorIdPaciente($idPaciente) { 
		$data = self::DB()->select("EXEC MovimientosHistoriasClinicasDetallePorIdPaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function DevuelveEstadoActualDeFacturacion($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEstadoActualDeFacturacion ?", [$Filtro]); 
		return $data; 
	}

	public static function Cq_EPreAnestesicaListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC Cq_EPreAnestesicaListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function RolesItemsAgregar($Consultar, $Eliminar, $Modificar, $Agregar, $IdRol, $IdListItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesItemsAgregar ?,?,?,?,?,?,?", [$Consultar, $Eliminar, $Modificar, $Agregar, $IdRol, $IdListItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HGJ_SP_REPORTE_CUENTA_SIN_CODIGO_PRESTACION() { 
		$data = self::DB()->select("EXEC HGJ_SP_REPORTE_CUENTA_SIN_CODIGO_PRESTACION ", []); 
		return $data; 
	}

	public static function ReembolsoDetalleItemSeleccionarPorIdCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC ReembolsoDetalleItemSeleccionarPorIdCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function PerinatalAtencionCred1Eliminar($idPerinatalAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCred1Eliminar ?,?", [$idPerinatalAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubSeccionXidSeccion($lIdSeccion) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubSeccionXidSeccion ?", [$lIdSeccion]); 
		return $data; 
	}

	public static function FactPreventaModificar($idFactPreventa, $idServicio, $idTipoFinanciamiento, $Total, $fechaCreacion, $idUsuario, $idEstadoPreventa, $idAtencion, $idOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPreventaModificar ?,?,?,?,?,?,?,?,?,?", [$idFactPreventa, $idServicio, $idTipoFinanciamiento, $Total, $fechaCreacion, $idUsuario, $idEstadoPreventa, $idAtencion, $idOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFuaElimXatencion($idCorrelativo, $idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFuaElimXatencion ?,?", [$idCorrelativo, $idAtencion]); 
		return $data; 
	}

	public static function farmMovimientoVentasAgregar($movNumero, $movTipo, $tipoVenta, $idPreVenta, $idTipoFinanciamiento, $idPrescriptor, $idTipoReceta, $idDiagnostico, $idCuentaAtencion, $IdServicioPaciente, $idFuenteFinanciamiento, $idPaciente, $FechaHoraPrescribe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$movNumero, $movTipo, $tipoVenta, $idPreVenta, $idTipoFinanciamiento, $idPrescriptor, $idTipoReceta, $idDiagnostico, $idCuentaAtencion, $IdServicioPaciente, $idFuenteFinanciamiento, $idPaciente, $FechaHoraPrescribe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoEliminar($IdOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoEliminar ?,?", [$IdOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarPorCodigoCIE2004($CodigoCIE2004, $lbSoloMuestraDxGalenHos) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarPorCodigoCIE2004 ?,?", [$CodigoCIE2004, $lbSoloMuestraDxGalenHos]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionPorIdAtencionDiagnosticoLab($IdDiagnostico, $IdAtencion, $labConfHIS) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionPorIdAtencionDiagnosticoLab ?,?,?", [$IdDiagnostico, $IdAtencion, $labConfHIS]); 
		return $data; 
	}

	public static function CajaTiposComprobanteFarmacia($IdTipoComprobante, $IdCaja) { 
		$data = self::DB()->select("EXEC CajaTiposComprobanteFarmacia ?,?", [$IdTipoComprobante, $IdCaja]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCPTAgregar($IdOrdenOperatoria, $IdProducto, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCPTAgregar ?,?,?,?,?", [$IdOrdenOperatoria, $IdProducto, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function His_situacioSeleccionarPorValores($Valores) { 
		$data = self::DB()->select("EXEC His_situacioSeleccionarPorValores ?", [$Valores]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasActualizaDatosXpaciente($HoraInicio, $FechaIngreso, $IdMedicoIngreso, $IdServicioIngreso, $IdAtencion) { 
		$data = self::DB()->select("EXEC CitasActualizaDatosXpaciente ?,?,?,?,?", [$HoraInicio, $FechaIngreso, $IdMedicoIngreso, $IdServicioIngreso, $IdAtencion]); 
		return $data; 
	}

	public static function ParametrosSeleccionarCadenaConexionShape() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarCadenaConexionShape ", []); 
		return $data; 
	}

	public static function farmMovimientoDetalleSeleccionarPorMovNumeroTipo($movNumero, $movTipo) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleSeleccionarPorMovNumeroTipo ?,?", [$movNumero, $movTipo]); 
		return $data; 
	}

	public static function CuposProgramadosPorMedicosPorFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC CuposProgramadosPorMedicosPorFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function PartidasPresupuestalesEliminar($IdPartidaPresupuestal, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PartidasPresupuestalesEliminar ?,?", [$IdPartidaPresupuestal, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxIndicacionAltaDetSeleccionarPorIdCab($IdIndicacionAltaCab) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaDetSeleccionarPorIdCab ?", [$IdIndicacionAltaCab]); 
		return $data; 
	}

	public static function ServiciosXcodigoServicio($codigo, $IdServicio) { 
		$data = self::DB()->select("EXEC ServiciosXcodigoServicio ?,?", [$codigo, $IdServicio]); 
		return $data; 
	}

	public static function Sunasa_TramaPresSaludEmergencia($FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC Sunasa_TramaPresSaludEmergencia ?,?", [$FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function LabItemsGruposAgregar($idItemGrupo, $Grupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsGruposAgregar ?,?,?", [$idItemGrupo, $Grupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RepDesagregaCuentasItemsXreembolsoServicio($IdCuentaAtencion, $IdFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC RepDesagregaCuentasItemsXreembolsoServicio ?,?", [$IdCuentaAtencion, $IdFuenteFinanciamiento]); 
		return $data; 
	}

	public static function DevuelveEstadoActualDeEstadoCuenta($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEstadoActualDeEstadoCuenta ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxOperacionesSuspendidasleccionarPorId($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC CQxOperacionesSuspendidasleccionarPorId ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function HistoriaUltimoMovimiento($IdPaciente) { 
		$data = self::DB()->select("EXEC HistoriaUltimoMovimiento ?", [$IdPaciente]); 
		return $data; 
	}

	public static function RecienNacidosVivosHospitalizadosSeleccionarPorAnioYMes($Anio, $Mes, $Departamento) { 
		$data = self::DB()->select("EXEC RecienNacidosVivosHospitalizadosSeleccionarPorAnioYMes ?,?,?", [$Anio, $Mes, $Departamento]); 
		return $data; 
	}

	public static function PerinatalAtencionCred1Agregar($idPerinatalAtencion, $idModulo, $EstimulacionTemprana, $AlimentacionComplementaria, $LactanciaMaterna, $PersonalSalud, $DemandaIndividual, $MujerEdadReproductiva, $MujerGestante, $idAtencion, $LactanciaMaternaComp, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCred1Agregar ?,?,?,?,?,?,?,?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $EstimulacionTemprana, $AlimentacionComplementaria, $LactanciaMaterna, $PersonalSalud, $DemandaIndividual, $MujerEdadReproductiva, $MujerGestante, $idAtencion, $LactanciaMaternaComp, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubSeccionSeleccionarPorId($IdServicioSubSeccion) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubSeccionSeleccionarPorId ?", [$IdServicioSubSeccion]); 
		return $data; 
	}

	public static function HIS_DetalleSeleccionarPorId($IdHisDetalle) { 
		$data = self::DB()->select("EXEC HIS_DetalleSeleccionarPorId ?", [$IdHisDetalle]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFuaEliminar($idCorrelativo) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFuaEliminar ?", [$idCorrelativo]); 
		return $data; 
	}

	public static function CitasSeleccionarDisponiblesPorMedicoEspecialidadYFecha($IdMedico, $IdEspecialidad, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarDisponiblesPorMedicoEspecialidadYFecha ?,?,?", [$IdMedico, $IdEspecialidad, $Fecha]); 
		return $data; 
	}

	public static function DepartamentosSeleccionarXidentificador($IdDepartamento) { 
		$data = self::DB()->select("EXEC DepartamentosSeleccionarXidentificador ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarPorCie10devuelveDescripcion($CodigoCie2004) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarPorCie10devuelveDescripcion ?", [$CodigoCie2004]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarXidAtencion($ml_idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarXidAtencion ?", [$ml_idAtencion]); 
		return $data; 
	}

	public static function TiposDestinoAtencionXidtipoServicioCodigo($IdTipoServicio, $codigo) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionXidtipoServicioCodigo ?,?", [$IdTipoServicio, $codigo]); 
		return $data; 
	}

	public static function EspecialidadCESeleccionarPorIdServicio($IdServicio) { 
		$data = self::DB()->select("EXEC EspecialidadCESeleccionarPorIdServicio ?", [$IdServicio]); 
		return $data; 
	}

	public static function HIS_situacioSeleccionarPorId($IdHisSituacio) { 
		$data = self::DB()->select("EXEC HIS_situacioSeleccionarPorId ?", [$IdHisSituacio]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaAgregar_x($NroFolios, $IdServicioDestino, $IdServicioOrigen, $Observacion, $IdMotivo, $IdPaciente, $IdEmpleadoRecepcion, $IdEmpleadoTransporte, $IdEmpleadoArchivo, $IdGrupoMovimiento, $IdUsuarioAuditoria, $idAtencion) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaAgregar_x ?,?,?,?,?,?,?,?,?,?,?,?", [$NroFolios, $IdServicioDestino, $IdServicioOrigen, $Observacion, $IdMotivo, $IdPaciente, $IdEmpleadoRecepcion, $IdEmpleadoTransporte, $IdEmpleadoArchivo, $IdGrupoMovimiento, $IdUsuarioAuditoria, $idAtencion]); 
		return $data; 
	}

	public static function CitasActualizaDatosDeReprogramacionXfecha($IdAtencion, $IdProgramacionNew, $Fecha) { 
		$data = self::DB()->select("EXEC CitasActualizaDatosDeReprogramacionXfecha ?,?,?", [$IdAtencion, $IdProgramacionNew, $Fecha]); 
		return $data; 
	}

	public static function ParametrosSeleccionarCadenaConexion() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarCadenaConexion ", []); 
		return $data; 
	}

	public static function AtencionesCEseleccionarCitadosYAtendidos($lcFechaIngreso, $idServicioIngreso) { 
		$data = self::DB()->select("EXEC AtencionesCEseleccionarCitadosYAtendidos ?,?", [$lcFechaIngreso, $idServicioIngreso]); 
		return $data; 
	}

	public static function CQxAntecedenteEnfermedadesDetModificar($IdAntecedenteEnfermedadDet, $IdAntecedenteEnfermedades, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAntecedenteEnfermedadesDetModificar ?,?,?,?,?,?,?,?", [$IdAntecedenteEnfermedadDet, $IdAntecedenteEnfermedades, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaCajaSegunFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC CajaCajaSegunFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxIndicacionAltaDetSeleccionarPorId($IdndicacionAltaDet) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaDetSeleccionarPorId ?", [$IdndicacionAltaDet]); 
		return $data; 
	}

	public static function ServiciosXcodigo($codigo) { 
		$data = self::DB()->select("EXEC ServiciosXcodigo ?", [$codigo]); 
		return $data; 
	}

	public static function Sunasa_TramaPresSaludConsultorios($FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC Sunasa_TramaPresSaludConsultorios ?,?", [$FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function LabItemsSeleccionarPorId($idItem) { 
		$data = self::DB()->select("EXEC LabItemsSeleccionarPorId ?", [$idItem]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEMQSeleccionarPorId($IdOrdenOperatoriaCIEMQ) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEMQSeleccionarPorId ?", [$IdOrdenOperatoriaCIEMQ]); 
		return $data; 
	}

	public static function DevuelveEspecialidadesDelHospitalfiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC DevuelveEspecialidadesDelHospitalfiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasCabModificar($IdSuspensionOperacionCab, $IdOrdenOperatoriaMQ, $IdMedico, $IdAnestesiologo, $IdEnfermera, $IdServicio, $HoraProg, $HoraSusp, $NroOperacionSuspendida, $EstadoReg, $FechaReg, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasCabModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdSuspensionOperacionCab, $IdOrdenOperatoriaMQ, $IdMedico, $IdAnestesiologo, $IdEnfermera, $IdServicio, $HoraProg, $HoraSusp, $NroOperacionSuspendida, $EstadoReg, $FechaReg, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagSalaEliminar($IdSala, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagSalaEliminar ?,?", [$IdSala, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetasPrescritosYentregadas($FechaRequeridaDesde, $FechaRequeridaHasta, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC RecetasPrescritosYentregadas ?,?,?", [$FechaRequeridaDesde, $FechaRequeridaHasta, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function DepartamentosHospitalModificar($Nombre, $IdDepartamento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DepartamentosHospitalModificar ?,?,?", [$Nombre, $IdDepartamento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubSeccionModificar($Codigo, $IdServicioSeccion, $Descripcion, $IdServicioSubSeccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubSeccionModificar ?,?,?,?,?", [$Codigo, $IdServicioSeccion, $Descripcion, $IdServicioSubSeccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function his_detallePorIdCabecera($IdHisCabecera) { 
		$data = self::DB()->select("EXEC his_detallePorIdCabecera ?", [$IdHisCabecera]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFuaAgregar($idCorrelativo, $idAtencion, $item, $idTipo, $idFuaCorrelativo, $idFuaIdCuentaAtencion, $FuaCodigoPrestacion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFuaAgregar ?,?,?,?,?,?,?", [$idCorrelativo, $idAtencion, $item, $idTipo, $idFuaCorrelativo, $idFuaIdCuentaAtencion, $FuaCodigoPrestacion]); 
		return $data; 
	}

	public static function LabMovimientoSeleccionarXidentificador($IdMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoSeleccionarXidentificador ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function DepartamentosSeleccionarTodosCampos() { 
		$data = self::DB()->select("EXEC DepartamentosSeleccionarTodosCampos ", []); 
		return $data; 
	}

	public static function ListarPacientesCentroCQX($dni, $apellidopaterno, $apellidomaterno, $hc) { 
		$data = self::DB()->select("EXEC ListarPacientesCentroCQX ?,?,?,?", [$dni, $apellidopaterno, $apellidomaterno, $hc]); 
		return $data; 
	}

	public static function DiagnosticosModificarDescripcionYOtroDatos($IdDiagnostico, $Descripcion, $EdadMaxDias, $EdadMinDias, $IdTipoSexo, $FechaInicioVigencia, $EsActivo) { 
		$data = self::DB()->select("EXEC DiagnosticosModificarDescripcionYOtroDatos ?,?,?,?,?,?,?", [$IdDiagnostico, $Descripcion, $EdadMaxDias, $EdadMinDias, $IdTipoSexo, $FechaInicioVigencia, $EsActivo]); 
		return $data; 
	}

	public static function TiposDestinoAtencionXidDestinoAtencion($lnIdDestinoAtencion) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionXidDestinoAtencion ?", [$lnIdDestinoAtencion]); 
		return $data; 
	}

	public static function EspecialidadCESeleccionarPorIdEspecialidad($IdEspecialidad) { 
		$data = self::DB()->select("EXEC EspecialidadCESeleccionarPorIdEspecialidad ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function HIS_situacioSeleccionarPorCodigoDescripcion($valores, $descripcio) { 
		$data = self::DB()->select("EXEC HIS_situacioSeleccionarPorCodigoDescripcion ?,?", [$valores, $descripcio]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaAgregar($NroFolios, $IdServicioDestino, $IdServicioOrigen, $Observacion, $IdMotivo, $FechaMovimiento, $IdPaciente, $IdEmpleadoRecepcion, $IdEmpleadoTransporte, $IdEmpleadoArchivo, $IdGrupoMovimiento, $IdUsuarioAuditoria, $idAtencion) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$NroFolios, $IdServicioDestino, $IdServicioOrigen, $Observacion, $IdMotivo, $FechaMovimiento, $IdPaciente, $IdEmpleadoRecepcion, $IdEmpleadoTransporte, $IdEmpleadoArchivo, $IdGrupoMovimiento, $IdUsuarioAuditoria, $idAtencion]); 
		return $data; 
	}

	public static function CitasActualizaDatosDeReporgramacionXmedico($IdResponsableNew, $IdAtencion, $IdProgramacionNew) { 
		$data = self::DB()->select("EXEC CitasActualizaDatosDeReporgramacionXmedico ?,?,?", [$IdResponsableNew, $IdAtencion, $IdProgramacionNew]); 
		return $data; 
	}

	public static function ParametrosObtenerValorIntPorTipoYCodigo($sTipo, $sCodigo) { 
		$data = self::DB()->select("EXEC ParametrosObtenerValorIntPorTipoYCodigo ?,?", [$sTipo, $sCodigo]); 
		return $data; 
	}

	public static function AtencionesCEseleccionarCITADOS($lcFechaIngreso) { 
		$data = self::DB()->select("EXEC AtencionesCEseleccionarCITADOS ?", [$lcFechaIngreso]); 
		return $data; 
	}

	public static function CQxAntecedenteEnfermedadesDetAgregar($IdAntecedenteEnfermedades, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAntecedenteEnfermedadesDetAgregar ?,?,?,?,?,?,?", [$IdAntecedenteEnfermedades, $IdPaciente, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaCajeroRealizarFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC CajaCajeroRealizarFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxIndicacionAltaDetModificar($IdndicacionAltaDet, $IdIndicacionAlta, $IdIndicacionAltaCab, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaDetModificar ?,?,?,?,?,?,?,?,?", [$IdndicacionAltaDet, $IdIndicacionAlta, $IdIndicacionAltaCab, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosSoloEmergenciaHospitalizacion() { 
		$data = self::DB()->select("EXEC ServiciosSoloEmergenciaHospitalizacion ", []); 
		return $data; 
	}

	public static function Sunasa_TramaPresSaludHospitalizacion($FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC Sunasa_TramaPresSaludHospitalizacion ?,?", [$FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function LabItemsModificar($idItem, $Item, $idProductoCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsModificar ?,?,?,?", [$idItem, $Item, $idProductoCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEMQModificar($IdOrdenOperatoriaCIEMQ, $IdOrdenOperatoriaMQ, $IdDiagnostico, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEMQModificar ?,?,?,?,?,?,?,?", [$IdOrdenOperatoriaCIEMQ, $IdOrdenOperatoriaMQ, $IdDiagnostico, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveEspecialidadesDelHospital($Filtro) { 
		$data = self::DB()->select("EXEC DevuelveEspecialidadesDelHospital ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasCabEliminar($IdSuspensionOperacionCab, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasCabEliminar ?,?", [$IdSuspensionOperacionCab, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagSalaPuntoCargaModificar($IdSala, $IdPuntoCarga, $EsActivo, $FechsCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagSalaPuntoCargaModificar ?,?,?,?,?,?", [$IdSala, $IdPuntoCarga, $EsActivo, $FechsCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGrupoHCRptaPacienteEliminarPorPregunta($IdGrupoHCPaciente, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCRptaPacienteEliminarPorPregunta ?,?,?", [$IdGrupoHCPaciente, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DepartamentosHospitalEliminar($IdDepartamento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DepartamentosHospitalEliminar ?,?", [$IdDepartamento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasDetallePorIdentificador($idCitaSI) { 
		$data = self::DB()->select("EXEC SiCitasDetallePorIdentificador ?", [$idCitaSI]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubSeccionEliminar($IdServicioSubSeccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubSeccionEliminar ?,?", [$IdServicioSubSeccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_detalleObtenerDatosDetalleAtencion($ml_IdCabeceraHIS) { 
		$data = self::DB()->select("EXEC HIS_detalleObtenerDatosDetalleAtencion ?", [$ml_IdCabeceraHIS]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFuaXidatencion($idCorrelativo, $idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFuaXidatencion ?,?", [$idCorrelativo, $idAtencion]); 
		return $data; 
	}

	public static function ComprobanteServicioSeleccionarPorSerieDocumento($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC ComprobanteServicioSeleccionarPorSerieDocumento ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function DepartamentosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC DepartamentosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ListarPacientesCentroObstetrico($dni, $apellidopaterno, $apellidomaterno, $hc) { 
		$data = self::DB()->select("EXEC ListarPacientesCentroObstetrico ?,?,?,?", [$dni, $apellidopaterno, $apellidomaterno, $hc]); 
		return $data; 
	}

	public static function DiagnosticosModificarDescripcion($IdDiagnostico, $Descripcion) { 
		$data = self::DB()->select("EXEC DiagnosticosModificarDescripcion ?,?", [$IdDiagnostico, $Descripcion]); 
		return $data; 
	}

	public static function FarmaciaChequeaSiBoletaEsDeLaFarmacia($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FarmaciaChequeaSiBoletaEsDeLaFarmacia ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function RecetaCabeceraSeleccionarPorId($idReceta) { 
		$data = self::DB()->select("EXEC RecetaCabeceraSeleccionarPorId ?", [$idReceta]); 
		return $data; 
	}

	public static function EspecialidadCESeleccionarPorId($IdEspecialidadCE) { 
		$data = self::DB()->select("EXEC EspecialidadCESeleccionarPorId ?", [$IdEspecialidadCE]); 
		return $data; 
	}

	public static function TiposCondicionPacienteSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCondicionPacienteSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeccionSeleccionarPorId($IdServicioSeccion) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeccionSeleccionarPorId ?", [$IdServicioSeccion]); 
		return $data; 
	}

	public static function HIS_DetalleAgregar($IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $IdHisPaciente, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $IdHisPaciente, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosObtenerCodigoDeNuevoCarnet() { 
		$data = self::DB()->select("EXEC ParametrosObtenerCodigoDeNuevoCarnet ", []); 
		return $data; 
	}

	public static function HIS_ServEstablecimientoXidEstablecimiento($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC HIS_ServEstablecimientoXidEstablecimiento ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function cajacajeroSeleccionarXidEmpleado($IdEmpleado) { 
		$data = self::DB()->select("EXEC cajacajeroSeleccionarXidEmpleado ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function CQxIndicacionAltaDetEliminar($IdndicacionAltaDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaDetEliminar ?,?", [$IdndicacionAltaDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosSeleccionarXidentificador($IdServicio) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarXidentificador ?", [$IdServicio]); 
		return $data; 
	}

	public static function ServicioFinanciamientosPorTipoFinanciamientoFechaLiquidacion($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC ServicioFinanciamientosPorTipoFinanciamientoFechaLiquidacion ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function LabItemsAgregar($idItem, $Item, $idProductoCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsAgregar ?,?,?,?", [$idItem, $Item, $idProductoCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEMQEliminar($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEMQEliminar ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaMQFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaMQFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaMQSeleccionarPorId($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaMQSeleccionarPorId ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function ImagSalaPuntoCargaEliminarPorIdSala($IdSala, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagSalaPuntoCargaEliminarPorIdSala ?,?", [$IdSala, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGrupoHCRespuestaPacienteVerificarAgregar($IdGrupoHCPaciente, $IdPaciente, $ItemRespuesta, $ValorTexto, $ValorNumero, $ValorFecha, $ValorNumeroFin, $ValorFechaFin, $ValorEspecificacion, $EsActivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCRespuestaPacienteVerificarAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdGrupoHCPaciente, $IdPaciente, $ItemRespuesta, $ValorTexto, $ValorNumero, $ValorFecha, $ValorNumeroFin, $ValorFechaFin, $ValorEspecificacion, $EsActivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DepartamentosHospitalAgregar($Nombre, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DepartamentosHospitalAgregar ?,?", [$Nombre, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubSeccionAgregar($Codigo, $IdServicioSeccion, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubSeccionAgregar ?,?,?,?", [$Codigo, $IdServicioSeccion, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_DetalleModificar($IdHisDetalle, $IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $IdHisPaciente, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdHisDetalle, $IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $IdHisPaciente, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFuaXcorrelativo($idCorrelativo) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFuaXcorrelativo ?", [$idCorrelativo]); 
		return $data; 
	}

	public static function ComprobanteFarmaciaSeleccionarPorSerieDocumento($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC ComprobanteFarmaciaSeleccionarPorSerieDocumento ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function DepartamentosSeleccionarPorId($IdDepartamento) { 
		$data = self::DB()->select("EXEC DepartamentosSeleccionarPorId ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function ListarPacientesConsultaExterna($dni, $apellidopaterno, $apellidomaterno, $hc) { 
		$data = self::DB()->select("EXEC ListarPacientesConsultaExterna ?,?,?,?", [$dni, $apellidopaterno, $apellidomaterno, $hc]); 
		return $data; 
	}

	public static function DiagnosticosModificarCodigoCIEsinPto($IdDiagnostico, $codigoCIEsinPto) { 
		$data = self::DB()->select("EXEC DiagnosticosModificarCodigoCIEsinPto ?,?", [$IdDiagnostico, $codigoCIEsinPto]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarFarmaciaPorFechas($FechaInicio, $FechaFin, $idAlmacen) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarFarmaciaPorFechas ?,?,?", [$FechaInicio, $FechaFin, $idAlmacen]); 
		return $data; 
	}

	public static function RecetaCabeceraEliminar($idReceta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaCabeceraEliminar ?,?", [$idReceta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EspecialidadCEseleccionarIdServicio($IdServicio) { 
		$data = self::DB()->select("EXEC EspecialidadCEseleccionarIdServicio ?", [$IdServicio]); 
		return $data; 
	}

	public static function TiposCondicionPacienteSeleccionarPorId($IdTipoCondicionPaciente) { 
		$data = self::DB()->select("EXEC TiposCondicionPacienteSeleccionarPorId ?", [$IdTipoCondicionPaciente]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeccionEliminar($IdServicioSeccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeccionEliminar ?,?", [$IdServicioSeccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Enfermeria_VariablesAgregar($IdCuentaAtencion, $IdVisita, $IdVariable, $VariableDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_VariablesAgregar ?,?,?,?,?", [$IdCuentaAtencion, $IdVisita, $IdVariable, $VariableDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosObtenerCodigoDeFolder() { 
		$data = self::DB()->select("EXEC ParametrosObtenerCodigoDeFolder ", []); 
		return $data; 
	}

	public static function HIS_ServEstablecimientoXespecialidadEstablecimiento($IdEspecialidad, $IdEstablecimiento) { 
		$data = self::DB()->select("EXEC HIS_ServEstablecimientoXespecialidadEstablecimiento ?,?", [$IdEspecialidad, $IdEstablecimiento]); 
		return $data; 
	}

	public static function CajaCajeroSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CajaCajeroSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CQxIndicacionAltaDetAgregar($IdIndicacionAlta, $IdIndicacionAltaCab, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaDetAgregar ?,?,?,?,?,?,?,?", [$IdIndicacionAlta, $IdIndicacionAltaCab, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosSeleccionarSoloCE() { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarSoloCE ", []); 
		return $data; 
	}

	public static function ServicioFinanciamientosPorTipoFinanciamientoFechaIngreso($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC ServicioFinanciamientosPorTipoFinanciamientoFechaIngreso ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function LabResultadoEliminar($idAnalisis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabResultadoEliminar ?,?", [$idAnalisis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEMQAgregar($IdOrdenOperatoriaMQ, $IdDiagnostico, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEMQAgregar ?,?,?,?,?,?", [$IdOrdenOperatoriaMQ, $IdDiagnostico, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaMQListar() { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaMQListar ", []); 
		return $data; 
	}

	public static function ImagSalaPuntoCargaEliminar($IdSala, $IdPuntoCarga, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagSalaPuntoCargaEliminar ?,?,?", [$IdSala, $IdPuntoCarga, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGrupoHCRespuestaPacienteSeleccionarPorId($IdGrupoHCPaciente) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCRespuestaPacienteSeleccionarPorId ?", [$IdGrupoHCPaciente]); 
		return $data; 
	}

	public static function DescripcionOcupacion($idTipoOcupacion) { 
		$data = self::DB()->select("EXEC DescripcionOcupacion ?", [$idTipoOcupacion]); 
		return $data; 
	}

	public static function DevuelvePrecioSegunTipoFinanciamiento($IdProducto, $IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC DevuelvePrecioSegunTipoFinanciamiento ?,?", [$IdProducto, $IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function HIS_DetalleEliminar($IdHisDetalle, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleEliminar ?,?", [$IdHisDetalle, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFuaModificar($idCorrelativo, $idFuaCorrelativo, $idFuaIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFuaModificar ?,?,?", [$idCorrelativo, $idFuaCorrelativo, $idFuaIdCuentaAtencion]); 
		return $data; 
	}

	public static function PacientesAtencionesSeleccionarPorID($idAtencion) { 
		$data = self::DB()->select("EXEC PacientesAtencionesSeleccionarPorID ?", [$idAtencion]); 
		return $data; 
	}

	public static function DepartamentosModificar($Nombre, $IdDepartamento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DepartamentosModificar ?,?,?", [$Nombre, $IdDepartamento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ListarReportesHospitalizacion() { 
		$data = self::DB()->select("EXEC ListarReportesHospitalizacion ", []); 
		return $data; 
	}

	public static function DiagnosticosModificar($Intrahospitalario, $IdDiagnostico, $Descripcion, $CodigoCIE9, $CodigoCIE10, $CodigoExportacion, $IdTipoSexo, $Morbilidad, $IdCategoria, $Restriccion, $EdadMaxDias, $EdadMinDias, $CodigoCIE2004, $IdCapitulo, $IdGrupo, $Gestacion, $DescripcionMINSA, $codigoCIEsinPto, $FechaInicioVigencia, $EsActivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Intrahospitalario, $IdDiagnostico, $Descripcion, $CodigoCIE9, $CodigoCIE10, $CodigoExportacion, $IdTipoSexo, $Morbilidad, $IdCategoria, $Restriccion, $EdadMaxDias, $EdadMinDias, $CodigoCIE2004, $IdCapitulo, $IdGrupo, $Gestacion, $DescripcionMINSA, $codigoCIEsinPto, $FechaInicioVigencia, $EsActivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanCrecimientoPacienteSeleccionarPorId($IdPlanCrecimientoPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecimientoPacienteSeleccionarPorId ?", [$IdPlanCrecimientoPaciente]); 
		return $data; 
	}

	public static function RecetaCabeceraAgregar($IdPuntoCarga, $FechaReceta, $idCuentaAtencion, $idServicioReceta, $idEstado, $idComprobantePago, $idMedicoReceta, $FechaVigencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaCabeceraAgregar ?,?,?,?,?,?,?,?,?", [$IdPuntoCarga, $FechaReceta, $idCuentaAtencion, $idServicioReceta, $idEstado, $idComprobantePago, $idMedicoReceta, $FechaVigencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasEliminar($IdHistoriaSolicitada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasEliminar ?,?", [$IdHistoriaSolicitada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposCondicionPacienteModificar($Descripcion, $IdTipoCondicionPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionPacienteModificar ?,?,?", [$Descripcion, $IdTipoCondicionPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosActualizarIdTipoSalidaBienInsumo($IdProducto, $IdTipoSalidaBienInsumo) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosActualizarIdTipoSalidaBienInsumo ?,?", [$IdProducto, $IdTipoSalidaBienInsumo]); 
		return $data; 
	}

	public static function Enfermeria_TratamientoDosisSeleccionarPorId($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC Enfermeria_TratamientoDosisSeleccionarPorId ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ParametrosObtenerCodigoDeDuplicadoCarnet() { 
		$data = self::DB()->select("EXEC ParametrosObtenerCodigoDeDuplicadoCarnet ", []); 
		return $data; 
	}

	public static function sms_mensajesAgregar($celular, $idCuentaAtencion, $Mensaje, $idPaciente, $FechaEnvio, $FechaCreacion, $opcion, $idEstadoEnvio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC sms_mensajesAgregar ?,?,?,?,?,?,?,?,?", [$celular, $idCuentaAtencion, $Mensaje, $idPaciente, $FechaEnvio, $FechaCreacion, $opcion, $idEstadoEnvio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ServEstablecimientoPorEstablecimiento($ml_IdEstablecimientoActual) { 
		$data = self::DB()->select("EXEC HIS_ServEstablecimientoPorEstablecimiento ?", [$ml_IdEstablecimientoActual]); 
		return $data; 
	}

	public static function cajacajeroSeleccionarSegunUsuarioYCaja($IdCaja, $IdEmpleado) { 
		$data = self::DB()->select("EXEC cajacajeroSeleccionarSegunUsuarioYCaja ?,?", [$IdCaja, $IdEmpleado]); 
		return $data; 
	}

	public static function CQxAnestesiaGeneralDetModificar($IdAnestesiaGeneralDet, $IdRegistroAnestesiologiaCab, $IdAnestesiaGeneral, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaGeneralDetModificar ?,?,?,?,?,?,?,?", [$IdAnestesiaGeneralDet, $IdRegistroAnestesiologiaCab, $IdAnestesiaGeneral, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosSeleccionarPorTipoV2($IdTipoServicio) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarPorTipoV2 ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function ServicioFinanciamientosPorTipoFinanciamientoFechaAltaMedica($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC ServicioFinanciamientosPorTipoFinanciamientoFechaAltaMedica ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function LabResultadoAgregar($idAnalisis, $idOrden, $resultadoAnalisis, $observacionResultado, $idUsuario, $fecha, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabResultadoAgregar ?,?,?,?,?,?,?", [$idAnalisis, $idOrden, $resultadoAnalisis, $observacionResultado, $idUsuario, $fecha, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_SeleccionarEstablecimientosMR() { 
		$data = self::DB()->select("EXEC HIS_SeleccionarEstablecimientosMR ", []); 
		return $data; 
	}

	public static function DiagnosticosFiltrar($lcFiltro, $lbUSAcodigoCIEsinPto) { 
		$data = self::DB()->select("EXEC DiagnosticosFiltrar ?,?", [$lcFiltro, $lbUSAcodigoCIEsinPto]); 
		return $data; 
	}

	public static function ValidarCQxRegistroAnestesiologiaCab($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC ValidarCQxRegistroAnestesiologiaCab ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function TurnosXcodigo($codigo) { 
		$data = self::DB()->select("EXEC TurnosXcodigo ?", [$codigo]); 
		return $data; 
	}

	public static function AtenInteGrupoHCRespuestaPacienteModificar($IdGrupoHCPaciente, $IdPaciente, $ItemRespuesta, $ValorTexto, $ValorNumero, $ValorFecha, $ValorNumeroFin, $ValorFechaFin, $ValorEspecificacion, $EsActivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCRespuestaPacienteModificar ?,?,?,?,?,?,?,?,?,?,?", [$IdGrupoHCPaciente, $IdPaciente, $ItemRespuesta, $ValorTexto, $ValorNumero, $ValorFecha, $ValorNumeroFin, $ValorFechaFin, $ValorEspecificacion, $EsActivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGrupoEliminar($IdAtenInteGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoEliminar ?,?", [$IdAtenInteGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelvePrecioSegunTipoConcepto($IdProducto, $IdTipoPrecioParaNiNs, $sghPrecioCompra, $sghPrecioDistribucion, $sghPrecioVentaContado, $sghPrecioDonacion) { 
		$data = self::DB()->select("EXEC DevuelvePrecioSegunTipoConcepto ?,?,?,?,?,?", [$IdProducto, $IdTipoPrecioParaNiNs, $sghPrecioCompra, $sghPrecioDistribucion, $sghPrecioVentaContado, $sghPrecioDonacion]); 
		return $data; 
	}

	public static function CajaActualizaDatosDeServicioYServicioPago($IdComprobantePagoActual, $IdOrden) { 
		$data = self::DB()->select("EXEC CajaActualizaDatosDeServicioYServicioPago ?,?", [$IdComprobantePagoActual, $IdOrden]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFUAequivXups($ups) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFUAequivXups ?", [$ups]); 
		return $data; 
	}

	public static function FactOrdenServicioIdServicioPacienteNull() { 
		$data = self::DB()->select("EXEC FactOrdenServicioIdServicioPacienteNull ", []); 
		return $data; 
	}

	public static function DepartamentosHospitalSeleccionarTodos() { 
		$data = self::DB()->select("EXEC DepartamentosHospitalSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ReporteHospitalizacionSeleccionarPorId($id) { 
		$data = self::DB()->select("EXEC ReporteHospitalizacionSeleccionarPorId ?", [$id]); 
		return $data; 
	}

	public static function DevuelveNombreEstablecimientoRenaes($Codigo) { 
		$data = self::DB()->select("EXEC DevuelveNombreEstablecimientoRenaes ?", [$Codigo]); 
		return $data; 
	}

	public static function AtenIntePlanCrecimientoPacienteModificar($IdPlanCrecimientoPaciente, $IdPlanIntegralPaciente, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecimientoPacienteModificar ?,?,?,?,?,?,?,?,?,?", [$IdPlanCrecimientoPaciente, $IdPlanIntegralPaciente, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaCabeceraModificar($idReceta, $IdPuntoCarga, $FechaReceta, $idCuentaAtencion, $idServicioReceta, $idEstado, $idComprobantePago, $idMedicoReceta, $FechaVigencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaCabeceraModificar ?,?,?,?,?,?,?,?,?,?", [$idReceta, $IdPuntoCarga, $FechaReceta, $idCuentaAtencion, $idServicioReceta, $idEstado, $idComprobantePago, $idMedicoReceta, $FechaVigencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasAgregar($IdMotivo, $HoraRequerida, $FechaRequerida, $HoraSolicitud, $FechaSolicitud, $IdPaciente, $IdEmpleadoSolicita, $IdMovimiento, $Observacion, $IdServicio, $IdUsuarioAuditoria, $idAtencion) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdMotivo, $HoraRequerida, $FechaRequerida, $HoraSolicitud, $FechaSolicitud, $IdPaciente, $IdEmpleadoSolicita, $IdMovimiento, $Observacion, $IdServicio, $IdUsuarioAuditoria, $idAtencion]); 
		return $data; 
	}

	public static function TiposCondicionPacienteFiltrarTodos() { 
		$data = self::DB()->select("EXEC TiposCondicionPacienteFiltrarTodos ", []); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosActualizaCentroCostoXcentroCosto($IdCentroCosto) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosActualizaCentroCostoXcentroCosto ?", [$IdCentroCosto]); 
		return $data; 
	}

	public static function Enfermeria_TratamientoDosisModificar($IdCuentaAtencion, $IdVisita, $IdDiaVisita, $IdReceta, $IdItem, $Dosis, $DatoProrenata, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_TratamientoDosisModificar ?,?,?,?,?,?,?,?", [$IdCuentaAtencion, $IdVisita, $IdDiaVisita, $IdReceta, $IdItem, $Dosis, $DatoProrenata, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosObtenerCodigoDeConsultaDeEmergencia() { 
		$data = self::DB()->select("EXEC ParametrosObtenerCodigoDeConsultaDeEmergencia ", []); 
		return $data; 
	}

	public static function sms_mensajesEliminarMenoresAfecha($fecha) { 
		$data = self::DB()->select("EXEC sms_mensajesEliminarMenoresAfecha ?", [$fecha]); 
		return $data; 
	}

	public static function HIS_ServEstablecimientoModificar($IdEstablecimiento, $IdServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_ServEstablecimientoModificar ?,?,?", [$IdEstablecimiento, $IdServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RetornaVersionDeServidor() { 
		$data = self::DB()->select("EXEC RetornaVersionDeServidor ", []); 
		return $data; 
	}

	public static function cqxanestesiageneraldetlistar($idordenoperatoriamq) { 
		$data = self::DB()->select("EXEC cqxanestesiageneraldetlistar ?", [$idordenoperatoriamq]); 
		return $data; 
	}

	public static function ServiciosSeleccionarPorTipoServicioYDpto($IdTipoServicio, $IdDepartamento) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarPorTipoServicioYDpto ?,?", [$IdTipoServicio, $IdDepartamento]); 
		return $data; 
	}

	public static function ServicioFinanciamientosPorNroCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC ServicioFinanciamientosPorNroCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function LabResultadoModificar($idAnalisis, $idOrden, $resultadoAnalisis, $observacionResultado, $idUsuario, $fecha, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabResultadoModificar ?,?,?,?,?,?,?", [$idAnalisis, $idOrden, $resultadoAnalisis, $observacionResultado, $idUsuario, $fecha, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesSeleccionarDxRefOrigen($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesSeleccionarDxRefOrigen ?", [$idAtencion]); 
		return $data; 
	}

	public static function HistoriaClinicaSeleccionarXhistoriaYtipoNumeracion($NroHistoriaClinica, $IdTipoNumeracion) { 
		$data = self::DB()->select("EXEC HistoriaClinicaSeleccionarXhistoriaYtipoNumeracion ?,?", [$NroHistoriaClinica, $IdTipoNumeracion]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function TiposFormatosCQxSelConRolesProgramacion($IdEmpleado, $IdProgramacionSala) { 
		$data = self::DB()->select("EXEC TiposFormatosCQxSelConRolesProgramacion ?,?", [$IdEmpleado, $IdProgramacionSala]); 
		return $data; 
	}

	public static function TurnosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TurnosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtenInteGrupoHCRespuestaPacienteEliminar($IdGrupoHCPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCRespuestaPacienteEliminar ?,?", [$IdGrupoHCPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGrupoAgregar($AtencionIntegralGrupo, $DesdeAnio, $DesdeMes, $DesdeDia, $HastaAnio, $HastaMes, $HastaDia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoAgregar ?,?,?,?,?,?,?,?", [$AtencionIntegralGrupo, $DesdeAnio, $DesdeMes, $DesdeDia, $HastaAnio, $HastaMes, $HastaDia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacFactReembolsosPoridFactReembolso($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacFactReembolsosPoridFactReembolso ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FarmaciaFinanciamientosPorTipoFinanciamientoFechaLiquidacion($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FarmaciaFinanciamientosPorTipoFinanciamientoFechaLiquidacion ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function SeleccionaDatosCajeroRpt($lnIdCajero) { 
		$data = self::DB()->select("EXEC SeleccionaDatosCajeroRpt ?", [$lnIdCajero]); 
		return $data; 
	}

	public static function AtencionesAgregar_x($HoraIngreso, $FechaIngreso, $IdTipoServicio, $IdPaciente, $IdTipoCondicionALEstab, $FechaEgresoAdministrativo, $IdCamaEgreso, $IdCamaIngreso, $IdServicioEgreso, $IdTipoAlta, $IdCondicionAlta, $IdTipoEdad, $IdOrigenAtencion, $IdDestinoAtencion, $HoraEgresoAdministrativo, $IdTipoCondicionAlServicio, $HoraEgreso, $FechaEgreso, $IdMedicoEgreso, $Edad, $IdEspecialidadMedico, $IdMedicoIngreso, $IdServicioIngreso, $IdTipoGravedad, $IdCuentaAtencion, $idFormaPago, $IdUsuarioAuditoria, $idFuenteFinanciamiento, $idEstadoAtencion, $EsPacienteExterno, $idSunasaPacienteHistorico) { 
		$data = self::DB()->select("EXEC AtencionesAgregar_x ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$HoraIngreso, $FechaIngreso, $IdTipoServicio, $IdPaciente, $IdTipoCondicionALEstab, $FechaEgresoAdministrativo, $IdCamaEgreso, $IdCamaIngreso, $IdServicioEgreso, $IdTipoAlta, $IdCondicionAlta, $IdTipoEdad, $IdOrigenAtencion, $IdDestinoAtencion, $HoraEgresoAdministrativo, $IdTipoCondicionAlServicio, $HoraEgreso, $FechaEgreso, $IdMedicoEgreso, $Edad, $IdEspecialidadMedico, $IdMedicoIngreso, $IdServicioIngreso, $IdTipoGravedad, $IdCuentaAtencion, $idFormaPago, $IdUsuarioAuditoria, $idFuenteFinanciamiento, $idEstadoAtencion, $EsPacienteExterno, $idSunasaPacienteHistorico]); 
		return $data; 
	}

	public static function DepartamentosHospitalSeleccionarPorId($IdDepartamento) { 
		$data = self::DB()->select("EXEC DepartamentosHospitalSeleccionarPorId ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function ReportePacientes($dni, $apellidopaterno, $apellidomaterno, $hc) { 
		$data = self::DB()->select("EXEC ReportePacientes ?,?,?,?", [$dni, $apellidopaterno, $apellidomaterno, $hc]); 
		return $data; 
	}

	public static function DevuelveMovimientosDeNotaIngresos($FechaInicio, $IdAlmacenDestino, $FechaFin, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC DevuelveMovimientosDeNotaIngresos ?,?,?,?", [$FechaInicio, $IdAlmacenDestino, $FechaFin, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function AtenIntePlanCrecimientoPacienteModFechaProgramada($IdPlanCrecimientoPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecimientoPacienteModFechaProgramada ?,?,?,?", [$IdPlanCrecimientoPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosModificar($IdTipoServicio, $IdClasificacionDx, $Descripcion, $Codigo, $IdSubclasificacionDx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosModificar ?,?,?,?,?,?", [$IdTipoServicio, $IdClasificacionDx, $Descripcion, $Codigo, $IdSubclasificacionDx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasActualizarNoExistentes() { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasActualizarNoExistentes ", []); 
		return $data; 
	}

	public static function TiposCondicionPacienteEliminar($IdTipoCondicionPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionPacienteEliminar ?,?", [$IdTipoCondicionPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ObtenerCabeceraDeMovimiento($IdGrupoMovimiento) { 
		$data = self::DB()->select("EXEC ObtenerCabeceraDeMovimiento ?", [$IdGrupoMovimiento]); 
		return $data; 
	}

	public static function Enfermeria_TratamientoDosisEliminar($IdCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_TratamientoDosisEliminar ?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function parametrosModificarDniEncriptado($DniEncriptado) { 
		$data = self::DB()->select("EXEC parametrosModificarDniEncriptado ?", [$DniEncriptado]); 
		return $data; 
	}

	public static function HIS_ServEstablecimientoIdEstablecimientoIdServicio($IdEstablecimiento, $IdServicio) { 
		$data = self::DB()->select("EXEC HIS_ServEstablecimientoIdEstablecimientoIdServicio ?,?", [$IdEstablecimiento, $IdServicio]); 
		return $data; 
	}

	public static function AtencionesFiltrarPacientesParaIngresarProcedimientos($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesFiltrarPacientesParaIngresarProcedimientos ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxAnestesiaGeneralDetEliminar($IdAnestesiaGeneralDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaGeneralDetEliminar ?,?", [$IdAnestesiaGeneralDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosSeleccionarPorTipoServicioDptoEspecialidad($IdTipoServicio, $IdDepartamento, $IdEspecialidad) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarPorTipoServicioDptoEspecialidad ?,?,?", [$IdTipoServicio, $IdDepartamento, $IdEspecialidad]); 
		return $data; 
	}

	public static function ServicioFinanciamientosPorFuenteFinanciamientoFechaLiquidacion($FechaInicio, $FechaFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC ServicioFinanciamientosPorFuenteFinanciamientoFechaLiquidacion ?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function LabRecuperaResultados_Res($IdAnalisis, $IdOrden) { 
		$data = self::DB()->select("EXEC LabRecuperaResultados_Res ?,?", [$IdAnalisis, $IdOrden]); 
		return $data; 
	}

	public static function actualizaCamasDeObservacionConNull() { 
		$data = self::DB()->select("EXEC actualizaCamasDeObservacionConNull ", []); 
		return $data; 
	}

	public static function HIS_DatosEstablecimientoSeleccionarPorId($IdDatoEstablec) { 
		$data = self::DB()->select("EXEC HIS_DatosEstablecimientoSeleccionarPorId ?", [$IdDatoEstablec]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleServiciosSeleccionarPorId($IdComprobanteDetalleServicio) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleServiciosSeleccionarPorId ?", [$IdComprobanteDetalleServicio]); 
		return $data; 
	}

	public static function ServicioConsumosHospitalizadosFiltraPorFechasEgresoAdministrativo($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC ServicioConsumosHospitalizadosFiltraPorFechasEgresoAdministrativo ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function TurnosSeleccionarPorIdTipoServicio($IdTipoServicio) { 
		$data = self::DB()->select("EXEC TurnosSeleccionarPorIdTipoServicio ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function AtenInteGrupoHCRespuestaPacienteAgregar($IdPaciente, $ItemRespuesta, $ValorTexto, $ValorNumero, $ValorFecha, $ValorNumeroFin, $ValorFechaFin, $ValorEspecificacion, $EsActivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCRespuestaPacienteAgregar ?,?,?,?,?,?,?,?,?,?", [$IdPaciente, $ItemRespuesta, $ValorTexto, $ValorNumero, $ValorFecha, $ValorNumeroFin, $ValorFechaFin, $ValorEspecificacion, $EsActivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemPlanModificar($IdAtenInteItemPlan, $ItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanModificar ?,?,?", [$IdAtenInteItemPlan, $ItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveUbigeoDetalladoDelHospital($SeleccionaFilaParametro208) { 
		$data = self::DB()->select("EXEC DevuelveUbigeoDetalladoDelHospital ?", [$SeleccionaFilaParametro208]); 
		return $data; 
	}

	public static function FarmaciaFinanciamientosPorTipoFinanciamientoFechaIngreso($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FarmaciaFinanciamientosPorTipoFinanciamientoFechaIngreso ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function SeleccionaDatosCajeroConexion($IdEmpleado) { 
		$data = self::DB()->select("EXEC SeleccionaDatosCajeroConexion ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function AtencionesAgregar($HoraIngreso, $FechaIngreso, $IdTipoServicio, $IdPaciente, $IdTipoCondicionALEstab, $FechaEgresoAdministrativo, $IdCamaEgreso, $IdCamaIngreso, $IdServicioEgreso, $IdTipoAlta, $IdCondicionAlta, $IdTipoEdad, $IdOrigenAtencion, $IdDestinoAtencion, $HoraEgresoAdministrativo, $IdTipoCondicionAlServicio, $HoraEgreso, $FechaEgreso, $IdMedicoEgreso, $Edad, $IdEspecialidadMedico, $IdMedicoIngreso, $IdServicioIngreso, $IdTipoGravedad, $IdCuentaAtencion, $idFormaPago, $IdUsuarioAuditoria, $idFuenteFinanciamiento, $idEstadoAtencion, $EsPacienteExterno, $idSunasaPacienteHistorico, $HoraInicioAtencion, $EpsPorcentaje) { 
		$data = self::DB()->select("EXEC AtencionesAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$HoraIngreso, $FechaIngreso, $IdTipoServicio, $IdPaciente, $IdTipoCondicionALEstab, $FechaEgresoAdministrativo, $IdCamaEgreso, $IdCamaIngreso, $IdServicioEgreso, $IdTipoAlta, $IdCondicionAlta, $IdTipoEdad, $IdOrigenAtencion, $IdDestinoAtencion, $HoraEgresoAdministrativo, $IdTipoCondicionAlServicio, $HoraEgreso, $FechaEgreso, $IdMedicoEgreso, $Edad, $IdEspecialidadMedico, $IdMedicoIngreso, $IdServicioIngreso, $IdTipoGravedad, $IdCuentaAtencion, $idFormaPago, $IdUsuarioAuditoria, $idFuenteFinanciamiento, $idEstadoAtencion, $EsPacienteExterno, $idSunasaPacienteHistorico, $HoraInicioAtencion, $EpsPorcentaje]); 
		return $data; 
	}

	public static function FuentesFinanciamientoTarifasEliminaPorIdFuenteFinanciamiento($IdFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoTarifasEliminaPorIdFuenteFinanciamiento ?", [$IdFuenteFinanciamiento]); 
		return $data; 
	}

	public static function DevuelveListaMedicosSegunServicio($IdServicioHospital) { 
		$data = self::DB()->select("EXEC DevuelveListaMedicosSegunServicio ?", [$IdServicioHospital]); 
		return $data; 
	}

	public static function AtenIntePlanCrecimientoPacienteEliminar($IdPlanCrecimientoPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecimientoPacienteEliminar ?,?", [$IdPlanCrecimientoPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosEliminar($IdSubclasificacionDx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosEliminar ?,?", [$IdSubclasificacionDx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasActualizarIdMovimiento($IdHistoriaSolicitada, $IdEstadoRegistro, $Seleccionar, $IdMovimientoHistoria) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasActualizarIdMovimiento ?,?,?,?", [$IdHistoriaSolicitada, $IdEstadoRegistro, $Seleccionar, $IdMovimientoHistoria]); 
		return $data; 
	}

	public static function TiposDocIdentidadSeleccionarTodosIncSinTipoDoc() { 
		$data = self::DB()->select("EXEC TiposDocIdentidadSeleccionarTodosIncSinTipoDoc ", []); 
		return $data; 
	}

	public static function farmInventarioAgregar($idAlmacen, $numeroInventario, $FechaCierre, $FechaCreacion, $FechaModificacion, $idEstadoInventario, $idUsuario, $idTipoInventario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioAgregar ?,?,?,?,?,?,?,?,?", [$idAlmacen, $numeroInventario, $FechaCierre, $FechaCreacion, $FechaModificacion, $idEstadoInventario, $idUsuario, $idTipoInventario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Enfermeria_TratamientoDosisAgregar($IdCuentaAtencion, $IdVisita, $IdDiaVisita, $IdReceta, $IdItem, $Dosis, $DatoProrenata, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_TratamientoDosisAgregar ?,?,?,?,?,?,?,?", [$IdCuentaAtencion, $IdVisita, $IdDiaVisita, $IdReceta, $IdItem, $Dosis, $DatoProrenata, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosModificar($Descripcion, $Codigo, $Tipo, $IdParametro, $ValorFloat, $ValorInt, $ValorTexto, $grupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ParametrosModificar ?,?,?,?,?,?,?,?,?", [$Descripcion, $Codigo, $Tipo, $IdParametro, $ValorFloat, $ValorInt, $ValorTexto, $grupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ServEstablecimientoEliminar($IdEstablecimiento, $IdServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_ServEstablecimientoEliminar ?,?,?", [$IdEstablecimiento, $IdServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function atencionesFiltrarObservacionEmergencia($lcFiltro) { 
		$data = self::DB()->select("EXEC atencionesFiltrarObservacionEmergencia ?", [$lcFiltro]); 
		return $data; 
	}

	public static function AtenInteListarDesarrolloPacientePendientesDet($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarDesarrolloPacientePendientesDet ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function ServiciosSeleccionarPorTipo($IdTipoServicio) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarPorTipo ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function PacientesSePuedeEliminar($IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesSePuedeEliminar ?", [$IdPaciente]); 
		return $data; 
	}

	public static function LabRecuperaResultados_ReaP($IdAnalisis, $IdOrden) { 
		$data = self::DB()->select("EXEC LabRecuperaResultados_ReaP ?,?", [$IdAnalisis, $IdOrden]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarPorMovnumero($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarPorMovnumero ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function HIS_DatosEstablecimientoModificar($IdDatoEstablec, $IdEstablecimiento, $Color, $Turnos, $UltimoNroFormatoHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DatosEstablecimientoModificar ?,?,?,?,?,?", [$IdDatoEstablec, $IdEstablecimiento, $Color, $Turnos, $UltimoNroFormatoHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantesDetalleBienesInsumosSeleccionarPorId($IdComprobanteDetalleBienes) { 
		$data = self::DB()->select("EXEC CajaComprobantesDetalleBienesInsumosSeleccionarPorId ?", [$IdComprobanteDetalleBienes]); 
		return $data; 
	}

	public static function ServicioParteDiario($FechaInicio, $FechaFin, $idCaja, $idTurno, $idCajero) { 
		$data = self::DB()->select("EXEC ServicioParteDiario ?,?,?,?,?", [$FechaInicio, $FechaFin, $idCaja, $idTurno, $idCajero]); 
		return $data; 
	}

	public static function TurnosSeleccionarPorIdentificador($IdTurno) { 
		$data = self::DB()->select("EXEC TurnosSeleccionarPorIdentificador ?", [$IdTurno]); 
		return $data; 
	}

	public static function ListarReceta() { 
		$data = self::DB()->select("EXEC ListarReceta ", []); 
		return $data; 
	}

	public static function AtenInteItemPlanEliminar($IdAtenInteItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanEliminar ?,?", [$IdAtenInteItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SP_CQX_DiagnosticoXCodigoCIE10($codigo) { 
		$data = self::DB()->select("EXEC SP_CQX_DiagnosticoXCodigoCIE10 ?", [$codigo]); 
		return $data; 
	}

	public static function FarmaciaFinanciamientosPorTipoFinanciamientoFechaEgresoMedico($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FarmaciaFinanciamientosPorTipoFinanciamientoFechaEgresoMedico ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function SeleccionaDatosCajero($IdCajero) { 
		$data = self::DB()->select("EXEC SeleccionaDatosCajero ?", [$IdCajero]); 
		return $data; 
	}

	public static function AtencionesActualizarEdadPorTipoEdad() { 
		$data = self::DB()->select("EXEC AtencionesActualizarEdadPorTipoEdad ", []); 
		return $data; 
	}

	public static function FuentesFinanciamientoTarifasAgregarPorIdFuenteFinanciamiento($IdFuenteFinanciamiento, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoTarifasAgregarPorIdFuenteFinanciamiento ?,?", [$IdFuenteFinanciamiento, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function ReportePacientesConsultaExterna($id) { 
		$data = self::DB()->select("EXEC ReportePacientesConsultaExterna ?", [$id]); 
		return $data; 
	}

	public static function DiagnosticosEliminar($IdDiagnostico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosEliminar ?,?", [$IdDiagnostico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanCrecimientoPacienteAgregar($IdPlanIntegralPaciente, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecimientoPacienteAgregar ?,?,?,?,?,?,?,?,?", [$IdPlanIntegralPaciente, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroSesion, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosAgregar($IdTipoServicio, $IdClasificacionDx, $Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosAgregar ?,?,?,?,?", [$IdTipoServicio, $IdClasificacionDx, $Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionAgregar_X($TotalPorPagar, $IdEstado, $TotalPagado, $TotalAsegurado, $TotalExonerado, $HoraCierre, $FechaCierre, $HoraApertura, $FechaApertura, $IdPaciente, $FechaCreacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionAgregar_X ?,?,?,?,?,?,?,?,?,?,?,?", [$TotalPorPagar, $IdEstado, $TotalPagado, $TotalAsegurado, $TotalExonerado, $HoraCierre, $FechaCierre, $HoraApertura, $FechaApertura, $IdPaciente, $FechaCreacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposDocIdentidadSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposDocIdentidadSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmInventarioModificar($idInventario, $idAlmacen, $numeroInventario, $FechaCierre, $FechaCreacion, $FechaModificacion, $idEstadoInventario, $idUsuario, $idTipoInventario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioModificar ?,?,?,?,?,?,?,?,?,?", [$idInventario, $idAlmacen, $numeroInventario, $FechaCierre, $FechaCreacion, $FechaModificacion, $idEstadoInventario, $idUsuario, $idTipoInventario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ConsultaFechaEgresoEnCEparaLosQtienenDx() { 
		$data = self::DB()->select("EXEC ConsultaFechaEgresoEnCEparaLosQtienenDx ", []); 
		return $data; 
	}

	public static function ParametrosGrupos() { 
		$data = self::DB()->select("EXEC ParametrosGrupos ", []); 
		return $data; 
	}

	public static function AtencionesLabSinDxSinCptAgregar($idAtencion, $Grupo, $SubGrupo, $lab, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesLabSinDxSinCptAgregar ?,?,?,?,?", [$idAtencion, $Grupo, $SubGrupo, $lab, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ServEstablecimientoAgregar($IdEstablecimiento, $IdServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_ServEstablecimientoAgregar ?,?,?", [$IdEstablecimiento, $IdServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesFiltrarHospitalizacion($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesFiltrarHospitalizacion ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ServiciosSeleccionarPorId($IdServicio) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarPorId ?", [$IdServicio]); 
		return $data; 
	}

	public static function PacientesFiltrarTodosSoloHistoriasDefinitivas($NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $segundoNombre, $idDocIdentidad, $NroDocumento) { 
		$data = self::DB()->select("EXEC PacientesFiltrarTodosSoloHistoriasDefinitivas ?,?,?,?,?,?,?", [$NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $segundoNombre, $idDocIdentidad, $NroDocumento]); 
		return $data; 
	}

	public static function LabRecuperaResultados_Obs($IdAnalisis, $IdOrden) { 
		$data = self::DB()->select("EXEC LabRecuperaResultados_Obs ?,?", [$IdAnalisis, $IdOrden]); 
		return $data; 
	}

	public static function LabResultadoPorItemsSeleccionarPorPaciente($idPaciente, $idItem) { 
		$data = self::DB()->select("EXEC LabResultadoPorItemsSeleccionarPorPaciente ?,?", [$idPaciente, $idItem]); 
		return $data; 
	}

	public static function HIS_DatosEstablecimientoEliminar($IdDatoEstablec, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DatosEstablecimientoEliminar ?,?", [$IdDatoEstablec, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosSeleccionarPorFiltro($Filtro, $Order) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosSeleccionarPorFiltro ?,?", [$Filtro, $Order]); 
		return $data; 
	}

	public static function ServicioConsolidado($idCaja, $FechaInicio, $FechaFin, $idTurno, $idCajero) { 
		$data = self::DB()->select("EXEC ServicioConsolidado ?,?,?,?,?", [$idCaja, $FechaInicio, $FechaFin, $idTurno, $idCajero]); 
		return $data; 
	}

	public static function TurnosSeleccionarPorId($IdTurno) { 
		$data = self::DB()->select("EXEC TurnosSeleccionarPorId ?", [$IdTurno]); 
		return $data; 
	}

	public static function CamasProgramadasPorAnio($lnAnio, $lbSoloHospitalizacion) { 
		$data = self::DB()->select("EXEC CamasProgramadasPorAnio ?,?", [$lnAnio, $lbSoloHospitalizacion]); 
		return $data; 
	}

	public static function Enfermeria_CatalogoDominiosSeleccionar() { 
		$data = self::DB()->select("EXEC Enfermeria_CatalogoDominiosSeleccionar ", []); 
		return $data; 
	}

	public static function FarmInventarioSeleccionarXdocumentoGeneral($Documento, $lnIdAlmacenDestino) { 
		$data = self::DB()->select("EXEC FarmInventarioSeleccionarXdocumentoGeneral ?,?", [$Documento, $lnIdAlmacenDestino]); 
		return $data; 
	}

	public static function FarmaciaFinanciamientosPorNroCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FarmaciaFinanciamientosPorNroCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FuentesFinanciamientosDevuelveIdTipoConceptoFarmacia($idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientosDevuelveIdTipoConceptoFarmacia ?", [$idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function AtencionesActualizaIdPaciente($IdCuentaAtencion, $IdPaciente) { 
		$data = self::DB()->select("EXEC AtencionesActualizaIdPaciente ?,?", [$IdCuentaAtencion, $IdPaciente]); 
		return $data; 
	}

	public static function FuentesFinanciamientoTarifasAgregar($IdFuenteFinanciamiento, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoTarifasAgregar ?,?", [$IdFuenteFinanciamiento, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function EstablecimientosXidentificador($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC EstablecimientosXidentificador ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function usp_listar_tipo_documento($sTidCod) { 
		$data = self::DB()->select("EXEC usp_listar_tipo_documento ?", [$sTidCod]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionAgregar($TotalPorPagar, $IdEstado, $TotalPagado, $TotalAsegurado, $TotalExonerado, $HoraCierre, $FechaCierre, $HoraApertura, $FechaApertura, $IdPaciente, $FechaCreacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$TotalPorPagar, $IdEstado, $TotalPagado, $TotalAsegurado, $TotalExonerado, $HoraCierre, $FechaCierre, $HoraApertura, $FechaApertura, $IdPaciente, $FechaCreacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposDocIdentidadSeleccionarPorId($IdDocIdentidad) { 
		$data = self::DB()->select("EXEC TiposDocIdentidadSeleccionarPorId ?", [$IdDocIdentidad]); 
		return $data; 
	}

	public static function farmInventarioEliminar($idInventario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioEliminar ?,?", [$idInventario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosGenerarNroAgrupadorMovimientos() { 
		$data = self::DB()->select("EXEC ParametrosGenerarNroAgrupadorMovimientos ", []); 
		return $data; 
	}

	public static function AtencionesLabSinDxSinCptEliminar($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesLabSinDxSinCptEliminar ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function His_EstablecimientosEliminar($IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC His_EstablecimientosEliminar ?,?", [$IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesFiltrarEmergencia($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesFiltrarEmergencia ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ServiciosSeleccionarJerarquia($IdTipoServicio) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarJerarquia ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function PacientesFiltrarTodos($NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $segundoNombre, $idDocIdentidad, $NroDocumento, $FichaFamiliar) { 
		$data = self::DB()->select("EXEC PacientesFiltrarTodos ?,?,?,?,?,?,?,?", [$NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $segundoNombre, $idDocIdentidad, $NroDocumento, $FichaFamiliar]); 
		return $data; 
	}

	public static function LabRecojeExamenSeleccionarTodos() { 
		$data = self::DB()->select("EXEC LabRecojeExamenSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CuentaPruebas1($IdProducto, $FechaInicial, $FechaFinal, $idTipoServicio) { 
		$data = self::DB()->select("EXEC CuentaPruebas1 ?,?,?,?", [$IdProducto, $FechaInicial, $FechaFinal, $idTipoServicio]); 
		return $data; 
	}

	public static function HIS_DatosEstablecimientoAgregar($IdEstablecimiento, $Color, $Turnos, $UltimoNroFormatoHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DatosEstablecimientoAgregar ?,?,?,?,?", [$IdEstablecimiento, $Color, $Turnos, $UltimoNroFormatoHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosResumenSeleccionarPorFiltro($Filtro, $Order) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosResumenSeleccionarPorFiltro ?,?", [$Filtro, $Order]); 
		return $data; 
	}

	public static function ServicioBoletasPorIdPacienteIdCuenta($idPaciente, $idCuentaAtencion) { 
		$data = self::DB()->select("EXEC ServicioBoletasPorIdPacienteIdCuenta ?,?", [$idPaciente, $idCuentaAtencion]); 
		return $data; 
	}

	public static function TurnosSeleccionarPorEspecialidad($IdEspecialidad) { 
		$data = self::DB()->select("EXEC TurnosSeleccionarPorEspecialidad ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function CamasMovimientosSeleccionarPorServicioAnioMes($Anio, $Mes, $idServicio) { 
		$data = self::DB()->select("EXEC CamasMovimientosSeleccionarPorServicioAnioMes ?,?,?", [$Anio, $Mes, $idServicio]); 
		return $data; 
	}

	public static function EmergenciaTipoAgenteAGANSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaTipoAgenteAGANSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmInventarioSeleccionarXdocumento($Documento, $lnIdAlmacenDestino) { 
		$data = self::DB()->select("EXEC FarmInventarioSeleccionarXdocumento ?,?", [$Documento, $lnIdAlmacenDestino]); 
		return $data; 
	}

	public static function FarmaciaFinanciamientosPorFuenteFinanciamientoFechaLiquidacion($FechaInicio, $FechaFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC FarmaciaFinanciamientosPorFuenteFinanciamientoFechaLiquidacion ?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function FuentesFinanciamientoModificar($Descripcion, $IdFuenteFinanciamiento, $idTipoConceptoFarmacia, $UtilizadoEn, $CodigoFuenteFinanciamientoSEM, $idAreaTramitaSeguros, $EsUsadoEnCaja, $CodigoHIS, $IdUsuarioAuditoria, $IdTipoFinanciador, $Codigo, $TieneEPS, $usadoEnFUnidosis, $CuentaParaUnidosis) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Descripcion, $IdFuenteFinanciamiento, $idTipoConceptoFarmacia, $UtilizadoEn, $CodigoFuenteFinanciamientoSEM, $idAreaTramitaSeguros, $EsUsadoEnCaja, $CodigoHIS, $IdUsuarioAuditoria, $IdTipoFinanciador, $Codigo, $TieneEPS, $usadoEnFUnidosis, $CuentaParaUnidosis]); 
		return $data; 
	}

	public static function AtencionesActualizaCreditoHospitalario($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesActualizaCreditoHospitalario ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function reporte_cabeceraInsertar($nroCuenta, $Paciente) { 
		$data = self::DB()->select("EXEC reporte_cabeceraInsertar ?,?", [$nroCuenta, $Paciente]); 
		return $data; 
	}

	public static function sp_upgraddiagrams() { 
		$data = self::DB()->select("EXEC sp_upgraddiagrams ", []); 
		return $data; 
	}

	public static function EstablecimientosXid($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC EstablecimientosXid ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function FactOrdenesBienesEliminar($idOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesEliminar ?,?", [$idOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposTarifaCptSeleccionarPorId($idTipoTarifa) { 
		$data = self::DB()->select("EXEC TiposTarifaCptSeleccionarPorId ?", [$idTipoTarifa]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionActualizarIdEstado($IdEstado, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionActualizarIdEstado ?,?", [$IdEstado, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposDocIdentidadModificar($Descripcion, $IdDocIdentidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposDocIdentidadModificar ?,?,?", [$Descripcion, $IdDocIdentidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmInventarioDevuelveListaInventarios() { 
		$data = self::DB()->select("EXEC farmInventarioDevuelveListaInventarios ", []); 
		return $data; 
	}

	public static function pa_CQxRevertirAdmisionMQ($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC pa_CQxRevertirAdmisionMQ ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function ParametrosEliminar($IdParametro, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ParametrosEliminar ?,?", [$IdParametro, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesLabSinDxSinCptSeleccionarPorId($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesLabSinDxSinCptSeleccionarPorId ?", [$idAtencion]); 
		return $data; 
	}

	public static function usp_listar_paciente($sTipDoc, $sNroDoc, $sApePat, $sApeMat, $sNroHis, $sFechaNac) { 
		$data = self::DB()->select("EXEC usp_listar_paciente ?,?,?,?,?,?", [$sTipDoc, $sNroDoc, $sApePat, $sApeMat, $sNroHis, $sFechaNac]); 
		return $data; 
	}

	public static function AtencionesFiltrarConsultaExterna($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesFiltrarConsultaExterna ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ServiciosSeleccionarIdTipoServicio2y3() { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarIdTipoServicio2y3 ", []); 
		return $data; 
	}

	public static function PerinatalAtencionDiagnosticosSeleccionarPorId($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiagnosticosSeleccionarPorId ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function LabRecojeExamenSeleccionarPorId($idRecojeExamen) { 
		$data = self::DB()->select("EXEC LabRecojeExamenSeleccionarPorId ?", [$idRecojeExamen]); 
		return $data; 
	}

	public static function AuditoriaFiltrarIdListItem($idListItem) { 
		$data = self::DB()->select("EXEC AuditoriaFiltrarIdListItem ?", [$idListItem]); 
		return $data; 
	}

	public static function generadorNroHistoriaClinicaActualizaNroAutomaticoDeHistoriaClinica() { 
		$data = self::DB()->select("EXEC generadorNroHistoriaClinicaActualizaNroAutomaticoDeHistoriaClinica ", []); 
		return $data; 
	}

	public static function CatalogoBienesInsumosFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ServicioBoletasPorFechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC ServicioBoletasPorFechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function TurnosModificar($IdEspecialidad, $Codigo, $IdTipoServicio, $HoraFin, $HoraInicio, $Descripcion, $IdTurno, $idTipoActividades, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TurnosModificar ?,?,?,?,?,?,?,?,?", [$IdEspecialidad, $Codigo, $IdTipoServicio, $HoraFin, $HoraInicio, $Descripcion, $IdTurno, $idTipoActividades, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasMovimientosSeleccionarPorCama($IdCama) { 
		$data = self::DB()->select("EXEC CamasMovimientosSeleccionarPorCama ?", [$IdCama]); 
		return $data; 
	}

	public static function EmergenciaSeguridadSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaSeguridadSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmDevuelveSaldosSegunAlmacenProductoLote($idAlmacen, $idProducto, $lote, $fechaVencimiento, $idTipoSalidaBienInsumo) { 
		$data = self::DB()->select("EXEC farmDevuelveSaldosSegunAlmacenProductoLote ?,?,?,?,?", [$idAlmacen, $idProducto, $lote, $fechaVencimiento, $idTipoSalidaBienInsumo]); 
		return $data; 
	}

	public static function PerinatalAtencionIndicadoresVacunasNeumococoRatavirus($FechaReporte, $IdAtenInteItemPlan, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses) { 
		$data = self::DB()->select("EXEC PerinatalAtencionIndicadoresVacunasNeumococoRatavirus ?,?,?,?,?,?,?", [$FechaReporte, $IdAtenInteItemPlan, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses]); 
		return $data; 
	}

	public static function FuentesFinanciamientoFiltrarTodos() { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoFiltrarTodos ", []); 
		return $data; 
	}

	public static function AtencionesActivasFiltraXanioIngreso($lnAnio) { 
		$data = self::DB()->select("EXEC AtencionesActivasFiltraXanioIngreso ?", [$lnAnio]); 
		return $data; 
	}

	public static function PacientesMovimientosEliminar($IdCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesMovimientosEliminar ?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function sp_helpdiagrams($diagramname, $owner_id) { 
		$data = self::DB()->select("EXEC sp_helpdiagrams ?,?", [$diagramname, $owner_id]); 
		return $data; 
	}

	public static function EstablecimientosXcodigo($codigo) { 
		$data = self::DB()->select("EXEC EstablecimientosXcodigo ?", [$codigo]); 
		return $data; 
	}

	public static function EspecialidadesEliminar($IdEspecialidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EspecialidadesEliminar ?,?", [$IdEspecialidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionActualizaImportes($IdCuentaAtencion, $TotalExonerado, $TotalAsegurado, $TotalPagado, $totalPorPagar) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionActualizaImportes ?,?,?,?,?", [$IdCuentaAtencion, $TotalExonerado, $TotalAsegurado, $TotalPagado, $totalPorPagar]); 
		return $data; 
	}

	public static function TiposDocIdentidadFiltrarTodos() { 
		$data = self::DB()->select("EXEC TiposDocIdentidadFiltrarTodos ", []); 
		return $data; 
	}

	public static function ProControlDatoSeleccionarPorId($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProControlDatoSeleccionarPorId ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function pa_CQxDiagnosticosProcedimientosMQ($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC pa_CQxDiagnosticosProcedimientosMQ ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function ParametrosAgregar($Descripcion, $Codigo, $Tipo, $ValorFloat, $ValorInt, $ValorTexto, $grupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ParametrosAgregar ?,?,?,?,?,?,?,?", [$Descripcion, $Codigo, $Tipo, $ValorFloat, $ValorInt, $ValorTexto, $grupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesSeleccionarPorIdPaciente($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesSeleccionarPorIdPaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function usp_RegCitas_Minsa($fecha, $hora, $medcod, $codcon, $codups, $pachis, $pacnam) { 
		$data = self::DB()->select("EXEC usp_RegCitas_Minsa ?,?,?,?,?,?,?", [$fecha, $hora, $medcod, $codcon, $codups, $pachis, $pacnam]); 
		return $data; 
	}

	public static function AtencionesFiltra($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesFiltra ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ServiciosSeleccionarEmergenciaPorEspecialidad($Especialidad) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarEmergenciaPorEspecialidad ?", [$Especialidad]); 
		return $data; 
	}

	public static function PerinatalAtencionDiagnosticosModificar($idPerinatalAtencion, $idModulo, $idLista, $idDiagnostico, $CodigoHIS, $idAtencion, $labConfHIS, $IdSubclasificacionDx, $IdClasificacionDx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiagnosticosModificar ?,?,?,?,?,?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $idLista, $idDiagnostico, $CodigoHIS, $idAtencion, $labConfHIS, $IdSubclasificacionDx, $IdClasificacionDx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabRecojeExamenSeleccionaPorID($IdRecojeExamen) { 
		$data = self::DB()->select("EXEC LabRecojeExamenSeleccionaPorID ?", [$IdRecojeExamen]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosHospPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosHospPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesXpaquete($IdFactPaquete) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesXpaquete ?", [$IdFactPaquete]); 
		return $data; 
	}

	public static function constanciasActualizaIDENT($IdentNuevo) { 
		$data = self::DB()->select("EXEC constanciasActualizaIDENT ?", [$IdentNuevo]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorIdMQ($IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorIdMQ ?", [$IdPaciente]); 
		return $data; 
	}

	public static function TurnosEliminar($IdTurno, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TurnosEliminar ?,?", [$IdTurno, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasMovimientosEliminarPorCama($IdCama, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CamasMovimientosEliminarPorCama ?,?", [$IdCama, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmergenciaRelacionAgresorVictimaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaRelacionAgresorVictimaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmDevuelveSaldosSegunAlmacenProducto($idAlmacen, $idProducto) { 
		$data = self::DB()->select("EXEC farmDevuelveSaldosSegunAlmacenProducto ?,?", [$idAlmacen, $idProducto]); 
		return $data; 
	}

	public static function PerinatalAtencionIndicadoresCREDCompleto($FechaReporte, $IdAtenInteItemPlan, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses) { 
		$data = self::DB()->select("EXEC PerinatalAtencionIndicadoresCREDCompleto ?,?,?,?,?,?,?", [$FechaReporte, $IdAtenInteItemPlan, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses]); 
		return $data; 
	}

	public static function FuentesFinanciamientoEliminar($IdFuenteFinanciamiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoEliminar ?,?", [$IdFuenteFinanciamiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesConsultaExternaPorFechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC AtencionesConsultaExternaPorFechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovElimXatencion($idCorrelativo, $idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovElimXatencion ?,?", [$idCorrelativo, $idAtencion]); 
		return $data; 
	}

	public static function sp_helpdiagramdefinition($diagramname, $owner_id) { 
		$data = self::DB()->select("EXEC sp_helpdiagramdefinition ?,?", [$diagramname, $owner_id]); 
		return $data; 
	}

	public static function EstablecimientosSinRENAESenSIS() { 
		$data = self::DB()->select("EXEC EstablecimientosSinRENAESenSIS ", []); 
		return $data; 
	}

	public static function CQxProgramacionSalaSelPorFechayServicio($Fecha, $IdServicio) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaSelPorFechayServicio ?,?", [$Fecha, $IdServicio]); 
		return $data; 
	}

	public static function EspecialidadesAgregar($Nombre, $IdDepartamento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EspecialidadesAgregar ?,?,?", [$Nombre, $IdDepartamento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaRequeridaFechaSolicitud($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaRequeridaFechaSolicitud ?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function TiposCondicionRecienNacidoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCondicionRecienNacidoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ProControlDatoModificar($IdPrograma, $IdProCabecera, $IdControl, $IdControlDato, $ControlDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProControlDatoModificar ?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdControlDato, $ControlDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxPSObtenerPaciente($lcSala, $lsCad, $lcFecha) { 
		$data = self::DB()->select("EXEC pa_CQxPSObtenerPaciente ?,?,?", [$lcSala, $lsCad, $lcFecha]); 
		return $data; 
	}

	public static function ParametrosActualizaValorTextoXid($idParametro, $valorTexto) { 
		$data = self::DB()->select("EXEC ParametrosActualizaValorTextoXid ?,?", [$idParametro, $valorTexto]); 
		return $data; 
	}

	public static function LabResultadoSeleccionarPorIdporCpt($CodigoCpt, $idOrden) { 
		$data = self::DB()->select("EXEC LabResultadoSeleccionarPorIdporCpt ?,?", [$CodigoCpt, $idOrden]); 
		return $data; 
	}

	public static function ConsultaFactCatalogoServiciosXSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ConsultaFactCatalogoServiciosXSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ReporteSeleccionaTodoContenido($NombreTabla) { 
		$data = self::DB()->select("EXEC ReporteSeleccionaTodoContenido ?", [$NombreTabla]); 
		return $data; 
	}

	public static function ServiciosSeleccionarConsultoriosPorEspecialidad($IdEspecialidad) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarConsultoriosPorEspecialidad ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function PerinatalAtencionDiagnosticosEliminarXidAtencion($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiagnosticosEliminarXidAtencion ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabIngresaResultados($FechaResultado, $IdOrden, $ResultadoAnalisis, $ObservacionResultado, $IdUsuario, $RealizaAnalisis, $IdAnalisis) { 
		$data = self::DB()->select("EXEC LabIngresaResultados ?,?,?,?,?,?,?", [$FechaResultado, $IdOrden, $ResultadoAnalisis, $ObservacionResultado, $IdUsuario, $RealizaAnalisis, $IdAnalisis]); 
		return $data; 
	}

	public static function CatalogoServiciosHospPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC CatalogoServiciosHospPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesXidPaquete($IdPaquete) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesXidPaquete ?", [$IdPaquete]); 
		return $data; 
	}

	public static function constanciasMuestraUltimoIDENT() { 
		$data = self::DB()->select("EXEC constanciasMuestraUltimoIDENT ", []); 
		return $data; 
	}

	public static function pa_UsuarioRegRecPostAnestesica($IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_UsuarioRegRecPostAnestesica ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function TurnosAgregar($IdEspecialidad, $Codigo, $IdTipoServicio, $HoraFin, $HoraInicio, $Descripcion, $idTipoActividades, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TurnosAgregar ?,?,?,?,?,?,?,?", [$IdEspecialidad, $Codigo, $IdTipoServicio, $HoraFin, $HoraInicio, $Descripcion, $idTipoActividades, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasMovimientosAgregar($IdCama, $IdServicio, $fechaIngreso, $fechaSalida, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CamasMovimientosAgregar ?,?,?,?,?", [$IdCama, $IdServicio, $fechaIngreso, $fechaSalida, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmergenciaPosicionLesionadoALABSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaPosicionLesionadoALABSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmDevuelveSaldosSegunAlmacen($IdAlmacen, $Orden, $Filtro) { 
		$data = self::DB()->select("EXEC FarmDevuelveSaldosSegunAlmacen ?,?,?", [$IdAlmacen, $Orden, $Filtro]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaXidPerinatalAtencion($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaXidPerinatalAtencion ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function FuentesFinanciamientoSoloParticular() { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoSoloParticular ", []); 
		return $data; 
	}

	public static function AtencionesCEseleccionarPorFechaServicioMedicoCuenta($lnIdCuentaAtencion, $lnIdMedicoIngreso, $lnIdServicioIngreso, $lcFechaIngreso) { 
		$data = self::DB()->select("EXEC AtencionesCEseleccionarPorFechaServicioMedicoCuenta ?,?,?,?", [$lnIdCuentaAtencion, $lnIdMedicoIngreso, $lnIdServicioIngreso, $lcFechaIngreso]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovEliminar($idCorrelativo) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovEliminar ?", [$idCorrelativo]); 
		return $data; 
	}

	public static function sp_creatediagram($diagramname, $owner_id, $version, $definition) { 
		$data = self::DB()->select("EXEC sp_creatediagram ?,?,?,?", [$diagramname, $owner_id, $version, $definition]); 
		return $data; 
	}

	public static function EstablecimientosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EstablecimientosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ConsultaRecetaCabeceraAutomatica($IdCuentaAtencion, $IdReceta, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC ConsultaRecetaCabeceraAutomatica ?,?,?", [$IdCuentaAtencion, $IdReceta, $IdComprobantePago]); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaRequeridaFechaSolDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaRequeridaFechaSolDesdeHasta ?,?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function TiposCondicionRecienNacidoSeleccionarPorId($IdCondicionRN) { 
		$data = self::DB()->select("EXEC TiposCondicionRecienNacidoSeleccionarPorId ?", [$IdCondicionRN]); 
		return $data; 
	}

	public static function ProControlDatoEliminarTodo($IdPrograma, $IdProCabecera, $IdControl, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProControlDatoEliminarTodo ?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxProgramacionSalaSeleccionarPorID($IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_CQxProgramacionSalaSeleccionarPorID ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function MovimientosFormatosHistoriaClinicaEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MovimientosFormatosHistoriaClinicaEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioXfechas($IdProducto, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioXfechas ?,?,?", [$IdProducto, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function ConsultaPreVentaXfarmMovimientoVentas($Texto2, $Texto1) { 
		$data = self::DB()->select("EXEC ConsultaPreVentaXfarmMovimientoVentas ?,?", [$Texto2, $Texto1]); 
		return $data; 
	}

	public static function RetornaNombreDeServidor() { 
		$data = self::DB()->select("EXEC RetornaNombreDeServidor ", []); 
		return $data; 
	}

	public static function ServiciosXnombreIdServicio($Nombre, $IdServicio) { 
		$data = self::DB()->select("EXEC ServiciosXnombreIdServicio ?,?", [$Nombre, $IdServicio]); 
		return $data; 
	}

	public static function PerinatalAtencionDiagnosticosEliminar($idPerinatalAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiagnosticosEliminar ?,?", [$idPerinatalAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabImprimeResultados($IdAnalisis, $IdOrden, $ResultadoAnalisis, $ObservacionResultado, $IdUsuario) { 
		$data = self::DB()->select("EXEC LabImprimeResultados ?,?,?,?,?", [$IdAnalisis, $IdOrden, $ResultadoAnalisis, $ObservacionResultado, $IdUsuario]); 
		return $data; 
	}

	public static function ServiciosDondeEstuvoElPacienteCE($idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosDondeEstuvoElPacienteCE ?", [$idAtencion]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesParaCaja($IdFactPaquete, $mi_DebeConsiderarPaquete) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesParaCaja ?,?", [$IdFactPaquete, $mi_DebeConsiderarPaquete]); 
		return $data; 
	}

	public static function EstanciaHospitalariaSeleccionarPorId($IdEstanciaHospitalaria) { 
		$data = self::DB()->select("EXEC EstanciaHospitalariaSeleccionarPorId ?", [$IdEstanciaHospitalaria]); 
		return $data; 
	}

	public static function pa_UsuarioRegCirujano($IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_UsuarioRegCirujano ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function HistoriasMovimientos($IdPaciente) { 
		$data = self::DB()->select("EXEC HistoriasMovimientos ?", [$IdPaciente]); 
		return $data; 
	}

	public static function FuenteFinanciamientoSeleccionarPorIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC FuenteFinanciamientoSeleccionarPorIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function EmergenciaLugarEventoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaLugarEventoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmDevuelveSaldosConSinLotesPorAlmacen($IdAlmacen, $Orden, $Reporte, $Filtro) { 
		$data = self::DB()->select("EXEC FarmDevuelveSaldosConSinLotesPorAlmacen ?,?,?,?", [$IdAlmacen, $Orden, $Reporte, $Filtro]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaXIdAtencion($lnIdAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaXIdAtencion ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function FuentesFinanciamientoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtencionesCEseleccionarPorFechaServicioMedico($lnIdMedicoIngreso, $lnIdServicioIngreso, $lcFechaIngreso) { 
		$data = self::DB()->select("EXEC AtencionesCEseleccionarPorFechaServicioMedico ?,?,?", [$lnIdMedicoIngreso, $lnIdServicioIngreso, $lcFechaIngreso]); 
		return $data; 
	}

	public static function reporte_detalleInsertar($idUsuario, $nroCuenta, $ConsumoDescripcion, $ConsumoImporte) { 
		$data = self::DB()->select("EXEC reporte_detalleInsertar ?,?,?,?", [$idUsuario, $nroCuenta, $ConsumoDescripcion, $ConsumoImporte]); 
		return $data; 
	}

	public static function sp_renamediagram($diagramname, $owner_id, $new_diagramname) { 
		$data = self::DB()->select("EXEC sp_renamediagram ?,?,?", [$diagramname, $owner_id, $new_diagramname]); 
		return $data; 
	}

	public static function EstablecimientosSeleccionarTodoCamposXCodigo($Codigo) { 
		$data = self::DB()->select("EXEC EstablecimientosSeleccionarTodoCamposXCodigo ?", [$Codigo]); 
		return $data; 
	}

	public static function MuerteFetalSeleccionarPorAnioYMes($Anio, $Mes, $Departamento) { 
		$data = self::DB()->select("EXEC MuerteFetalSeleccionarPorAnioYMes ?,?,?", [$Anio, $Mes, $Departamento]); 
		return $data; 
	}

	public static function ConsultarFuentesFinanciamientoXidFuenteFinanciamiento() { 
		$data = self::DB()->select("EXEC ConsultarFuentesFinanciamientoXidFuenteFinanciamiento ", []); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaRequerida($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaRequerida ?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde]); 
		return $data; 
	}

	public static function TiposCondicionRecienNacidoModificar($Descripcion, $IdCondicionRN, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionRecienNacidoModificar ?,?,?", [$Descripcion, $IdCondicionRN, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProControlDatoEliminar($IdPrograma, $IdProCabecera, $IdControl, $IdControlDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProControlDatoEliminar ?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdControlDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxProgramacionSalaListar($OrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC pa_CQxProgramacionSalaListar ?", [$OrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function MovimientosFormatosHistoriaClinicaAgregar($IdPaciente, $FechaMovimiento, $IdMotivo, $Observacion, $IdServicioOrigen, $IdServicioDestino, $NroFolios, $IdEmpleadoArchivo, $IdEmpleadoTransporte, $IdEmpleadoRecepcion, $IdGrupoMovimiento, $IdAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MovimientosFormatosHistoriaClinicaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdPaciente, $FechaMovimiento, $IdMotivo, $Observacion, $IdServicioOrigen, $IdServicioDestino, $NroFolios, $IdEmpleadoArchivo, $IdEmpleadoTransporte, $IdEmpleadoRecepcion, $IdGrupoMovimiento, $IdAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioPORidOrden($idOrden) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioPORidOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function HistoriasSolicitadasXidentificador($IdMovimiento) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasXidentificador ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function RetornaHoraServidorSQLserverFormatoGalenhos() { 
		$data = self::DB()->select("EXEC RetornaHoraServidorSQLserverFormatoGalenhos ", []); 
		return $data; 
	}

	public static function UsuariosRolesModificar($IdEmpleado, $IdRol, $IdUsuarioRol, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC UsuariosRolesModificar ?,?,?,?", [$IdEmpleado, $IdRol, $IdUsuarioRol, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionDiagnosticosAgregar($idPerinatalAtencion, $idModulo, $idLista, $idDiagnostico, $CodigoHIS, $idAtencion, $labConfHIS, $IdSubclasificacionDx, $IdClasificacionDx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiagnosticosAgregar ?,?,?,?,?,?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $idLista, $idDiagnostico, $CodigoHIS, $idAtencion, $labConfHIS, $IdSubclasificacionDx, $IdClasificacionDx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabGruposSeleccionarTodos() { 
		$data = self::DB()->select("EXEC LabGruposSeleccionarTodos ", []); 
		return $data; 
	}

	public static function UsuariosRolesSeleccionarTodasOpciones() { 
		$data = self::DB()->select("EXEC UsuariosRolesSeleccionarTodasOpciones ", []); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesSeleccionarPorIdFactPaquete($IdFactPaquete) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesSeleccionarPorIdFactPaquete ?", [$IdFactPaquete]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarPorCuentaAtencionNoPagados($lcFiltro, $lTipoCatalogo, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarPorCuentaAtencionNoPagados ?,?,?", [$lcFiltro, $lTipoCatalogo, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function pa_UsuarioRegCheqEnfermeria($IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_UsuarioRegCheqEnfermeria ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function MedicosXidEmpleado($IdEmpleado) { 
		$data = self::DB()->select("EXEC MedicosXidEmpleado ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function CamasSeleccionarXdptoServicioEspecialidad($ml_TipoReporte, $lnMes, $ml_lnAnio, $ml_idDepartamento1, $ml_idEspecialidad1, $ml_idServicio1, $ml_idServicio2) { 
		$data = self::DB()->select("EXEC CamasSeleccionarXdptoServicioEspecialidad ?,?,?,?,?,?,?", [$ml_TipoReporte, $lnMes, $ml_lnAnio, $ml_idDepartamento1, $ml_idEspecialidad1, $ml_idServicio1, $ml_idServicio2]); 
		return $data; 
	}

	public static function EmergenciaGrupoOcupacionalALABSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaGrupoOcupacionalALABSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmDevuelveSaldosConLotesSegunAlmacen($IdAlmacen, $Orden, $Filtro) { 
		$data = self::DB()->select("EXEC farmDevuelveSaldosConLotesSegunAlmacen ?,?,?", [$IdAlmacen, $Orden, $Filtro]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaSeleccionarPorIdPerinatalAtencion($IdPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaSeleccionarPorIdPerinatalAtencion ?", [$IdPerinatalAtencion]); 
		return $data; 
	}

	public static function FuentesFinanciamientoSeleccionarSoloConSeguros() { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoSeleccionarSoloConSeguros ", []); 
		return $data; 
	}

	public static function AtencionesCEparaFormatoHIS($idServicioIngreso, $IdMedico, $lcFechaIngreso, $lcFechaAlta, $filtro) { 
		$data = self::DB()->select("EXEC AtencionesCEparaFormatoHIS ?,?,?,?,?", [$idServicioIngreso, $IdMedico, $lcFechaIngreso, $lcFechaAlta, $filtro]); 
		return $data; 
	}

	public static function AtencionesEpisodiosCabeceraSeleccionarPorId($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosCabeceraSeleccionarPorId ?", [$idPaciente]); 
		return $data; 
	}

	public static function sp_alterdiagram($diagramname, $owner_id, $version, $definition) { 
		$data = self::DB()->select("EXEC sp_alterdiagram ?,?,?,?", [$diagramname, $owner_id, $version, $definition]); 
		return $data; 
	}

	public static function EstablecimientosSeleccionarPorId($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC EstablecimientosSeleccionarPorId ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function NacidosVivosSeleccionarPorAnioYMes($Anio, $Mes, $Departamento) { 
		$data = self::DB()->select("EXEC NacidosVivosSeleccionarPorAnioYMes ?,?,?", [$Anio, $Mes, $Departamento]); 
		return $data; 
	}

	public static function ImagSalaVerificaNombre($IdSala, $Sala, $Codigo) { 
		$data = self::DB()->select("EXEC ImagSalaVerificaNombre ?,?,?", [$IdSala, $Sala, $Codigo]); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaReqDesdeHastaFechaSolicitud($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaReqDesdeHastaFechaSolicitud ?,?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function TiposCondicionRecienNacidoEliminar($IdCondicionRN, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionRecienNacidoEliminar ?,?", [$IdCondicionRN, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProControlDatoAgregar($IdPrograma, $IdProCabecera, $IdControl, $IdControlDato, $ControlDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProControlDatoAgregar ?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdControlDato, $ControlDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxObtenerMedicoPs($idPs) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerMedicoPs ?", [$idPs]); 
		return $data; 
	}

	public static function MotivosMovimientoHistoriaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC MotivosMovimientoHistoriaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabResultadosPorItemsSeleccionarPORfiltro($Filtro) { 
		$data = self::DB()->select("EXEC LabResultadosPorItemsSeleccionarPORfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function HistoriasSolicitadasSeleccionarPorTipoFechaRequerimiento($FechaReqIni, $FechaReqFin, $TipoHistoria, $idEmpleado) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSeleccionarPorTipoFechaRequerimiento ?,?,?,?", [$FechaReqIni, $FechaReqFin, $TipoHistoria, $idEmpleado]); 
		return $data; 
	}

	public static function RetornaFechaServidorSQL() { 
		$data = self::DB()->select("EXEC RetornaFechaServidorSQL ", []); 
		return $data; 
	}

	public static function UsuariosRolesElimnaXidEmpleado($lIdEmpleado) { 
		$data = self::DB()->select("EXEC UsuariosRolesElimnaXidEmpleado ?", [$lIdEmpleado]); 
		return $data; 
	}

	public static function PerinatalAtencionProcedimientoOrdenServicioInmunizaciones($idLista, $idAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionProcedimientoOrdenServicioInmunizaciones ?,?", [$idLista, $idAtencion]); 
		return $data; 
	}

	public static function labGruposSeleccionarPorId($idGrupo) { 
		$data = self::DB()->select("EXEC labGruposSeleccionarPorId ?", [$idGrupo]); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarSoloPtoCargaYtipoFinanciamiento($IdPuntoCarga, $lnIdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarSoloPtoCargaYtipoFinanciamiento ?,?", [$IdPuntoCarga, $lnIdTipoFinanciamiento]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesXMesResumen($fechaInicio, $fechaFin, $idPartida, $esMedicamento) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesXMesResumen ?,?,?,?", [$fechaInicio, $fechaFin, $idPartida, $esMedicamento]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarPorCodigo($lcFiltro) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarPorCodigo ?", [$lcFiltro]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorFechasSoloConCuentasPagantes($FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorFechasSoloConCuentasPagantes ?,?", [$FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function MedicosXcodigoPlanilla($CodigoPlanilla) { 
		$data = self::DB()->select("EXEC MedicosXcodigoPlanilla ?", [$CodigoPlanilla]); 
		return $data; 
	}

	public static function HGJ_SP_REPORTE_CONSUMO_TOTAL_FARMACIA($mes, $anio) { 
		$data = self::DB()->select("EXEC HGJ_SP_REPORTE_CONSUMO_TOTAL_FARMACIA ?,?", [$mes, $anio]); 
		return $data; 
	}

	public static function Enfermeria_ConsultarUltimaVisita($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC Enfermeria_ConsultarUltimaVisita ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function DevuelveHIS_SITUACIOporDescripcion() { 
		$data = self::DB()->select("EXEC DevuelveHIS_SITUACIOporDescripcion ", []); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function FuentesFinanciamientoSeleccionarPorTipoFinanciamiento($IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoSeleccionarPorTipoFinanciamiento ?", [$IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function FarmMovimientoNotaIngresoSeleccionarPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FarmMovimientoNotaIngresoSeleccionarPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function AtencionesEpisodiosCabeceraModificar($idPaciente, $idEpisodio, $FechaApertura, $FechaCierre, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosCabeceraModificar ?,?,?,?,?", [$idPaciente, $idEpisodio, $FechaApertura, $FechaCierre, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function sp_dropdiagram($diagramname, $owner_id) { 
		$data = self::DB()->select("EXEC sp_dropdiagram ?,?", [$diagramname, $owner_id]); 
		return $data; 
	}

	public static function DevolucionesMedicamentosXcuentaIdproductoMovNumero($IdCuentaAtencion, $idProducto, $MovNumero) { 
		$data = self::DB()->select("EXEC DevolucionesMedicamentosXcuentaIdproductoMovNumero ?,?,?", [$IdCuentaAtencion, $idProducto, $MovNumero]); 
		return $data; 
	}

	public static function Enfermeria_ConsultaValoresVariableGrafico($IdCuentaAtencion, $IdVariable, $IdVisita) { 
		$data = self::DB()->select("EXEC Enfermeria_ConsultaValoresVariableGrafico ?,?,?", [$IdCuentaAtencion, $IdVariable, $IdVisita]); 
		return $data; 
	}

	public static function ImagSalaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ImagSalaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaReqDesdeHastaFechaSolDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaReqDesdeHastaFechaSolDesdeHasta ?,?,?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function TiposCondicionRecienNacidoAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionRecienNacidoAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalCatalogoMedicamentosSeleccionarPorIdModulo($IdModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoMedicamentosSeleccionarPorIdModulo ?", [$IdModulo]); 
		return $data; 
	}

	public static function pa_CQxObtenerPacienteID($lcIDp) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerPacienteID ?", [$lcIDp]); 
		return $data; 
	}

	public static function MotivosMovimientoHistoriaSeleccionarPorId($IdMotivo) { 
		$data = self::DB()->select("EXEC MotivosMovimientoHistoriaSeleccionarPorId ?", [$IdMotivo]); 
		return $data; 
	}

	public static function NotaCreditoDebitoUltimoDcto($nroSerie) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoUltimoDcto ?", [$nroSerie]); 
		return $data; 
	}

	public static function HistoriasSolicitadasSeleccionarPorIdPaciente($idPaciente) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSeleccionarPorIdPaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function AuditoriaAgregar($IdEmpleado, $Accion, $IdRegistro, $Tabla) { 
		$data = self::DB()->select("EXEC AuditoriaAgregar ?,?,?,?", [$IdEmpleado, $Accion, $IdRegistro, $Tabla]); 
		return $data; 
	}

	public static function UsuariosRolesEliminar($IdUsuarioRol, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC UsuariosRolesEliminar ?,?", [$IdUsuarioRol, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionSeleccionarPorIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionSeleccionarPorIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function labGruposModificar($idGrupo, $NombreGrupo, $SiglasGrupo, $idCargo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC labGruposModificar ?,?,?,?,?", [$idGrupo, $NombreGrupo, $SiglasGrupo, $idCargo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AuditoriaPorTablaFechas($tabla, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC AuditoriaPorTablaFechas ?,?,?", [$tabla, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarPorId($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarPorId ?", [$IdProducto]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarBienesLike($lcFiltro) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarBienesLike ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CqxListarDetEPreAnestesico($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CqxListarDetEPreAnestesico ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function MedicosSeleccionarXIdMedico($IdMedico) { 
		$data = self::DB()->select("EXEC MedicosSeleccionarXIdMedico ?", [$IdMedico]); 
		return $data; 
	}

	public static function NombreServicioPorCuentaAtencionExiste($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC NombreServicioPorCuentaAtencionExiste ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function DevuelveEstadoReceta($IdEstadoReceta) { 
		$data = self::DB()->select("EXEC DevuelveEstadoReceta ?", [$IdEstadoReceta]); 
		return $data; 
	}

	public static function farmDevuelveMovimientosParaICIeIDI($FechaInicio, $FechaFin, $idAlmacen, $movTipo) { 
		$data = self::DB()->select("EXEC farmDevuelveMovimientosParaICIeIDI ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacen, $movTipo]); 
		return $data; 
	}

	public static function AgregarDiagnosticosMQ($IdAtencion, $IdOrdenOperatoria, $Usuario, $Estacion) { 
		$data = self::DB()->select("EXEC AgregarDiagnosticosMQ ?,?,?,?", [$IdAtencion, $IdOrdenOperatoria, $Usuario, $Estacion]); 
		return $data; 
	}

	public static function FuentesFinanciamientoSeleccionarPorId($IdFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoSeleccionarPorId ?", [$IdFuenteFinanciamiento]); 
		return $data; 
	}

	public static function FarmMovimientoNotaIngresoFiltraFuentesFinanciamiento($FechaInicio, $FechaFin, $idTipoConcepto, $idAlmacenDestino) { 
		$data = self::DB()->select("EXEC FarmMovimientoNotaIngresoFiltraFuentesFinanciamiento ?,?,?,?", [$FechaInicio, $FechaFin, $idTipoConcepto, $idAlmacenDestino]); 
		return $data; 
	}

	public static function AtencionesEpisodiosCabeceraEliminar($idPaciente, $idEpisodio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosCabeceraEliminar ?,?,?", [$idPaciente, $idEpisodio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SP_SIGES_ListadoPacientes($ApePat, $ApeMat) { 
		$data = self::DB()->select("EXEC SP_SIGES_ListadoPacientes ?,?", [$ApePat, $ApeMat]); 
		return $data; 
	}

	public static function AtenInteItemPlanSuplementoSeleccionarPorId($ItemPlanSuplemento) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanSuplementoSeleccionarPorId ?", [$ItemPlanSuplemento]); 
		return $data; 
	}

	public static function Enfermeria_ConsultarTotalDosificadoProrenata($IdReceta, $IdItem) { 
		$data = self::DB()->select("EXEC Enfermeria_ConsultarTotalDosificadoProrenata ?,?", [$IdReceta, $IdItem]); 
		return $data; 
	}

	public static function ImagSalaSeleccionarPorTipoModalidad($IdTipoModalidadSala) { 
		$data = self::DB()->select("EXEC ImagSalaSeleccionarPorTipoModalidad ?", [$IdTipoModalidadSala]); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaReqDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaReqDesdeHasta ?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta]); 
		return $data; 
	}

	public static function FarmRelModYParametrosModificados($DocumentoUltimoNumero, $Anio) { 
		$data = self::DB()->select("EXEC FarmRelModYParametrosModificados ?,?", [$DocumentoUltimoNumero, $Anio]); 
		return $data; 
	}

	public static function EstablecimientosEliminar($IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstablecimientosEliminar ?,?", [$IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MotivosMovimientoHistoriaModificar($Descripcion, $IdMotivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MotivosMovimientoHistoriaModificar ?,?,?", [$Descripcion, $IdMotivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmPreventaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC FarmPreventaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function HistoriasSolicitadasSeleccionarPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSeleccionarPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function UsuariosRolesAgregar($IdEmpleado, $IdRol, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC UsuariosRolesAgregar ?,?,?", [$IdEmpleado, $IdRol, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionProcedimientosXidPerinatalAtencion($mo_idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionProcedimientosXidPerinatalAtencion ?", [$mo_idPerinatalAtencion]); 
		return $data; 
	}

	public static function labGruposEliminar($idGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC labGruposEliminar ?,?", [$idGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarServicioEgresoXCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarServicioEgresoXCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarPorCodigoOnombreTipoCatalogo($codigo, $nombre, $EsCpt) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarPorCodigoOnombreTipoCatalogo ?,?,?", [$codigo, $nombre, $EsCpt]); 
		return $data; 
	}

	public static function EstablecimientosSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC EstablecimientosSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxExamenFisicoDetEliminar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxExamenFisicoDetEliminar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function MedicosSeleccionarXidentificador($IdMedico) { 
		$data = self::DB()->select("EXEC MedicosSeleccionarXidentificador ?", [$IdMedico]); 
		return $data; 
	}

	public static function NombreServicioPorCuentaAtencionConexionExiste($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC NombreServicioPorCuentaAtencionConexionExiste ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdVisita, $IdMedico, $IdCQxEtapas, $FechaHoraVisita, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdVisita, $IdMedico, $IdCQxEtapas, $FechaHoraVisita, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosObtenerListaMedicosMR($IdEpecialidad) { 
		$data = self::DB()->select("EXEC EmpleadosObtenerListaMedicosMR ?", [$IdEpecialidad]); 
		return $data; 
	}

	public static function Aprobar_CCQxProgramacionSala($id) { 
		$data = self::DB()->select("EXEC Aprobar_CCQxProgramacionSala ?", [$id]); 
		return $data; 
	}

	public static function FuentesFinanciamientoSeleccionarPorCodigo($Codigo) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoSeleccionarPorCodigo ?", [$Codigo]); 
		return $data; 
	}

	public static function AdmisionBuscarPacientesAltaMedica($lcFecha, $IdServicio) { 
		$data = self::DB()->select("EXEC AdmisionBuscarPacientesAltaMedica ?,?", [$lcFecha, $IdServicio]); 
		return $data; 
	}

	public static function AtencionesEpisodiosCabeceraAgregar($idPaciente, $idEpisodio, $FechaApertura, $FechaCierre, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosCabeceraAgregar ?,?,?,?,?", [$idPaciente, $idEpisodio, $FechaApertura, $FechaCierre, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemPlanSuplementoModificar($ItemPlanSuplemento, $IdPlanAtencion, $IdProducto, $NumeroDosis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanSuplementoModificar ?,?,?,?,?", [$ItemPlanSuplemento, $IdPlanAtencion, $IdProducto, $NumeroDosis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Enfermeria_ConsultarTotalDosificadoMedicamento($IdReceta, $IdItem) { 
		$data = self::DB()->select("EXEC Enfermeria_ConsultarTotalDosificadoMedicamento ?,?", [$IdReceta, $IdItem]); 
		return $data; 
	}

	public static function ImagSalaSeleccionarPorId($IdSala) { 
		$data = self::DB()->select("EXEC ImagSalaSeleccionarPorId ?", [$IdSala]); 
		return $data; 
	}

	public static function FinanciamientoCatalogoServiciosSeleccionarPorId($IdFinanciamientoCatalogo) { 
		$data = self::DB()->select("EXEC FinanciamientoCatalogoServiciosSeleccionarPorId ?", [$IdFinanciamientoCatalogo]); 
		return $data; 
	}

	public static function FactOrdenesServicioEliminar($IdOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenesServicioEliminar ?,?", [$IdOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EstablecimientosDevuelveUltimoID() { 
		$data = self::DB()->select("EXEC EstablecimientosDevuelveUltimoID ", []); 
		return $data; 
	}

	public static function pa_CQxListarProductoPs($idPs) { 
		$data = self::DB()->select("EXEC pa_CQxListarProductoPs ?", [$idPs]); 
		return $data; 
	}

	public static function MotivosMovimientoHistoriaEliminar($IdMotivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MotivosMovimientoHistoriaEliminar ?,?", [$IdMotivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmDevuelveMovimientosParaICI($FechaInicio, $FechaFin, $idAlmacen, $movTipo) { 
		$data = self::DB()->select("EXEC farmDevuelveMovimientosParaICI ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacen, $movTipo]); 
		return $data; 
	}

	public static function HistoriasSolicitadasSeleccionarPorId($IdHistoriaSolicitada) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSeleccionarPorId ?", [$IdHistoriaSolicitada]); 
		return $data; 
	}

	public static function CentrosCostoFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC CentrosCostoFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function DistritosSeleccionarTodo() { 
		$data = self::DB()->select("EXEC DistritosSeleccionarTodo ", []); 
		return $data; 
	}

	public static function PerinatalAtencionProcedimientosSeleccionarPorId($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionProcedimientosSeleccionarPorId ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function labGruposAgregar($NombreGrupo, $SiglasGrupo, $idCargo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC labGruposAgregar ?,?,?,?", [$NombreGrupo, $SiglasGrupo, $idCargo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosActualizarESPAQUETE($IdProducto, $esPaquete) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosActualizarESPAQUETE ?,?", [$IdProducto, $esPaquete]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarPorCodigoOnombre($codigo, $nombre) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarPorCodigoOnombre ?,?", [$codigo, $nombre]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarPorCuentaAtencionNoPagados($lcFiltro, $lTipoCatalogo, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarPorCuentaAtencionNoPagados ?,?,?", [$lcFiltro, $lTipoCatalogo, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function pa_CQxExamenFisicoDetAgregar($IdProgramacionSala, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC pa_CQxExamenFisicoDetAgregar ?,?,?", [$IdProgramacionSala, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function MedicosSeleccionarTodosParaWeb() { 
		$data = self::DB()->select("EXEC MedicosSeleccionarTodosParaWeb ", []); 
		return $data; 
	}

	public static function NombreServicioPorCuentaAtencionConexion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC NombreServicioPorCuentaAtencionConexion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function EmergenciaClaseAccidenteSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaClaseAccidenteSeleccionarTodos ", []); 
		return $data; 
	}

	public static function EmpleadosObtenerDatosEstablecimientoPorUsuario($ml_idUsuario) { 
		$data = self::DB()->select("EXEC EmpleadosObtenerDatosEstablecimientoPorUsuario ?", [$ml_idUsuario]); 
		return $data; 
	}

	public static function AnulaPagosConsultaCEporPaquetes($Anulado, $Atendido, $IdCuentaAtencion, $IdPuntoCArga) { 
		$data = self::DB()->select("EXEC AnulaPagosConsultaCEporPaquetes ?,?,?,?", [$Anulado, $Atendido, $IdCuentaAtencion, $IdPuntoCArga]); 
		return $data; 
	}

	public static function FuentesFinanciamientoAgregar($Descripcion, $IdFuenteFinanciamiento, $idTipoConceptoFarmacia, $UtilizadoEn, $CodigoFuenteFinanciamientoSEM, $idAreaTramitaSeguros, $EsUsadoEnCaja, $CodigoHIS, $IdUsuarioAuditoria, $IdTipoFinanciador, $Codigo, $TieneEPS, $CuentaParaUnidosis, $usadoEnFUnidosis) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Descripcion, $IdFuenteFinanciamiento, $idTipoConceptoFarmacia, $UtilizadoEn, $CodigoFuenteFinanciamientoSEM, $idAreaTramitaSeguros, $EsUsadoEnCaja, $CodigoHIS, $IdUsuarioAuditoria, $IdTipoFinanciador, $Codigo, $TieneEPS, $CuentaParaUnidosis, $usadoEnFUnidosis]); 
		return $data; 
	}

	public static function His_cabeceraXlote($IdLote) { 
		$data = self::DB()->select("EXEC His_cabeceraXlote ?", [$IdLote]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovAgregar($idCorrelativo, $idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovAgregar ?,?", [$idCorrelativo, $idAtencion]); 
		return $data; 
	}

	public static function SP_SIGES_ListadoPrimeros($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC SP_SIGES_ListadoPrimeros ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function AtenInteItemPlanSuplementoEliminar($ItemPlanSuplemento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanSuplementoEliminar ?,?", [$ItemPlanSuplemento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Enfermeria_ConsultarMedicamentosVisita($IdCuentaAtencion, $IdVisita) { 
		$data = self::DB()->select("EXEC Enfermeria_ConsultarMedicamentosVisita ?,?", [$IdCuentaAtencion, $IdVisita]); 
		return $data; 
	}

	public static function InteoIntegracionSistemaSeleccionarPorId($IdIntegracionSistema) { 
		$data = self::DB()->select("EXEC InteoIntegracionSistemaSeleccionarPorId ?", [$IdIntegracionSistema]); 
		return $data; 
	}

	public static function ArchiveroServicioSeleccionarHistoriasSolicitadas($IdEmpleado) { 
		$data = self::DB()->select("EXEC ArchiveroServicioSeleccionarHistoriasSolicitadas ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function FactOrdenesServicioAgregar($FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdPuntoCarga, $IdEstadoOrden, $IdComprobantePago, $IdUsuarioAuditoria, $IdFormaPago) { 
		$data = self::DB()->select("EXEC FactOrdenesServicioAgregar ?,?,?,?,?,?,?,?,?,?,?", [$FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdPuntoCarga, $IdEstadoOrden, $IdComprobantePago, $IdUsuarioAuditoria, $IdFormaPago]); 
		return $data; 
	}

	public static function EstablecimientosDevuelveCodigo($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC EstablecimientosDevuelveCodigo ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function pa_CQxListarDiagnosticoxOO($idPs) { 
		$data = self::DB()->select("EXEC pa_CQxListarDiagnosticoxOO ?", [$idPs]); 
		return $data; 
	}

	public static function MotivosMovimientoHistoriaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MotivosMovimientoHistoriaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmDevuelveMovimientosParaIDI($FechaInicio, $FechaFin, $idAlmacen, $movTipo) { 
		$data = self::DB()->select("EXEC farmDevuelveMovimientosParaIDI ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacen, $movTipo]); 
		return $data; 
	}

	public static function HistoriasSolicitadasSeleccionarPorFechaRequerimiento($FechaReqIni, $FechaReqFin, $idEmpleado) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSeleccionarPorFechaRequerimiento ?,?,?", [$FechaReqIni, $FechaReqFin, $idEmpleado]); 
		return $data; 
	}

	public static function SaldoMensualEliminarTodosSegunFiltro($Where) { 
		$data = self::DB()->select("EXEC SaldoMensualEliminarTodosSegunFiltro ?", [$Where]); 
		return $data; 
	}

	public static function DistritosSeleccionarPorProvinciaYDescripcion($lcfiltro, $IdProvincia) { 
		$data = self::DB()->select("EXEC DistritosSeleccionarPorProvinciaYDescripcion ?,?", [$lcfiltro, $IdProvincia]); 
		return $data; 
	}

	public static function PerinatalAtencionProcedimientosModificar($idPerinatalAtencion, $idModulo, $idLista, $idProducto, $CptEsAutomatico, $CodigoHIS, $idAtencion, $labConfHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionProcedimientosModificar ?,?,?,?,?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $idLista, $idProducto, $CptEsAutomatico, $CodigoHIS, $idAtencion, $labConfHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagTipoModalidadSalaVerificaNombre($IdTipoModalidadSala, $TipoModalidadSala, $Codigo) { 
		$data = self::DB()->select("EXEC ImagTipoModalidadSalaVerificaNombre ?,?,?", [$IdTipoModalidadSala, $TipoModalidadSala, $Codigo]); 
		return $data; 
	}

	public static function ImagMovimientoCPTXcuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC ImagMovimientoCPTXcuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarTodoPorIdProducto($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarTodoPorIdProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarCatalogoBase() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarCatalogoBase ", []); 
		return $data; 
	}

	public static function pa_CQxObtenerChequeoEnfermeriaPreOperatoria2($idOrdenOpeMQ, $IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerChequeoEnfermeriaPreOperatoria2 ?,?", [$idOrdenOpeMQ, $IdProgramacion]); 
		return $data; 
	}

	public static function MedicosSeleccionarTodosOrdenadoAlfabeticamente() { 
		$data = self::DB()->select("EXEC MedicosSeleccionarTodosOrdenadoAlfabeticamente ", []); 
		return $data; 
	}

	public static function NombreServicioPorCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC NombreServicioPorCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function EstadosMovimientoHistoriaSeleccionarPorId($IdEstadoMovimiento) { 
		$data = self::DB()->select("EXEC EstadosMovimientoHistoriaSeleccionarPorId ?", [$IdEstadoMovimiento]); 
		return $data; 
	}

	public static function ActualizaPreciosParaFarmacia($idProducto, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC ActualizaPreciosParaFarmacia ?,?", [$idProducto, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function AtencionesCensoEstanciaHospitalariaPacientes() { 
		$data = self::DB()->select("EXEC AtencionesCensoEstanciaHospitalariaPacientes ", []); 
		return $data; 
	}

	public static function EmpleadosAgregar($Usuario, $Clave, $FechaAlta, $FechaIngreso, $CodigoPlanilla, $DNI, $IdTipoEmpleado, $IdCondicionTrabajo, $Nombres, $ApellidoMaterno, $ApellidoPaterno, $IdUsuarioAuditoria, $LoginEstado, $LoginPC, $FechaNacimiento, $idTipoDestacado, $IdEstablecimientoExterno, $HisCodigoDigitador, $ReniecAutorizado, $idTipoDocumento, $idSupervisor, $EsActivo) { 
		$data = self::DB()->select("EXEC EmpleadosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Usuario, $Clave, $FechaAlta, $FechaIngreso, $CodigoPlanilla, $DNI, $IdTipoEmpleado, $IdCondicionTrabajo, $Nombres, $ApellidoMaterno, $ApellidoPaterno, $IdUsuarioAuditoria, $LoginEstado, $LoginPC, $FechaNacimiento, $idTipoDestacado, $IdEstablecimientoExterno, $HisCodigoDigitador, $ReniecAutorizado, $idTipoDocumento, $idSupervisor, $EsActivo]); 
		return $data; 
	}

	public static function his_cabeceraSeleccionarXnroHojaHIS($IdHisLote, $NroHojaHis) { 
		$data = self::DB()->select("EXEC his_cabeceraSeleccionarXnroHojaHIS ?,?", [$IdHisLote, $NroHojaHis]); 
		return $data; 
	}

	public static function TiposHistoriaClinicaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposHistoriaClinicaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SP_SIGES_ListadoProgramacionCitaAdicional($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC SP_SIGES_ListadoProgramacionCitaAdicional ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function AtenInteItemPlanSuplementoAgregar($IdPlanAtencion, $IdProducto, $NumeroDosis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanSuplementoAgregar ?,?,?,?", [$IdPlanAtencion, $IdProducto, $NumeroDosis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Enfermeria_ConsultarMedicamentoDosisDia($IdCuentaAtencion, $IdReceta, $IdItem, $IdDiaVIsita, $Dosis) { 
		$data = self::DB()->select("EXEC Enfermeria_ConsultarMedicamentoDosisDia ?,?,?,?,?", [$IdCuentaAtencion, $IdReceta, $IdItem, $IdDiaVIsita, $Dosis]); 
		return $data; 
	}

	public static function InteoIntegracionSistemaProveedorActualPorTipo($IdTipoSistema) { 
		$data = self::DB()->select("EXEC InteoIntegracionSistemaProveedorActualPorTipo ?", [$IdTipoSistema]); 
		return $data; 
	}

	public static function ProgramacionMedicaServiciosSeleccionarPorFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaServiciosSeleccionarPorFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function PadNominalListaDiagNutricional() { 
		$data = self::DB()->select("EXEC PadNominalListaDiagNutricional ", []); 
		return $data; 
	}

	public static function EstablecimientosAgregar($IdEstablecimiento, $Codigo, $Nombre, $IdDistrito, $IdTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstablecimientosAgregar ?,?,?,?,?,?", [$IdEstablecimiento, $Codigo, $Nombre, $IdDistrito, $IdTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteIngresosHospitalarios($IdDepartamentoIngreso, $IdServicioIngreso, $IdEspecialidadIngreso, $TipoEspecialidad, $FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC ReporteIngresosHospitalarios ?,?,?,?,?,?", [$IdDepartamentoIngreso, $IdServicioIngreso, $IdEspecialidadIngreso, $TipoEspecialidad, $FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function DepartamentosEliminar($IdDepartamento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DepartamentosEliminar ?,?", [$IdDepartamento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SaldoTotalPorAlmacen($idAlmacen) { 
		$data = self::DB()->select("EXEC SaldoTotalPorAlmacen ?", [$idAlmacen]); 
		return $data; 
	}

	public static function HistoriasSolicitadasSeleccionarDetalleIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSeleccionarDetalleIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function SaldoEliminarTodosSegunFiltro($Where) { 
		$data = self::DB()->select("EXEC SaldoEliminarTodosSegunFiltro ?", [$Where]); 
		return $data; 
	}

	public static function DistritosSeleccionarPorProvincia($IdProvincia) { 
		$data = self::DB()->select("EXEC DistritosSeleccionarPorProvincia ?", [$IdProvincia]); 
		return $data; 
	}

	public static function PerinatalAtencionProcedimientosEliminarXidAtencion($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionProcedimientosEliminarXidAtencion ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagTipoModalidadSalaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ImagTipoModalidadSalaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabMovimientoCPTXcuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC LabMovimientoCPTXcuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function ConsultaFactCatalogoServiciosXcodigo($CodigoCpt) { 
		$data = self::DB()->select("EXEC ConsultaFactCatalogoServiciosXcodigo ?", [$CodigoCpt]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarCatalogo($lTipoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarCatalogo ?", [$lTipoCatalogo]); 
		return $data; 
	}

	public static function pa_CQxObtenerPacienteChequeoC($lcIDp, $idOrdenOpeMQ, $idProgramacion) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerPacienteChequeoC ?,?,?", [$lcIDp, $idOrdenOpeMQ, $idProgramacion]); 
		return $data; 
	}

	public static function ServiciosSeleccionarCEPorEspecialidad($Especialidad) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarCEPorEspecialidad ?", [$Especialidad]); 
		return $data; 
	}

	public static function MuerteNeoNatalSeleccionarPorAnioYMes($Anio, $Mes, $Departamento) { 
		$data = self::DB()->select("EXEC MuerteNeoNatalSeleccionarPorAnioYMes ?,?,?", [$Anio, $Mes, $Departamento]); 
		return $data; 
	}

	public static function EstadosMovimientoHistoriaModificar($Descripcion, $IdEstadoMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosMovimientoHistoriaModificar ?,?,?", [$Descripcion, $IdEstadoMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ActualizaImporteDeCabeceraMovimientos($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC ActualizaImporteDeCabeceraMovimientos ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function CitasSeleeccionarPacientePorMedicoFechaHoras($IdMedico, $Fecha, $HoraInicial, $HoraFinal) { 
		$data = self::DB()->select("EXEC CitasSeleeccionarPacientePorMedicoFechaHoras ?,?,?,?", [$IdMedico, $Fecha, $HoraInicial, $HoraFinal]); 
		return $data; 
	}

	public static function TiposMotivoAtencionEmergenciaEliminar($IdMotivoAtencionEmergencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposMotivoAtencionEmergenciaEliminar ?,?", [$IdMotivoAtencionEmergencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_CabeceraSeleccionarPorId($IdHisCabecera) { 
		$data = self::DB()->select("EXEC HIS_CabeceraSeleccionarPorId ?", [$IdHisCabecera]); 
		return $data; 
	}

	public static function TiposHistoriaClinicaSeleccionarPorId($IdTipoHistoria) { 
		$data = self::DB()->select("EXEC TiposHistoriaClinicaSeleccionarPorId ?", [$IdTipoHistoria]); 
		return $data; 
	}

	public static function SP_SIGES_ListadoPacientesHC($HisCli) { 
		$data = self::DB()->select("EXEC SP_SIGES_ListadoPacientesHC ?", [$HisCli]); 
		return $data; 
	}

	public static function AveriguaConsumosDeExternos($IdProducto, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC AveriguaConsumosDeExternos ?,?,?", [$IdProducto, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function CQxRutaDetAgregar($IdOrdenOperatoria, $IdCuentaAtencion, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRutaDetAgregar ?,?,?,?,?,?", [$IdOrdenOperatoria, $IdCuentaAtencion, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InteoIntegracionSistemaModificar($IdIntegracionSistema, $IdTipoSistema, $IdProveedorSistema, $NombreUsuario, $ClaveUsuario, $EsProveedorActual, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoIntegracionSistemaModificar ?,?,?,?,?,?,?,?,?,?", [$IdIntegracionSistema, $IdTipoSistema, $IdProveedorSistema, $NombreUsuario, $ClaveUsuario, $EsProveedorActual, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function cargaCamasDisponiblesXtipoServicio() { 
		$data = self::DB()->select("EXEC cargaCamasDisponiblesXtipoServicio ", []); 
		return $data; 
	}

	public static function PadNominalBuscarDatosxNroHC($histclinica) { 
		$data = self::DB()->select("EXEC PadNominalBuscarDatosxNroHC ?", [$histclinica]); 
		return $data; 
	}

	public static function EstablecimientosModificar($IdEstablecimiento, $Codigo, $Nombre, $IdDistrito, $IdTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstablecimientosModificar ?,?,?,?,?,?", [$IdEstablecimiento, $Codigo, $Nombre, $IdDistrito, $IdTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaSolicitud($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaSolicitud ?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function EstadosFacturacionSeleccionarTodosExceptoPagado() { 
		$data = self::DB()->select("EXEC EstadosFacturacionSeleccionarTodosExceptoPagado ", []); 
		return $data; 
	}

	public static function farmSaldoDetalladoPorIdProductoIdAlmacen($idAlmacen, $idProducto) { 
		$data = self::DB()->select("EXEC farmSaldoDetalladoPorIdProductoIdAlmacen ?,?", [$idAlmacen, $idProducto]); 
		return $data; 
	}

	public static function HistoriasSolicitadasEliminarPorCita($IdPaciente, $Fecha, $HoraInicio) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasEliminarPorCita ?,?,?", [$IdPaciente, $Fecha, $HoraInicio]); 
		return $data; 
	}

	public static function TipoFinanciamientosDevuelveSoloPlanes($Filtro) { 
		$data = self::DB()->select("EXEC TipoFinanciamientosDevuelveSoloPlanes ?", [$Filtro]); 
		return $data; 
	}

	public static function DistritosSeleccionarPorId($IdDistrito) { 
		$data = self::DB()->select("EXEC DistritosSeleccionarPorId ?", [$IdDistrito]); 
		return $data; 
	}

	public static function PerinatalAtencionProcedimientosEliminar($idPerinatalAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionProcedimientosEliminar ?,?", [$idPerinatalAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagTipoModalidadSalaSeleccionarPorId($IdTipoModalidadSala) { 
		$data = self::DB()->select("EXEC ImagTipoModalidadSalaSeleccionarPorId ?", [$IdTipoModalidadSala]); 
		return $data; 
	}

	public static function FacturacionPaquetesFarmaciaXcodigo($codigo) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesFarmaciaXcodigo ?", [$codigo]); 
		return $data; 
	}

	public static function CptHistoricosPorPacienteLab($IdPaciente, $IdMovimiento) { 
		$data = self::DB()->select("EXEC CptHistoricosPorPacienteLab ?,?", [$IdPaciente, $IdMovimiento]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxReporteOperatorioCabAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $Cama, $Piso, $HoraIngreso, $HoraSalida, $Procedimientos, $Hallasgo, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC pa_CQxReporteOperatorioCabAgregar ?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $Cama, $Piso, $HoraIngreso, $HoraSalida, $Procedimientos, $Hallasgo, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function ServiciosObtenerIdDepartamento($IdServicio) { 
		$data = self::DB()->select("EXEC ServiciosObtenerIdDepartamento ?", [$IdServicio]); 
		return $data; 
	}

	public static function AtencionesSeleccionaCitasPagadas($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionaCitasPagadas ?", [$idAtencion]); 
		return $data; 
	}

	public static function EstadosMovimientoHistoriaEliminar($IdEstadoMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosMovimientoHistoriaEliminar ?,?", [$IdEstadoMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabAveriguaSiSeHanRegistradoTodosLosResultados($IdAnalisis, $IdMovimiento) { 
		$data = self::DB()->select("EXEC LabAveriguaSiSeHanRegistradoTodosLosResultados ?,?", [$IdAnalisis, $IdMovimiento]); 
		return $data; 
	}

	public static function CitasSeleccionarXfechaMedico($IdMedico, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarXfechaMedico ?,?", [$IdMedico, $Fecha]); 
		return $data; 
	}

	public static function TiposMotivoAtencionEmergenciaAgregar($Descripcion, $IdPrioridadEmergencia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposMotivoAtencionEmergenciaAgregar ?,?,?,?,?,?,?", [$Descripcion, $IdPrioridadEmergencia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function his_cabeceraObtenerDatosNroFormatoLibre($mi_anio, $ml_IdEstablecimientoActual) { 
		$data = self::DB()->select("EXEC his_cabeceraObtenerDatosNroFormatoLibre ?,?", [$mi_anio, $ml_IdEstablecimientoActual]); 
		return $data; 
	}

	public static function TiposHistoriaClinicaModificar($Descripcion, $IdTipoHistoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposHistoriaClinicaModificar ?,?,?", [$Descripcion, $IdTipoHistoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SP_SIGES_Citas_HIS($Fecha) { 
		$data = self::DB()->select("EXEC SP_SIGES_Citas_HIS ?", [$Fecha]); 
		return $data; 
	}

	public static function CajaComprobantesPagoXlaboratorio($IdComprobantePago) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXlaboratorio ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function ProgramacionMedicaSinCitasXespecialidad($idEspecialidad) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSinCitasXespecialidad ?", [$idEspecialidad]); 
		return $data; 
	}

	public static function InteoIntegracionSistemaFiltrarTodos($IdTipoSistema) { 
		$data = self::DB()->select("EXEC InteoIntegracionSistemaFiltrarTodos ?", [$IdTipoSistema]); 
		return $data; 
	}

	public static function CargaCamaDisponible($ml_IdServicioConCamaDisponible) { 
		$data = self::DB()->select("EXEC CargaCamaDisponible ?", [$ml_IdServicioConCamaDisponible]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionExonUltima() { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionExonUltima ", []); 
		return $data; 
	}

	public static function AtenIntePlanCrecDetalleAgregar($IdTriajeVariable, $OrdenItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecDetalleAgregar ?,?,?", [$IdTriajeVariable, $OrdenItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaSolDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaSolDesdeHasta ?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function EstadosFacturacionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EstadosFacturacionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabResultadoPorItemsXidOrdenXitem($idOrden, $idItem) { 
		$data = self::DB()->select("EXEC LabResultadoPorItemsXidOrdenXitem ?,?", [$idOrden, $idItem]); 
		return $data; 
	}

	public static function HistoriasSolicitadasEliminarIdMovimientoIdPaciente($IdHistoriaSolicitada, $idPaciente) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasEliminarIdMovimientoIdPaciente ?,?", [$IdHistoriaSolicitada, $idPaciente]); 
		return $data; 
	}

	public static function TipoFinanciamientosDevuelveSoloFarmacia($Filtro) { 
		$data = self::DB()->select("EXEC TipoFinanciamientosDevuelveSoloFarmacia ?", [$Filtro]); 
		return $data; 
	}

	public static function DistritosSeleccionarPorDepartamentoYDescripcion($lcfiltro, $IdDepartamento) { 
		$data = self::DB()->select("EXEC DistritosSeleccionarPorDepartamentoYDescripcion ?,?", [$lcfiltro, $IdDepartamento]); 
		return $data; 
	}

	public static function PerinatalAtencionProcedimientosAgregar($idPerinatalAtencion, $idModulo, $idLista, $idProducto, $CptEsAutomatico, $CodigoHIS, $idAtencion, $labConfHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionProcedimientosAgregar ?,?,?,?,?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $idLista, $idProducto, $CptEsAutomatico, $CodigoHIS, $idAtencion, $labConfHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagTipoModalidadSalaModificar($IdTipoModalidadSala, $TipoModalidadSala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagTipoModalidadSalaModificar ?,?,?,?,?,?,?", [$IdTipoModalidadSala, $TipoModalidadSala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionExonModificar($idCuentaAtencion, $NumeroExoneracion, $motivo) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionExonModificar ?,?,?", [$idCuentaAtencion, $NumeroExoneracion, $motivo]); 
		return $data; 
	}

	public static function CptHistoricosPorPaciente($IdPaciente, $IdPuntoCarga, $IdMovimiento) { 
		$data = self::DB()->select("EXEC CptHistoricosPorPaciente ?,?,?", [$IdPaciente, $IdPuntoCarga, $IdMovimiento]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarServiciosLike($lcFiltro) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarServiciosLike ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxRegistroEnfermeriaURPADatosListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxRegistroEnfermeriaURPADatosListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function ServiciosModificar($IdProducto, $SVG, $Codigo, $IdServicio, $Nombre, $IdEspecialidad, $IdTipoServicio, $soloTipoSexo, $maximaEdad, $codigoServicioSEM, $ubicacionSEM, $codigoServicioHIS, $CostoCeroCE, $minimaEdad, $idEstado, $Triaje, $EsObservacionEmergencia, $UsaModuloNinoSano, $UsaModuloMaterno, $UsaGalenHos, $TipoEdad, $UsaFUA, $codigoServicioSuSalud, $codigoServicioFUA, $FuaTipoAnexo2015, $MaxCuposCitasAdelantadas, $MaxCuposAdicionales, $MaxCuposCitasHoySIS, $MaxCuposCitasAdelandatasSIS, $usaNacimiento, $emergenciaCorrelativo, $NoUsaMensajeTexto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ServiciosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProducto, $SVG, $Codigo, $IdServicio, $Nombre, $IdEspecialidad, $IdTipoServicio, $soloTipoSexo, $maximaEdad, $codigoServicioSEM, $ubicacionSEM, $codigoServicioHIS, $CostoCeroCE, $minimaEdad, $idEstado, $Triaje, $EsObservacionEmergencia, $UsaModuloNinoSano, $UsaModuloMaterno, $UsaGalenHos, $TipoEdad, $UsaFUA, $codigoServicioSuSalud, $codigoServicioFUA, $FuaTipoAnexo2015, $MaxCuposCitasAdelantadas, $MaxCuposAdicionales, $MaxCuposCitasHoySIS, $MaxCuposCitasAdelandatasSIS, $usaNacimiento, $emergenciaCorrelativo, $NoUsaMensajeTexto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesReporteParaHistoriaClinica($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesReporteParaHistoriaClinica ?", [$IdAtencion]); 
		return $data; 
	}

	public static function EstadosMovimientoHistoriaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosMovimientoHistoriaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesAgregarV2($IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionBienesAgregarV2 ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function CitasSeleccionarPorServicioYfecha($IdServicio, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPorServicioYfecha ?,?", [$IdServicio, $Fecha]); 
		return $data; 
	}

	public static function TiposOrigenAtencionXorigenAtencion($lnIdOrigenAtencionGalenHos) { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionXorigenAtencion ?", [$lnIdOrigenAtencionGalenHos]); 
		return $data; 
	}

	public static function HIS_CabeceraObtenerDatosLoteNroHojaLibre($ml_IdLote) { 
		$data = self::DB()->select("EXEC HIS_CabeceraObtenerDatosLoteNroHojaLibre ?", [$ml_IdLote]); 
		return $data; 
	}

	public static function TiposHistoriaClinicaEliminar($IdTipoHistoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposHistoriaClinicaEliminar ?,?", [$IdTipoHistoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SPS_SIGES_ProgramaCupos($Mes) { 
		$data = self::DB()->select("EXEC SPS_SIGES_ProgramaCupos ?", [$Mes]); 
		return $data; 
	}

	public static function CajaComprobantesPagoXimagenes($IdComprobantePago) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXimagenes ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function pa_CQxAgregarProgramacion($Fecha, $HoraIngreso, $HoraSalida, $IdOrdenOperatoriaMQ, $IdPaciente, $IdServicio, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC pa_CQxAgregarProgramacion ?,?,?,?,?,?,?,?", [$Fecha, $HoraIngreso, $HoraSalida, $IdOrdenOperatoriaMQ, $IdPaciente, $IdServicio, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function InteoIntegracionSistemaEliminar($IdIntegracionSistema, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoIntegracionSistemaEliminar ?,?", [$IdIntegracionSistema, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasModificar($Y, $X, $IdPaciente, $IdServicioUbicacionActual, $Codigo, $IdEstadoCama, $IdCondicionOcupacion, $IdTiposCama, $IdServicioPropietario, $IdCama, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CamasModificar ?,?,?,?,?,?,?,?,?,?,?", [$Y, $X, $IdPaciente, $IdServicioUbicacionActual, $Codigo, $IdEstadoCama, $IdCondicionOcupacion, $IdTiposCama, $IdServicioPropietario, $IdCama, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionExoneracion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionExoneracion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function farmInventarioDetalleSeleccionarPorId($idInventario) { 
		$data = self::DB()->select("EXEC farmInventarioDetalleSeleccionarPorId ?", [$idInventario]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaRequeridaFechaSolicitud($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaRequeridaFechaSolicitud ?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function EstadosFacturacionObtenerDescripcionPorId($IdEstadoFacturacion) { 
		$data = self::DB()->select("EXEC EstadosFacturacionObtenerDescripcionPorId ?", [$IdEstadoFacturacion]); 
		return $data; 
	}

	public static function farmSaldoSoloAlmacenSismed($IdProducto) { 
		$data = self::DB()->select("EXEC farmSaldoSoloAlmacenSismed ?", [$IdProducto]); 
		return $data; 
	}

	public static function HistoriasSolicitadasEliminarIdMovimiento($IdHistoriaSolicitada) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasEliminarIdMovimiento ?", [$IdHistoriaSolicitada]); 
		return $data; 
	}

	public static function DevuelveCodigoEnTablaHIS_TabDiag($Diag) { 
		$data = self::DB()->select("EXEC DevuelveCodigoEnTablaHIS_TabDiag ?", [$Diag]); 
		return $data; 
	}

	public static function DistritosModificar($IdProvincia, $Nombre, $IdDistrito, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DistritosModificar ?,?,?,?", [$IdProvincia, $Nombre, $IdDistrito, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SeleccionaProcedimientosPorCuentaYServicioYFecha($IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaProcedimientosPorCuentaYServicioYFecha ?,?,?,?", [$IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function ImagTipoModalidadSalaFiltrarTodos($TipoModalidadSala, $Codigo) { 
		$data = self::DB()->select("EXEC ImagTipoModalidadSalaFiltrarTodos ?,?", [$TipoModalidadSala, $Codigo]); 
		return $data; 
	}

	public static function PacientesFiltrarTodosSoloHistoriasDefinit_rap($NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $segundoNombre, $idDocIdentidad, $NroDocumento) { 
		$data = self::DB()->select("EXEC PacientesFiltrarTodosSoloHistoriasDefinit_rap ?,?,?,?,?,?,?", [$NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $segundoNombre, $idDocIdentidad, $NroDocumento]); 
		return $data; 
	}

	public static function ConstanciasSeleccionarXidentificador($IdConstancia) { 
		$data = self::DB()->select("EXEC ConstanciasSeleccionarXidentificador ?", [$IdConstancia]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarPorTipoCatalogo($lcFiltro, $lTipoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarPorTipoCatalogo ?,?", [$lcFiltro, $lTipoCatalogo]); 
		return $data; 
	}

	public static function pa_CQxRegistroEnfermeriaURPACabListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxRegistroEnfermeriaURPACabListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function ServiciosFiltrarDepartamentoHosp($lIdServicio) { 
		$data = self::DB()->select("EXEC ServiciosFiltrarDepartamentoHosp ?", [$lIdServicio]); 
		return $data; 
	}

	public static function AtencionesQueTuvoElPacienteEnGeneral($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesQueTuvoElPacienteEnGeneral ?", [$idPaciente]); 
		return $data; 
	}

	public static function EstadosAtencionModificar($Descripcion, $IdEstadoAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosAtencionModificar ?,?,?", [$Descripcion, $IdEstadoAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaSeleccionarXidServicio($idServicio) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaSeleccionarXidServicio ?", [$idServicio]); 
		return $data; 
	}

	public static function CitasSeleccionarPorServicioTurnoFecha($Fecha, $IdServicio, $IdTurno, $Hora) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPorServicioTurnoFecha ?,?,?,?", [$Fecha, $IdServicio, $IdTurno, $Hora]); 
		return $data; 
	}

	public static function TiposOrigenAtencionXcodigoTipoServicio($codigo, $IdTipoServicio) { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionXcodigoTipoServicio ?,?", [$codigo, $IdTipoServicio]); 
		return $data; 
	}

	public static function HIS_CabeceraNumeroHojasUtilizadas($IdHisLote) { 
		$data = self::DB()->select("EXEC HIS_CabeceraNumeroHojasUtilizadas ?", [$IdHisLote]); 
		return $data; 
	}

	public static function TiposHistoriaClinicaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposHistoriaClinicaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SPS_SIGES_ProgramaMedico($Mes) { 
		$data = self::DB()->select("EXEC SPS_SIGES_ProgramaMedico ?", [$Mes]); 
		return $data; 
	}

	public static function BuscaProductosPorVencer($FechaMaxima) { 
		$data = self::DB()->select("EXEC BuscaProductosPorVencer ?", [$FechaMaxima]); 
		return $data; 
	}

	public static function pa_CQxAdmitirPacienteMQ($IdOrdenOperatoria, $IdUsuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxAdmitirPacienteMQ ?,?,?", [$IdOrdenOperatoria, $IdUsuario, $estacion]); 
		return $data; 
	}

	public static function InteoIntegracionSistemaAgregar($IdTipoSistema, $IdProveedorSistema, $NombreUsuario, $ClaveUsuario, $EsProveedorActual, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoIntegracionSistemaAgregar ?,?,?,?,?,?,?,?,?", [$IdTipoSistema, $IdProveedorSistema, $NombreUsuario, $ClaveUsuario, $EsProveedorActual, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasLimpiaIdPaciente($lIdPaciente) { 
		$data = self::DB()->select("EXEC CamasLimpiaIdPaciente ?", [$lIdPaciente]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionExonAgregar($idCuentaAtencion, $NumeroExoneracion, $motivo) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionExonAgregar ?,?,?", [$idCuentaAtencion, $NumeroExoneracion, $motivo]); 
		return $data; 
	}

	public static function farmInventarioDetalleModificar($idInventario, $idProducto, $Lote, $FechaVencimiento, $Cantidad, $Precio, $RegistroSanitario, $idTipoSalidaBienInsumo, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $EsHistoricoSaldo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioDetalleModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$idInventario, $idProducto, $Lote, $FechaVencimiento, $Cantidad, $Precio, $RegistroSanitario, $idTipoSalidaBienInsumo, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $EsHistoricoSaldo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaRequeridaFechaSolDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaRequeridaFechaSolDesdeHasta ?,?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function EstadosHistoriaClinicaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EstadosHistoriaClinicaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServicioDespachoPorIdOrdenIProducto($idOrden, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoPorIdOrdenIProducto ?,?", [$idOrden, $idProducto]); 
		return $data; 
	}

	public static function LabFacturacionServicioDespachoFiltraPorIdOrdenIdPuntoCarga($IdOrden, $idPuntoCarga, $idMovimiento) { 
		$data = self::DB()->select("EXEC LabFacturacionServicioDespachoFiltraPorIdOrdenIdPuntoCarga ?,?,?", [$IdOrden, $idPuntoCarga, $idMovimiento]); 
		return $data; 
	}

	public static function pa_CQxBuscarProgramacionSala($lcSala, $lcFecha) { 
		$data = self::DB()->select("EXEC pa_CQxBuscarProgramacionSala ?,?", [$lcSala, $lcFecha]); 
		return $data; 
	}

	public static function DistritosEliminar($IdDistrito, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DistritosEliminar ?,?", [$IdDistrito, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SeleccionaProcedimientosPorCuentaYServicio($IdCuentaAtencion, $ServicioPaciente) { 
		$data = self::DB()->select("EXEC SeleccionaProcedimientosPorCuentaYServicio ?,?", [$IdCuentaAtencion, $ServicioPaciente]); 
		return $data; 
	}

	public static function ImagTipoModalidadSalaEliminar($IdTipoModalidadSala, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagTipoModalidadSalaEliminar ?,?", [$IdTipoModalidadSala, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionCredSeleccionarControles($idPaciente) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCredSeleccionarControles ?", [$idPaciente]); 
		return $data; 
	}

	public static function ConstanciaSeleccionaPorFecha($HC, $Fecha) { 
		$data = self::DB()->select("EXEC ConstanciaSeleccionaPorFecha ?,?", [$HC, $Fecha]); 
		return $data; 
	}

	public static function FacturacionExoneracionesSeleccionarPorId($IdExoneracion) { 
		$data = self::DB()->select("EXEC FacturacionExoneracionesSeleccionarPorId ?", [$IdExoneracion]); 
		return $data; 
	}

	public static function pa_CQxRegistroEnfermeriaURPACabAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdAnestesiologiaURPA, $HoraIngreso, $HoraSalida, $HoraCoordinacion, $Glucosa, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC pa_CQxRegistroEnfermeriaURPACabAgregar ?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdAnestesiologiaURPA, $HoraIngreso, $HoraSalida, $HoraCoordinacion, $Glucosa, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function CajaGestionAgregar($TotalCobrado, $FechaCierre, $IdTurno, $IdCaja, $IdCajero, $EstadoLote, $FechaApertura, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaGestionAgregar ?,?,?,?,?,?,?,?", [$TotalCobrado, $FechaCierre, $IdTurno, $IdCaja, $IdCajero, $EstadoLote, $FechaApertura, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesQueTuvoElPacienteConstanciasPorId($idPaciente, $idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesQueTuvoElPacienteConstanciasPorId ?,?", [$idPaciente, $idAtencion]); 
		return $data; 
	}

	public static function EstadosAtencionEliminar($IdEstadoAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosAtencionEliminar ?,?", [$IdEstadoAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaSeleccionarXConsultorio($idServicioAtencionSimultanea) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaSeleccionarXConsultorio ?", [$idServicioAtencionSimultanea]); 
		return $data; 
	}

	public static function CitasSeleccionarPorPacienteYFecha($IdPaciente, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPorPacienteYFecha ?,?", [$IdPaciente, $Fecha]); 
		return $data; 
	}

	public static function TiposOrigenAtencionSeleccionarViasDeObservacionEmergencia() { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionSeleccionarViasDeObservacionEmergencia ", []); 
		return $data; 
	}

	public static function sp_ici_diario_farm($idAlmacen, $fecha, $regenerar) { 
		$data = self::DB()->select("EXEC sp_ici_diario_farm ?,?,?", [$idAlmacen, $fecha, $regenerar]); 
		return $data; 
	}

	public static function HIS_CabeceraModificar($IdHisCabecera, $IdHisLote, $NroHojaHis, $NroFormato, $IdTurno, $IdUsuario, $IdEstadoHis, $IdMedico, $IdEstablecimiento, $IdServicio, $FechaCreacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_CabeceraModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdHisCabecera, $IdHisLote, $NroHojaHis, $NroFormato, $IdTurno, $IdUsuario, $IdEstadoHis, $IdMedico, $IdEstablecimiento, $IdServicio, $FechaCreacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmTipoSalidaBienInsumoDevuelveTodos() { 
		$data = self::DB()->select("EXEC farmTipoSalidaBienInsumoDevuelveTodos ", []); 
		return $data; 
	}

	public static function SPS_SIGES_ListadoCitaDiaTurnoMedico($Fecha) { 
		$data = self::DB()->select("EXEC SPS_SIGES_ListadoCitaDiaTurnoMedico ?", [$Fecha]); 
		return $data; 
	}

	public static function CajaReembolsosAnterioresXfactura($Serie, $Numero, $IdTipoComprobante) { 
		$data = self::DB()->select("EXEC CajaReembolsosAnterioresXfactura ?,?,?", [$Serie, $Numero, $IdTipoComprobante]); 
		return $data; 
	}

	public static function pa_CQx_OrdenOperatoriaCPTMQPOListar($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC pa_CQx_OrdenOperatoriaCPTMQPOListar ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function pa_CQxObtenerCondicionIngreso($IdGrupoCondIngURPA) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerCondicionIngreso ?", [$IdGrupoCondIngURPA]); 
		return $data; 
	}

	public static function CamasEliminar($IdCama, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CamasEliminar ?,?", [$IdCama, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionPtosEliminarXcuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionPtosEliminarXcuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function farmInventarioDetalleEliminar($idInventario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioDetalleEliminar ?,?", [$idInventario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaRequerida($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaRequerida ?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde]); 
		return $data; 
	}

	public static function EstadosHistoriaClinicaSeleccionarPorId($IdEstadoHistoria) { 
		$data = self::DB()->select("EXEC EstadosHistoriaClinicaSeleccionarPorId ?", [$IdEstadoHistoria]); 
		return $data; 
	}

	public static function EmpleadosChequeaNoTengaMovimientos($idEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosChequeaNoTengaMovimientos ?", [$idEmpleado]); 
		return $data; 
	}

	public static function pa_CQxObtenerDtsOOpe($idOOperat) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerDtsOOpe ?", [$idOOperat]); 
		return $data; 
	}

	public static function FactCatalogoServiciosFiltrarCatalogoDEBB($lcFiltro, $lTipoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosFiltrarCatalogoDEBB ?,?", [$lcFiltro, $lTipoCatalogo]); 
		return $data; 
	}

	public static function TiposEmpleadosSeleccionarIdMedico($IdMedico) { 
		$data = self::DB()->select("EXEC TiposEmpleadosSeleccionarIdMedico ?", [$IdMedico]); 
		return $data; 
	}

	public static function SeleccionaProcedimientosPorCuentaYFecha($IdCuentaAtencion, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaProcedimientosPorCuentaYFecha ?,?,?", [$IdCuentaAtencion, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function ImagTipoModalidadSalaAgregar($TipoModalidadSala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagTipoModalidadSalaAgregar ?,?,?,?,?,?", [$TipoModalidadSala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesSeleccionarPorIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesSeleccionarPorIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function CatalogoServiciosActualizaPartidaXidProducto($ValorIdPartidaNULL, $IdPartida, $IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoServiciosActualizaPartidaXidProducto ?,?,?", [$ValorIdPartidaNULL, $IdPartida, $IdProducto]); 
		return $data; 
	}

	public static function FacturacionBienesInsumosEliminar($IdFacturacionBienes, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesInsumosEliminar ?,?", [$IdFacturacionBienes, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxRegAnestesiologiaChequeoEnfermeriaListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxRegAnestesiologiaChequeoEnfermeriaListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function CajaGestionActualizaFechaCierreXidCaja($fechaCierre, $idCaja) { 
		$data = self::DB()->select("EXEC CajaGestionActualizaFechaCierreXidCaja ?,?", [$fechaCierre, $idCaja]); 
		return $data; 
	}

	public static function AtencionesQueTuvoElPacienteConstancias($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesQueTuvoElPacienteConstancias ?", [$idPaciente]); 
		return $data; 
	}

	public static function EstadosAtencionAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosAtencionAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicosSeleccionarPorEspecialidad($IdEspecialidad) { 
		$data = self::DB()->select("EXEC MedicosSeleccionarPorEspecialidad ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function CitasSeleccionarPorNroCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPorNroCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function ListbarItemsSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ListbarItemsSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmTipoProductosSismedDevuelveTodos() { 
		$data = self::DB()->select("EXEC farmTipoProductosSismedDevuelveTodos ", []); 
		return $data; 
	}

	public static function SPS_SIGES_ProgramaDiaMedico($Fecha) { 
		$data = self::DB()->select("EXEC SPS_SIGES_ProgramaDiaMedico ?", [$Fecha]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosHospSeleccionarXIdProducto($IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosHospSeleccionarXIdProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosEliminarXIdAtencion($lIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosEliminarXIdAtencion ?", [$lIdAtencion]); 
		return $data; 
	}

	public static function RolesPermisosSeleccionarPorRol($IdRol) { 
		$data = self::DB()->select("EXEC RolesPermisosSeleccionarPorRol ?", [$IdRol]); 
		return $data; 
	}

	public static function CamasBuscarCodigoDeCama($lcCodigoCama, $IdServicioPropietario) { 
		$data = self::DB()->select("EXEC CamasBuscarCodigoDeCama ?,?", [$lcCodigoCama, $IdServicioPropietario]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionPtosActualizar($lbNueva, $IdCuentaAtencion, $idPuntoCarga, $TotalConsumos, $TotalPagos, $TotalPagosReembolso) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionPtosActualizar ?,?,?,?,?,?", [$lbNueva, $IdCuentaAtencion, $idPuntoCarga, $TotalConsumos, $TotalPagos, $TotalPagosReembolso]); 
		return $data; 
	}

	public static function farmInventarioDetalleDevuelveProductosLotesPorId($lnIdInventario) { 
		$data = self::DB()->select("EXEC farmInventarioDetalleDevuelveProductosLotesPorId ?", [$lnIdInventario]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaReqDesdeHastaFechaSolicitud($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaReqDesdeHastaFechaSolicitud ?,?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function EstadosHistoriaClinicaModificar($Descripcion, $IdEstadoHistoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosHistoriaClinicaModificar ?,?,?", [$Descripcion, $IdEstadoHistoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaListaMedicos($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaListaMedicos ?", [$idAtencion]); 
		return $data; 
	}

	public static function HistoriasSolicitadasModificar($IdMotivo, $HoraRequerida, $FechaRequerida, $HoraSolicitud, $FechaSolicitud, $IdPaciente, $IdHistoriaSolicitada, $IdEmpleadoSolicita, $IdMovimiento, $Observacion, $IdServicio, $IdUsuarioAuditoria, $idAtencion) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdMotivo, $HoraRequerida, $FechaRequerida, $HoraSolicitud, $FechaSolicitud, $IdPaciente, $IdHistoriaSolicitada, $IdEmpleadoSolicita, $IdMovimiento, $Observacion, $IdServicio, $IdUsuarioAuditoria, $idAtencion]); 
		return $data; 
	}

	public static function FactCatalogoServiciosFiltrarCatalogoBase($lcFiltro) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosFiltrarCatalogoBase ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ProConsultarDatosCabecera($IdPrograma, $IdProCabecera) { 
		$data = self::DB()->select("EXEC ProConsultarDatosCabecera ?,?", [$IdPrograma, $IdProCabecera]); 
		return $data; 
	}

	public static function SeleccionaProcedimientosPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SeleccionaProcedimientosPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ConsultaTiposFinanciamientoXidTipoFinanciamiento($idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC ConsultaTiposFinanciamientoXidTipoFinanciamiento ?", [$idTipoFinanciamiento]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function CatalogoServicioActualizaNULLenIdPartida($IdPartida) { 
		$data = self::DB()->select("EXEC CatalogoServicioActualizaNULLenIdPartida ?", [$IdPartida]); 
		return $data; 
	}

	public static function HisLoteXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC HisLoteXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxRecuperacionPostAnestesicaCabAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdAnestesiologiaURPA, $FechaIngreso, $HoraIngreso, $FechaEgreso, $HoraEgreso, $ObservacionMedica, $Pendientes, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC pa_CQxRecuperacionPostAnestesicaCabAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdAnestesiologiaURPA, $FechaIngreso, $HoraIngreso, $FechaEgreso, $HoraEgreso, $ObservacionMedica, $Pendientes, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function CajaGestionActualizaFechaCierre($fechaCierre, $idGestionCaja) { 
		$data = self::DB()->select("EXEC CajaGestionActualizaFechaCierre ?,?", [$fechaCierre, $idGestionCaja]); 
		return $data; 
	}

	public static function AtencionesQueTuvoElPaciente($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesQueTuvoElPaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function EquivalenciaCPT_SMIseleccionarTodos() { 
		$data = self::DB()->select("EXEC EquivalenciaCPT_SMIseleccionarTodos ", []); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarPorMedico($IdMedico) { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarPorMedico ?", [$IdMedico]); 
		return $data; 
	}

	public static function CitasSeleccionarPorMedicoYFecha($IdMedico, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPorMedicoYFecha ?,?", [$IdMedico, $Fecha]); 
		return $data; 
	}

	public static function ListbarItemsSeleccionarPorId($IdListItem) { 
		$data = self::DB()->select("EXEC ListbarItemsSeleccionarPorId ?", [$IdListItem]); 
		return $data; 
	}

	public static function FarmTipoRecetaDevuelveTodos() { 
		$data = self::DB()->select("EXEC FarmTipoRecetaDevuelveTodos ", []); 
		return $data; 
	}

	public static function SPS_SIGES_Medicos() { 
		$data = self::DB()->select("EXEC SPS_SIGES_Medicos ", []); 
		return $data; 
	}

	public static function CatalogoBienesInsumosHospSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosHospSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtencionesDiagnosticosEliminarPorIdAtencion($lIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosEliminarPorIdAtencion ?", [$lIdAtencion]); 
		return $data; 
	}

	public static function RolesPermisosSeleccionarPorId($IdRolPermiso) { 
		$data = self::DB()->select("EXEC RolesPermisosSeleccionarPorId ?", [$IdRolPermiso]); 
		return $data; 
	}

	public static function CamasAgregar($Y, $X, $IdPaciente, $IdServicioUbicacionActual, $Codigo, $IdEstadoCama, $IdCondicionOcupacion, $IdTiposCama, $IdServicioPropietario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CamasAgregar ?,?,?,?,?,?,?,?,?,?", [$Y, $X, $IdPaciente, $IdServicioUbicacionActual, $Codigo, $IdEstadoCama, $IdCondicionOcupacion, $IdTiposCama, $IdServicioPropietario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaFormaPagoComprobanteAgregar($IdTipoFormaPago, $IdTipoMoneda, $IdComprobantePago, $Importe, $TotalSoles, $TipoCambio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaFormaPagoComprobanteAgregar ?,?,?,?,?,?,?", [$IdTipoFormaPago, $IdTipoMoneda, $IdComprobantePago, $Importe, $TotalSoles, $TipoCambio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmInventarioDetalleAgregar($idInventario, $idProducto, $Lote, $FechaVencimiento, $Cantidad, $Precio, $RegistroSanitario, $idTipoSalidaBienInsumo, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $EsHistoricoSaldo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioDetalleAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$idInventario, $idProducto, $Lote, $FechaVencimiento, $Cantidad, $Precio, $RegistroSanitario, $idTipoSalidaBienInsumo, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $EsHistoricoSaldo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaReqDesdeHastaFechaSolDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaReqDesdeHastaFechaSolDesdeHasta ?,?,?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function EstadosHistoriaClinicaEliminar($IdEstadoHistoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosHistoriaClinicaEliminar ?,?", [$IdEstadoHistoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaActualServicio($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaActualServicio ?", [$idAtencion]); 
		return $data; 
	}

	public static function LabItemsCptSeleccionarPorId($idProductoCpt) { 
		$data = self::DB()->select("EXEC LabItemsCptSeleccionarPorId ?", [$idProductoCpt]); 
		return $data; 
	}

	public static function FactCatalogoServiciosFiltrarCatalogo($lcFiltro, $lTipoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosFiltrarCatalogo ?,?", [$lcFiltro, $lTipoCatalogo]); 
		return $data; 
	}

	public static function ProConsultarControles($IdPrograma, $IdProCabecera) { 
		$data = self::DB()->select("EXEC ProConsultarControles ?,?", [$IdPrograma, $IdProCabecera]); 
		return $data; 
	}

	public static function SeleccionaLaboratorioPorCuentaYServicioYFecha($IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaLaboratorioPorCuentaYServicioYFecha ?,?,?,?", [$IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function TiposFinanciamientoAgregar($Descripcion, $IdTipoFinanciamiento, $esOficina, $esSalida, $SeIngresPrecios, $EsFarmacia, $idCajaTiposComprobante, $tipoVenta, $SeImprimeComprobante, $esFuenteFinanciamiento, $GeneraPago, $idTipoConcepto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposFinanciamientoAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$Descripcion, $IdTipoFinanciamiento, $esOficina, $esSalida, $SeIngresPrecios, $EsFarmacia, $idCajaTiposComprobante, $tipoVenta, $SeImprimeComprobante, $esFuenteFinanciamiento, $GeneraPago, $idTipoConcepto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarXfechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarXfechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function BuscaOtrosCPTyExamenesparaFormatoHIS($lnIdCuentaAtencion, $lnIdPuntoCarga) { 
		$data = self::DB()->select("EXEC BuscaOtrosCPTyExamenesparaFormatoHIS ?,?", [$lnIdCuentaAtencion, $lnIdPuntoCarga]); 
		return $data; 
	}

	public static function PreparaTablasDBFhisLote() { 
		$data = self::DB()->select("EXEC PreparaTablasDBFhisLote ", []); 
		return $data; 
	}

	public static function pa_CQxSignosVitalesRecuperacionModificar($IdProgramacionSala, $IdSignosVitales, $VariableDato, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxSignosVitalesRecuperacionModificar ?,?,?,?,?", [$IdProgramacionSala, $IdSignosVitales, $VariableDato, $idusuario, $estacion]); 
		return $data; 
	}

	public static function ServiciosEliminar($IdServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ServiciosEliminar ?,?", [$IdServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarCEPorFechaIngresoYplan($FechaInicio, $FechaFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarCEPorFechaIngresoYplan ?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function CQxMantenimientoAnestesiaSeleccionarPorId($IdMantenimientoAnestesia) { 
		$data = self::DB()->select("EXEC CQxMantenimientoAnestesiaSeleccionarPorId ?", [$IdMantenimientoAnestesia]); 
		return $data; 
	}

	public static function MedicosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC MedicosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CitasSeleccionarPorIdProgramacion($idProgramacion) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPorIdProgramacion ?", [$idProgramacion]); 
		return $data; 
	}

	public static function ListbarItemsModificar($KeyIcon, $Indice, $Clave, $Texto, $IdListGrupo, $IdListItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ListbarItemsModificar ?,?,?,?,?,?,?", [$KeyIcon, $Indice, $Clave, $Texto, $IdListGrupo, $IdListItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesSeleccionarPorIdCuenta($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesSeleccionarPorIdCuenta ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function farmTipoInventarioSeleccionarTodos() { 
		$data = self::DB()->select("EXEC farmTipoInventarioSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SPS_SIGES_Citas_HIS($IdProg) { 
		$data = self::DB()->select("EXEC SPS_SIGES_Citas_HIS ?", [$IdProg]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosSeleccionarSoloConPreciosEnSIS() { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosSeleccionarSoloConPreciosEnSIS ", []); 
		return $data; 
	}

	public static function AtencionesDiagnosticosEliminar($IdAtencionDiagnostico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosEliminar ?,?", [$IdAtencionDiagnostico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesPermisosModificar($IdRol, $IdPermiso, $IdRolPermiso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesPermisosModificar ?,?,?,?", [$IdRol, $IdPermiso, $IdRolPermiso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasActualizarXIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC CamasActualizarXIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function CajaDevuelveNombreImpresoraPorId($IdCaja) { 
		$data = self::DB()->select("EXEC CajaDevuelveNombreImpresoraPorId ?", [$IdCaja]); 
		return $data; 
	}

	public static function PadronNominal_DetalleSeleccionarTodos() { 
		$data = self::DB()->select("EXEC PadronNominal_DetalleSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedicoFechaReqDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedicoFechaReqDesdeHasta ?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaRequeridaDesde, $FechaRequeridaHasta]); 
		return $data; 
	}

	public static function EstadosHistoriaClinicaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosHistoriaClinicaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesSinAltaMedicaEnHospEmerg() { 
		$data = self::DB()->select("EXEC PacientesSinAltaMedicaEnHospEmerg ", []); 
		return $data; 
	}

	public static function LabItemsCptModificarUno($idProductoCpt, $ordenXresultado, $idGrupo, $idItemGrupo, $idItem, $ValorSiEsCombo, $ValorReferencial, $Metodo, $SoloNumero, $SoloTexto, $SoloCombo, $SoloCheck, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsCptModificarUno ?,?,?,?,?,?,?,?,?,?,?,?,?", [$idProductoCpt, $ordenXresultado, $idGrupo, $idItemGrupo, $idItem, $ValorSiEsCombo, $ValorReferencial, $Metodo, $SoloNumero, $SoloTexto, $SoloCombo, $SoloCheck, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesActualizarPacienteSSES($ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $FechaNacimiento, $Autogenerado, $DireccionDomicilio, $IdTipoSexo, $NroHistoriaClinica, $IdTipoNumeracion) { 
		$data = self::DB()->select("EXEC PacientesActualizarPacienteSSES ?,?,?,?,?,?,?,?,?,?", [$ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $FechaNacimiento, $Autogenerado, $DireccionDomicilio, $IdTipoSexo, $NroHistoriaClinica, $IdTipoNumeracion]); 
		return $data; 
	}

	public static function ProConsultarCabeceraControlPorIdPacienteIdAtencion($IdPrograma, $IdPaciente, $IdAtencion) { 
		$data = self::DB()->select("EXEC ProConsultarCabeceraControlPorIdPacienteIdAtencion ?,?,?", [$IdPrograma, $IdPaciente, $IdAtencion]); 
		return $data; 
	}

	public static function SeleccionaLaboratorioPorCuentaYServicio($IdCuentaAtencion, $ServicioPaciente) { 
		$data = self::DB()->select("EXEC SeleccionaLaboratorioPorCuentaYServicio ?,?", [$IdCuentaAtencion, $ServicioPaciente]); 
		return $data; 
	}

	public static function EstadosCuentaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EstadosCuentaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServicioDespachoXfechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoXfechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function BuscaAtencionesCptCEparaFormatoHIS($lnIdCuentaAtencion, $lnIdPuntoCarga) { 
		$data = self::DB()->select("EXEC BuscaAtencionesCptCEparaFormatoHIS ?,?", [$lnIdCuentaAtencion, $lnIdPuntoCarga]); 
		return $data; 
	}

	public static function PreparaTablasDBFhisA() { 
		$data = self::DB()->select("EXEC PreparaTablasDBFhisA ", []); 
		return $data; 
	}

	public static function pa_CQxSignosVitalesRecuperacionListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxSignosVitalesRecuperacionListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function EspecialidadesXidTipoServicioIdDepartamento($IdTipoServicio, $IdDepartamento) { 
		$data = self::DB()->select("EXEC EspecialidadesXidTipoServicioIdDepartamento ?,?", [$IdTipoServicio, $IdDepartamento]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarPorId($IdComprobantePago) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarPorId ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function CQxMantenimientoAnestesiaModificar($IdMantenimientoAnestesia, $IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxMantenimientoAnestesiaModificar ?,?,?,?,?,?,?,?,?", [$IdMantenimientoAnestesia, $IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesXcuenta($ml_idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesXcuenta ?", [$ml_idCuentaAtencion]); 
		return $data; 
	}

	public static function CitasSeleccionarPorId($IdCita) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPorId ?", [$IdCita]); 
		return $data; 
	}

	public static function ListbarItemsEliminar($IdListItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ListbarItemsEliminar ?,?", [$IdListItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDePacienteElmismoDiaCE($lnIdPaciente, $ldFecha) { 
		$data = self::DB()->select("EXEC AtencionesDePacienteElmismoDiaCE ?,?", [$lnIdPaciente, $ldFecha]); 
		return $data; 
	}

	public static function FarmTipoDocumentosModificaCorrelativo() { 
		$data = self::DB()->select("EXEC FarmTipoDocumentosModificaCorrelativo ", []); 
		return $data; 
	}

	public static function CatalogoBienesSeleccionarPorIdYtipoFinanciamiento($idProducto, $TipoFinanciamiento) { 
		$data = self::DB()->select("EXEC CatalogoBienesSeleccionarPorIdYtipoFinanciamiento ?,?", [$idProducto, $TipoFinanciamiento]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosEgresoSeleccionarPorAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosEgresoSeleccionarPorAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function RolesPermisosEliminarPorIdRol($lIdRol) { 
		$data = self::DB()->select("EXEC RolesPermisosEliminarPorIdRol ?", [$lIdRol]); 
		return $data; 
	}

	public static function CamasActualizaIdPaciente($lIdPaciente, $lIdCama) { 
		$data = self::DB()->select("EXEC CamasActualizaIdPaciente ?,?", [$lIdPaciente, $lIdCama]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovXidatencion($idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovXidatencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function ReporteHistoriasSolicitadasCEPorMedico($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron) { 
		$data = self::DB()->select("EXEC ReporteHistoriasSolicitadasCEPorMedico ?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron]); 
		return $data; 
	}

	public static function CQxConsentimientoInformadoCabSeleccionarPorId($IdConsentimientoInformadoCab) { 
		$data = self::DB()->select("EXEC CQxConsentimientoInformadoCabSeleccionarPorId ?", [$IdConsentimientoInformadoCab]); 
		return $data; 
	}

	public static function LabItemsCptModificar($idProductoCpt, $ordenXresultado, $idGrupo, $idItemGrupo, $idItem, $ValorSiEsCombo, $ValorReferencial, $Metodo, $SoloNumero, $SoloTexto, $SoloCombo, $SoloCheck, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsCptModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$idProductoCpt, $ordenXresultado, $idGrupo, $idItemGrupo, $idItem, $ValorSiEsCombo, $ValorReferencial, $Metodo, $SoloNumero, $SoloTexto, $SoloCombo, $SoloCheck, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesBusquedaDeAtenciones($IdPaciente, $IdTipoNumeracion, $NroHistoriaClinica, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre) { 
		$data = self::DB()->select("EXEC AtencionesBusquedaDeAtenciones ?,?,?,?,?,?", [$IdPaciente, $IdTipoNumeracion, $NroHistoriaClinica, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre]); 
		return $data; 
	}

	public static function pa_CQxVerificacionCirugiaDetModificar($IdProgramacionSala, $IdPreguntasVerificacionCirugiaCQx, $SI, $NO, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxVerificacionCirugiaDetModificar ?,?,?,?,?,?", [$IdProgramacionSala, $IdPreguntasVerificacionCirugiaCQx, $SI, $NO, $idusuario, $estacion]); 
		return $data; 
	}

	public static function SeleccionaLaboratorioPorCuentaYFecha($IdCuentaAtencion, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaLaboratorioPorCuentaYFecha ?,?,?", [$IdCuentaAtencion, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function EstadosCuentaSeleccionarPorId($IdEstado) { 
		$data = self::DB()->select("EXEC EstadosCuentaSeleccionarPorId ?", [$IdEstado]); 
		return $data; 
	}

	public static function CamasSeleccionarPorIdServicio($IdServicio) { 
		$data = self::DB()->select("EXEC CamasSeleccionarPorIdServicio ?", [$IdServicio]); 
		return $data; 
	}

	public static function DesagregaCuentasItemsXServHosp($IdProductoCpt) { 
		$data = self::DB()->select("EXEC DesagregaCuentasItemsXServHosp ?", [$IdProductoCpt]); 
		return $data; 
	}

	public static function PreparaTablasDBFhis1() { 
		$data = self::DB()->select("EXEC PreparaTablasDBFhis1 ", []); 
		return $data; 
	}

	public static function pa_CQxSignosVitalesAltaModificar($IdProgramacionSala, $IdSignosVitales, $VariableDato, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxSignosVitalesAltaModificar ?,?,?,?,?", [$IdProgramacionSala, $IdSignosVitales, $VariableDato, $idusuario, $estacion]); 
		return $data; 
	}

	public static function EspecialidadesXidTipoServicio($IdTipoServicio) { 
		$data = self::DB()->select("EXEC EspecialidadesXidTipoServicio ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarPorFechasSoloFarmacia($FechaInicio, $HoraInicio, $FechaFin, $HoraFin, $TodasFarmacias, $IdAlmacen) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarPorFechasSoloFarmacia ?,?,?,?,?,?", [$FechaInicio, $HoraInicio, $FechaFin, $HoraFin, $TodasFarmacias, $IdAlmacen]); 
		return $data; 
	}

	public static function CQxMantenimientoAnestesiaEliminar($IdMantenimientoAnestesia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxMantenimientoAnestesiaEliminar ?,?", [$IdMantenimientoAnestesia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmRegeneraSaldosMayorAFecha($fechaCreacion) { 
		$data = self::DB()->select("EXEC FarmRegeneraSaldosMayorAFecha ?", [$fechaCreacion]); 
		return $data; 
	}

	public static function CitasSeleccionarPacientePorMedicoYFecha($IdMedico, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarPacientePorMedicoYFecha ?,?", [$IdMedico, $Fecha]); 
		return $data; 
	}

	public static function ListbarItemsAgregar($KeyIcon, $Indice, $Clave, $Texto, $IdListGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ListbarItemsAgregar ?,?,?,?,?,?", [$KeyIcon, $Indice, $Clave, $Texto, $IdListGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function sp_ici_diario($fecha, $regenerar) { 
		$data = self::DB()->select("EXEC sp_ici_diario ?,?", [$fecha, $regenerar]); 
		return $data; 
	}

	public static function PerinatalAtencionMedicamentosSeleccionarPorId($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionMedicamentosSeleccionarPorId ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function FarmTipoDocumentosDevuelveTodos() { 
		$data = self::DB()->select("EXEC FarmTipoDocumentosDevuelveTodos ", []); 
		return $data; 
	}

	public static function SPS_SIGES_ObtenerCta($Cuenta) { 
		$data = self::DB()->select("EXEC SPS_SIGES_ObtenerCta ?", [$Cuenta]); 
		return $data; 
	}

	public static function ConsultaAjusteXAlmacen($IdAlmacenA) { 
		$data = self::DB()->select("EXEC ConsultaAjusteXAlmacen ?", [$IdAlmacenA]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosCEparaFormatoHISCitados($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosCEparaFormatoHISCitados ?", [$idAtencion]); 
		return $data; 
	}

	public static function RolesPermisosEliminar($IdRolPermiso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesPermisosEliminar ?,?", [$IdRolPermiso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasObtenerConElMismoCodigo($codigo, $IdCama) { 
		$data = self::DB()->select("EXEC CamasObtenerConElMismoCodigo ?,?", [$codigo, $IdCama]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovUltimo() { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovUltimo ", []); 
		return $data; 
	}

	public static function DiagnosticosAgregarPorCodigoDescripcionDatosCompletos($CodigoCie2004, $Descripcion, $EdadMaxDias, $EdadMinDias, $IdTipoSexo, $FechaInicioVigencia, $EsActivo) { 
		$data = self::DB()->select("EXEC DiagnosticosAgregarPorCodigoDescripcionDatosCompletos ?,?,?,?,?,?,?", [$CodigoCie2004, $Descripcion, $EdadMaxDias, $EdadMinDias, $IdTipoSexo, $FechaInicioVigencia, $EsActivo]); 
		return $data; 
	}

	public static function RecetaDiagnosticosPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC RecetaDiagnosticosPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function CQxConsentimientoInformadoCabModificar($IdConsentimientoInformadoCab, $IdPaciente, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxConsentimientoInformadoCabModificar ?,?,?,?,?,?,?,?", [$IdConsentimientoInformadoCab, $IdPaciente, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposActividadesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposActividadesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabItemsCptEliminar($idProductoCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsCptEliminar ?,?", [$idProductoCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CompruebaDatos($Tabla, $Campo, $Valor) { 
		$data = self::DB()->select("EXEC CompruebaDatos ?,?,?", [$Tabla, $Campo, $Valor]); 
		return $data; 
	}

	public static function pa_CQxVerificacionCirugiaDetListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxVerificacionCirugiaDetListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function SeleccionaLaboratorioPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SeleccionaLaboratorioPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function EstadosCuentaModificar($Descripcion, $IdEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosCuentaModificar ?,?,?", [$Descripcion, $IdEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaXmedicoFechaHOra($IdMedico, $Fecha, $Hora) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaXmedicoFechaHOra ?,?,?", [$IdMedico, $Fecha, $Hora]); 
		return $data; 
	}

	public static function CQx_ListarDiagnosticosFavoritos() { 
		$data = self::DB()->select("EXEC CQx_ListarDiagnosticosFavoritos ", []); 
		return $data; 
	}

	public static function PreparaTablasDBFsip2000() { 
		$data = self::DB()->select("EXEC PreparaTablasDBFsip2000 ", []); 
		return $data; 
	}

	public static function pa_CQxSignosVitalesAltaListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxSignosVitalesAltaListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarXcodigoHIS($CodigoServicioHIS) { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarXcodigoHIS ?", [$CodigoServicioHIS]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarPorFechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarPorFechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function CQxMantenimientoAnestesiaAgregar($IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxMantenimientoAnestesiaAgregar ?,?,?,?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmRegeneraSaldos() { 
		$data = self::DB()->select("EXEC FarmRegeneraSaldos ", []); 
		return $data; 
	}

	public static function CitasPorAtencion($IdServicio, $Fecha) { 
		$data = self::DB()->select("EXEC CitasPorAtencion ?,?", [$IdServicio, $Fecha]); 
		return $data; 
	}

	public static function RefConObtenerFuenteFinanciamiento($CodigoHIS) { 
		$data = self::DB()->select("EXEC RefConObtenerFuenteFinanciamiento ?", [$CodigoHIS]); 
		return $data; 
	}

	public static function PerinatalAtencionMedicamentosModificar($idPerinatalAtencion, $idModulo, $idProducto, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionMedicamentosModificar ?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $idProducto, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServiciosModificar($FechaCreacion, $IdProducto, $PrecioUnitario, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdPartidaPresupuestal, $IdCentroCosto, $IdServicioInternamiento, $IdComprobantePago, $TotalPorPagar, $IdAtencion, $IdFacturacionServicio, $IdUsuarioModifica, $IdPuntoCarga, $FechaModificacion, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $Cantidad, $IdUsuarioCrea, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionServiciosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$FechaCreacion, $IdProducto, $PrecioUnitario, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdPartidaPresupuestal, $IdCentroCosto, $IdServicioInternamiento, $IdComprobantePago, $TotalPorPagar, $IdAtencion, $IdFacturacionServicio, $IdUsuarioModifica, $IdPuntoCarga, $FechaModificacion, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $Cantidad, $IdUsuarioCrea, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function SP_SIGES_ListadoCitasFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC SP_SIGES_ListadoCitasFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosXcodigoYtipofinanciamiento($IdTipoFinanciamiento, $codigo) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosXcodigoYtipofinanciamiento ?,?", [$IdTipoFinanciamiento, $codigo]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosCEparaFormatoHIS($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosCEparaFormatoHIS ?", [$idAtencion]); 
		return $data; 
	}

	public static function RolesPermisosAgregar($IdRol, $IdPermiso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesPermisosAgregar ?,?,?", [$IdRol, $IdPermiso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasSeleccionarXcodigo($codigo) { 
		$data = self::DB()->select("EXEC CamasSeleccionarXcodigo ?", [$codigo]); 
		return $data; 
	}

	public static function TiposEstadoCivilXidEstadoCivil($IdEstadoCivil) { 
		$data = self::DB()->select("EXEC TiposEstadoCivilXidEstadoCivil ?", [$IdEstadoCivil]); 
		return $data; 
	}

	public static function DiagnosticosAgregarPorCodigoDescripcion($CodigoCie2004, $Descripcion) { 
		$data = self::DB()->select("EXEC DiagnosticosAgregarPorCodigoDescripcion ?,?", [$CodigoCie2004, $Descripcion]); 
		return $data; 
	}

	public static function PerinatalAtencionXidPaciente($lnIdPaciente) { 
		$data = self::DB()->select("EXEC PerinatalAtencionXidPaciente ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function CQxConsentimientoInformadoCabAgregar($IdPaciente, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC CQxConsentimientoInformadoCabAgregar ?,?,?", [$IdPaciente, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospActualizaPrecio($idProducto, $idTipoFinanciamiento, $precio) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospActualizaPrecio ?,?,?", [$idProducto, $idTipoFinanciamiento, $precio]); 
		return $data; 
	}

	public static function LabItemsCptAgregar($idProductoCpt, $ordenXresultado, $idGrupo, $idItemGrupo, $idItem, $ValorSiEsCombo, $ValorReferencial, $Metodo, $SoloNumero, $SoloTexto, $SoloCombo, $SoloCheck, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabItemsCptAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$idProductoCpt, $ordenXresultado, $idGrupo, $idItemGrupo, $idItem, $ValorSiEsCombo, $ValorReferencial, $Metodo, $SoloNumero, $SoloTexto, $SoloCombo, $SoloCheck, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ColegiosHISseleccionarTodos() { 
		$data = self::DB()->select("EXEC ColegiosHISseleccionarTodos ", []); 
		return $data; 
	}

	public static function pa_CQxVerificacionCirugiaDetEliminar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxVerificacionCirugiaDetEliminar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function SeleccionaInsumosPorCuentaYServicioYFecha($IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaInsumosPorCuentaYServicioYFecha ?,?,?,?", [$IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function EstadosCuentaEliminar($IdEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosCuentaEliminar ?,?", [$IdEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesXfechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesXfechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function CQx_ListarDiagnosticosComunes() { 
		$data = self::DB()->select("EXEC CQx_ListarDiagnosticosComunes ", []); 
		return $data; 
	}

	public static function FarmaciaRecetasDetalleSeleccionarPorId($IdRecetaDetalle) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasDetalleSeleccionarPorId ?", [$IdRecetaDetalle]); 
		return $data; 
	}

	public static function pa_CQxVerificacionCirugiaCabAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC pa_CQxVerificacionCirugiaCabAgregar ?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function MedicosSeleccionarPorIdMedicoPlanilla($IdMedico) { 
		$data = self::DB()->select("EXEC MedicosSeleccionarPorIdMedicoPlanilla ?", [$IdMedico]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarAdelantosPorIdCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarAdelantosPorIdCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function DevuelveDiagnosticoSegunSubComponente($IdSubComponente) { 
		$data = self::DB()->select("EXEC DevuelveDiagnosticoSegunSubComponente ?", [$IdSubComponente]); 
		return $data; 
	}

	public static function AtenIntePlanDesDetalleSeleccionarPorId($IdItemPlanDesarrollo) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesDetalleSeleccionarPorId ?", [$IdItemPlanDesarrollo]); 
		return $data; 
	}

	public static function Enfermeria_TotalDatosGrafico() { 
		$data = self::DB()->select("EXEC Enfermeria_TotalDatosGrafico ", []); 
		return $data; 
	}

	public static function PerinatalAtencionMedicamentosEliminarXidAtencion($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionMedicamentosEliminarXidAtencion ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmHistPrecioSeleccionarPorId($idHistPrecio) { 
		$data = self::DB()->select("EXEC farmHistPrecioSeleccionarPorId ?", [$idHistPrecio]); 
		return $data; 
	}

	public static function SPS_SIGES_BuscarCie10($cCondicion, $cCodigoCIE10, $cDescripcion) { 
		$data = self::DB()->select("EXEC SPS_SIGES_BuscarCie10 ?,?,?", [$cCondicion, $cCodigoCIE10, $cDescripcion]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarPorIdYtipoFinanciamiento($IdTipoFinanciamiento, $idProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarPorIdYtipoFinanciamiento ?,?", [$IdTipoFinanciamiento, $idProducto]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosAgregar($IdSubclasificacionDx, $IdClasificacionDx, $IdDiagnostico, $IdAtencion, $labConfHIS, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosAgregar ?,?,?,?,?,?,?,?", [$IdSubclasificacionDx, $IdClasificacionDx, $IdDiagnostico, $IdAtencion, $labConfHIS, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProCabeceraAgregar($IdPrograma, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProCabeceraAgregar ?,?,?", [$IdPrograma, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasSeleccionarPorServicioUbicacionActual($IdServicio) { 
		$data = self::DB()->select("EXEC CamasSeleccionarPorServicioUbicacionActual ?", [$IdServicio]); 
		return $data; 
	}

	public static function FarmComponenteDevuelveTodos() { 
		$data = self::DB()->select("EXEC FarmComponenteDevuelveTodos ", []); 
		return $data; 
	}

	public static function DiagnosticosAgregar($Intrahospitalario, $Descripcion, $CodigoCIE9, $CodigoCIE10, $CodigoExportacion, $IdTipoSexo, $Morbilidad, $IdCategoria, $Restriccion, $EdadMaxDias, $EdadMinDias, $CodigoCIE2004, $IdCapitulo, $IdGrupo, $Gestacion, $DescripcionMINSA, $codigoCIEsinPto, $FechaInicioVigencia, $EsActivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Intrahospitalario, $Descripcion, $CodigoCIE9, $CodigoCIE10, $CodigoExportacion, $IdTipoSexo, $Morbilidad, $IdCategoria, $Restriccion, $EdadMaxDias, $EdadMinDias, $CodigoCIE2004, $IdCapitulo, $IdGrupo, $Gestacion, $DescripcionMINSA, $codigoCIEsinPto, $FechaInicioVigencia, $EsActivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC PerinatalAtencionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ListaPaisesPorCodigoNombre($codigo, $nombre) { 
		$data = self::DB()->select("EXEC ListaPaisesPorCodigoNombre ?,?", [$codigo, $nombre]); 
		return $data; 
	}

	public static function sighWebActualizaDatosEESSrenaes($fecha) { 
		$data = self::DB()->select("EXEC sighWebActualizaDatosEESSrenaes ?", [$fecha]); 
		return $data; 
	}

	public static function ProductoEsParaOrdenesMedicas($IdProducto) { 
		$data = self::DB()->select("EXEC ProductoEsParaOrdenesMedicas ?", [$IdProducto]); 
		return $data; 
	}

	public static function PacientesDatosAdicionalesModificar($idPaciente, $antecedentes, $antecedAlergico, $antecedObstetrico, $antecedQuirurgico, $antecedFamiliar, $antecedPatologico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesDatosAdicionalesModificar ?,?,?,?,?,?,?,?", [$idPaciente, $antecedentes, $antecedAlergico, $antecedObstetrico, $antecedQuirurgico, $antecedFamiliar, $antecedPatologico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProCabeceraDatoSeleccionarPorId($IdPrograma, $IdProCabecera, $IdCabDato) { 
		$data = self::DB()->select("EXEC ProCabeceraDatoSeleccionarPorId ?,?,?", [$IdPrograma, $IdProCabecera, $IdCabDato]); 
		return $data; 
	}

	public static function SeleccionaInsumosPorCuentaYServicio($IdCuentaAtencion, $ServicioPaciente) { 
		$data = self::DB()->select("EXEC SeleccionaInsumosPorCuentaYServicio ?,?", [$IdCuentaAtencion, $ServicioPaciente]); 
		return $data; 
	}

	public static function EstadosCuentaDevuelveTodos() { 
		$data = self::DB()->select("EXEC EstadosCuentaDevuelveTodos ", []); 
		return $data; 
	}

	public static function FactOrdenesBienesActualizaExoneracion($idOrden, $importeExonerado, $idUsuarioExonera) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesActualizaExoneracion ?,?,?", [$idOrden, $importeExonerado, $idUsuarioExonera]); 
		return $data; 
	}

	public static function TiposTarifaCptSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposTarifaCptSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmaciaRecetasSeleccionarPorId($IdReceta) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasSeleccionarPorId ?", [$IdReceta]); 
		return $data; 
	}

	public static function FacturacionServicioPagosPorCuentaTodos($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosPorCuentaTodos ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function MedicosSeleccionarPorId($IdMedico) { 
		$data = self::DB()->select("EXEC MedicosSeleccionarPorId ?", [$IdMedico]); 
		return $data; 
	}

	public static function DevuelveDescripcionTipoServicioSegunIdTipoServicio($IdTipoServicio) { 
		$data = self::DB()->select("EXEC DevuelveDescripcionTipoServicioSegunIdTipoServicio ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function AtenIntePlanDesDetalleModificar($IdItemPlanDesarrollo, $IdItemDesarrollo, $OrdenItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesDetalleModificar ?,?,?,?", [$IdItemPlanDesarrollo, $IdItemDesarrollo, $OrdenItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ClientesSeleccionarPorId($IdPaciente) { 
		$data = self::DB()->select("EXEC ClientesSeleccionarPorId ?", [$IdPaciente]); 
		return $data; 
	}

	public static function RecetasListadoViasAdministracion() { 
		$data = self::DB()->select("EXEC RecetasListadoViasAdministracion ", []); 
		return $data; 
	}

	public static function PerinatalAtencionMedicamentosEliminar($idPerinatalAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionMedicamentosEliminar ?,?", [$idPerinatalAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServiciosEliminarServicio($IdAtencion, $IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServiciosEliminarServicio ?,?,?", [$IdAtencion, $IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SPS_SIGES_BuscarMedicos($cApePat, $cApeMat, $cNombres) { 
		$data = self::DB()->select("EXEC SPS_SIGES_BuscarMedicos ?,?,?", [$cApePat, $cApeMat, $cNombres]); 
		return $data; 
	}

	public static function ExportaPreciosSismed() { 
		$data = self::DB()->select("EXEC ExportaPreciosSismed ", []); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarPorIdOrdenPago($IdOrdenPago, $IdPuntoCarga) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarPorIdOrdenPago ?,?", [$IdOrdenPago, $IdPuntoCarga]); 
		return $data; 
	}

	public static function ProCabeceraConfigDatosSeleccionarPorIdPrograma($IdPrograma) { 
		$data = self::DB()->select("EXEC ProCabeceraConfigDatosSeleccionarPorIdPrograma ?", [$IdPrograma]); 
		return $data; 
	}

	public static function CamasSeleccionarPorIdentificador($lnIdCama) { 
		$data = self::DB()->select("EXEC CamasSeleccionarPorIdentificador ?", [$lnIdCama]); 
		return $data; 
	}

	public static function FarmComponenteSubDevuelveTodosSegunComponente($idComponente) { 
		$data = self::DB()->select("EXEC FarmComponenteSubDevuelveTodosSegunComponente ?", [$idComponente]); 
		return $data; 
	}

	public static function DiagnosticosActualizaClaseDxHis($claseDxHis, $codigoCie2004, $EsActivo) { 
		$data = self::DB()->select("EXEC DiagnosticosActualizaClaseDxHis ?,?,?", [$claseDxHis, $codigoCie2004, $EsActivo]); 
		return $data; 
	}

	public static function PerinatalAtencionSeleccionarPorIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC PerinatalAtencionSeleccionarPorIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function ListarDocumentoPreIngreso() { 
		$data = self::DB()->select("EXEC ListarDocumentoPreIngreso ", []); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaSolicitud($FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaSolicitud ?", [$FechaSolicitudDesde]); 
		return $data; 
	}

	public static function PacientesDatosAdicionalesEliminar($idPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesDatosAdicionalesEliminar ?,?", [$idPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProCabeceraDatoModificar($IdPrograma, $IdProCabecera, $IdCabDato, $CabDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProCabeceraDatoModificar ?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdCabDato, $CabDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SeleccionaInsumosPorCuentaYFecha($IdCuentaAtencion, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaInsumosPorCuentaYFecha ?,?,?", [$IdCuentaAtencion, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function EstadosCuentaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosCuentaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosActualizaExoneracion($idOrdenPago, $importeExonerado, $idUsuarioExonera) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosActualizaExoneracion ?,?,?", [$idOrdenPago, $importeExonerado, $idUsuarioExonera]); 
		return $data; 
	}

	public static function PerinatalCatalogoDiagnosticosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC PerinatalCatalogoDiagnosticosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServiciosFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC FacturacionServiciosFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FacturacionServicioPagosPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function ServiciosDevuelveIdDepartamento($IdServicio) { 
		$data = self::DB()->select("EXEC ServiciosDevuelveIdDepartamento ?", [$IdServicio]); 
		return $data; 
	}

	public static function CajaComprobantesPagoAgregar($TipoCambio, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $FechaCobranza, $IdTipoOrden, $Observaciones, $IdTipoComprobante, $IdCuentaAtencion, $IdEstadoComprobante, $IdGestionCaja, $IdTipoPago, $Total, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia, $idCaja, $idTurno, $idCajero, $Exoneraciones, $Dctos, $Adelantos, $idTipoFinanciamiento, $DNI, $TieneCredito, $fechaEmision) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$TipoCambio, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $FechaCobranza, $IdTipoOrden, $Observaciones, $IdTipoComprobante, $IdCuentaAtencion, $IdEstadoComprobante, $IdGestionCaja, $IdTipoPago, $Total, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia, $idCaja, $idTurno, $idCajero, $Exoneraciones, $Dctos, $Adelantos, $idTipoFinanciamiento, $DNI, $TieneCredito, $fechaEmision]); 
		return $data; 
	}

	public static function TiposRolesCQxSeleccionarPorId($IdRolesCQx) { 
		$data = self::DB()->select("EXEC TiposRolesCQxSeleccionarPorId ?", [$IdRolesCQx]); 
		return $data; 
	}

	public static function AtenIntePlanDesDetalleEliminar($IdItemPlanDesarrollo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesDetalleEliminar ?,?", [$IdItemPlanDesarrollo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoBoletaConCantidadCERO() { 
		$data = self::DB()->select("EXEC FarmMovimientoBoletaConCantidadCERO ", []); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarPuntoCargaPorIdOrden($idOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarPuntoCargaPorIdOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function PerinatalAtencionMedicamentoSeleccionarPorIdPerinatalAtencion($mo_idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionMedicamentoSeleccionarPorIdPerinatalAtencion ?", [$mo_idPerinatalAtencion]); 
		return $data; 
	}

	public static function FacturacionServiciosEliminar($IdFacturacionServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServiciosEliminar ?,?", [$IdFacturacionServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SPS_SIGES_Citas_Puerta($IdProg) { 
		$data = self::DB()->select("EXEC SPS_SIGES_Citas_Puerta ?", [$IdProg]); 
		return $data; 
	}

	public static function EstablecimientosPorIdUsuario($IdUsuario) { 
		$data = self::DB()->select("EXEC EstablecimientosPorIdUsuario ?", [$IdUsuario]); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarPorIdComprobantePago($idComprobantePago) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarPorIdComprobantePago ?", [$idComprobantePago]); 
		return $data; 
	}

	public static function ProCabeceraSeleccionarPorId($IdPrograma, $IdProCabecera) { 
		$data = self::DB()->select("EXEC ProCabeceraSeleccionarPorId ?,?", [$IdPrograma, $IdProCabecera]); 
		return $data; 
	}

	public static function CamasSeleccionarPorId($IdCama) { 
		$data = self::DB()->select("EXEC CamasSeleccionarPorId ?", [$IdCama]); 
		return $data; 
	}

	public static function LabConsultaIngresaResultados($IdAnalisis, $IdOrden) { 
		$data = self::DB()->select("EXEC LabConsultaIngresaResultados ?,?", [$IdAnalisis, $IdOrden]); 
		return $data; 
	}

	public static function ProCatalogoTratamientosSeleccionarPorIdPrograma($IdPrograma) { 
		$data = self::DB()->select("EXEC ProCatalogoTratamientosSeleccionarPorIdPrograma ?", [$IdPrograma]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaSeleccionarPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaSeleccionarPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function AtenInteItemPlanAgregar($ItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanAgregar ?,?", [$ItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farm_formdetAgregar($CODIGO_EJE, $CODIGO_PRE, $TIPSUM, $ANNOMES, $CODIGO_MED, $SALDO, $PRECIO, $INGRE, $REINGRE, $VENTA, $SIS, $INTERSAN, $FAC_PERD, $DEFNAC, $EXO, $SOAT, $CREDHOSP, $OTR_CONV, $DEVOL, $VENCIDO, $MERMA, $DISTRI, $TRANSF, $VENTAINST, $DEV_VEN, $DEV_MERMA, $OTRAS_SAL, $STOCK_FIN, $STOCK_FIN1, $REQ, $TOTAL, $FEC_EXP, $DO_SALDO, $DO_INGRE, $DO_CON, $DO_OTR, $DO_TOT, $DO_STK, $DO_FECEXP, $FECHA, $USUARIO, $INDIPROC, $SIT, $INDISIGA, $DSTKCERO, $MPTOREPO, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farm_formdetAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$CODIGO_EJE, $CODIGO_PRE, $TIPSUM, $ANNOMES, $CODIGO_MED, $SALDO, $PRECIO, $INGRE, $REINGRE, $VENTA, $SIS, $INTERSAN, $FAC_PERD, $DEFNAC, $EXO, $SOAT, $CREDHOSP, $OTR_CONV, $DEVOL, $VENCIDO, $MERMA, $DISTRI, $TRANSF, $VENTAINST, $DEV_VEN, $DEV_MERMA, $OTRAS_SAL, $STOCK_FIN, $STOCK_FIN1, $REQ, $TOTAL, $FEC_EXP, $DO_SALDO, $DO_INGRE, $DO_CON, $DO_OTR, $DO_TOT, $DO_STK, $DO_FECEXP, $FECHA, $USUARIO, $INDIPROC, $SIT, $INDISIGA, $DSTKCERO, $MPTOREPO, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaSolDesdeHasta($FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaSolDesdeHasta ?,?", [$FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function PacientesDatosAdicionalesAgregar($idPaciente, $antecedentes, $antecedAlergico, $antecedObstetrico, $antecedQuirurgico, $antecedFamiliar, $antecedPatologico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesDatosAdicionalesAgregar ?,?,?,?,?,?,?,?", [$idPaciente, $antecedentes, $antecedAlergico, $antecedObstetrico, $antecedQuirurgico, $antecedFamiliar, $antecedPatologico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProCabeceraDatoEliminar($IdPrograma, $IdProCabecera, $IdCabDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProCabeceraDatoEliminar ?,?,?,?", [$IdPrograma, $IdProCabecera, $IdCabDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SeleccionaInsumosPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SeleccionaInsumosPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposOcupacionSeleccionarPorId($IdTipoOcupacion) { 
		$data = self::DB()->select("EXEC TiposOcupacionSeleccionarPorId ?", [$IdTipoOcupacion]); 
		return $data; 
	}

	public static function FacturacionBienesPagosXidPreventa($idPreventa) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosXidPreventa ?", [$idPreventa]); 
		return $data; 
	}

	public static function SacarPruebasTodas() { 
		$data = self::DB()->select("EXEC SacarPruebasTodas ", []); 
		return $data; 
	}

	public static function FarmTipoProcesoDevuelveSegunFiltro($Filtro) { 
		$data = self::DB()->select("EXEC FarmTipoProcesoDevuelveSegunFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function FacturacionServicioPagosModificar($idOrdenPago, $idProducto, $Cantidad, $Precio, $Total, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosModificar ?,?,?,?,?,?", [$idOrdenPago, $idProducto, $Cantidad, $Precio, $Total, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosDevuelveEspecialidad($lnIdServicio) { 
		$data = self::DB()->select("EXEC ServiciosDevuelveEspecialidad ?", [$lnIdServicio]); 
		return $data; 
	}

	public static function hgj_consolidado_mensual_examenes_por_paciente($P_IdPaciente, $P_ApellNom, $P_IdAtencion, $PFecha) { 
		$data = self::DB()->select("EXEC hgj_consolidado_mensual_examenes_por_paciente ?,?,?,?", [$P_IdPaciente, $P_ApellNom, $P_IdAtencion, $PFecha]); 
		return $data; 
	}

	public static function CajaComprobantesPagoActualizaXpacienteYComprobante($idPaciente, $IdComprobantePago, $lbEsNull) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoActualizaXpacienteYComprobante ?,?,?", [$idPaciente, $IdComprobantePago, $lbEsNull]); 
		return $data; 
	}

	public static function TiposRolesCQxSeleccionarPorBit($p_Bit) { 
		$data = self::DB()->select("EXEC TiposRolesCQxSeleccionarPorBit ?", [$p_Bit]); 
		return $data; 
	}

	public static function AtenIntePlanDesDetalleAgregar($IdItemDesarrollo, $OrdenItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesDetalleAgregar ?,?,?", [$IdItemDesarrollo, $OrdenItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposConsumosDevuelveTodos($Filtro) { 
		$data = self::DB()->select("EXEC TiposConsumosDevuelveTodos ?", [$Filtro]); 
		return $data; 
	}

	public static function His_ConsultarDxPorAtencion($IdHisDetalle) { 
		$data = self::DB()->select("EXEC His_ConsultarDxPorAtencion ?", [$IdHisDetalle]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoSeleccionarPorIdProducto($idProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoSeleccionarPorIdProducto ?", [$idProducto]); 
		return $data; 
	}

	public static function PerinatalAtencionMedicamentosAgregar($idPerinatalAtencion, $idModulo, $idProducto, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionMedicamentosAgregar ?,?,?,?,?", [$idPerinatalAtencion, $idModulo, $idProducto, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionSegurosModificar($NroPlaca, $CodigoAutorizacion, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $IdCuentaAtencion, $IdFacturacionSeguro, $TotalAsegurado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionSegurosModificar ?,?,?,?,?,?,?,?", [$NroPlaca, $CodigoAutorizacion, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $IdCuentaAtencion, $IdFacturacionSeguro, $TotalAsegurado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SP_SIGES_ListadoPacientesDNI($dni) { 
		$data = self::DB()->select("EXEC SP_SIGES_ListadoPacientesDNI ?", [$dni]); 
		return $data; 
	}

	public static function FacConsultarFacturacionReembolsosXidFactReembolsoServicio($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacConsultarFacturacionReembolsosXidFactReembolsoServicio ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function DevuelveRedondeoEnCadaBoletaFarmacia($IdComprobantePago) { 
		$data = self::DB()->select("EXEC DevuelveRedondeoEnCadaBoletaFarmacia ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function ProCabeceraModificar($IdPrograma, $IdProcabecera, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProCabeceraModificar ?,?,?,?", [$IdPrograma, $IdProcabecera, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CamasSeleccionarDisponibilidadPorServicioUbicacionActual($IdServicio) { 
		$data = self::DB()->select("EXEC CamasSeleccionarDisponibilidadPorServicioUbicacionActual ?", [$IdServicio]); 
		return $data; 
	}

	public static function LabAveriguaCodigoPrueba($codigoCPT) { 
		$data = self::DB()->select("EXEC LabAveriguaCodigoPrueba ?", [$codigoCPT]); 
		return $data; 
	}

	public static function farmMovimientoNotaIngresoAgregar($MovNumero, $MovTipo, $DocumentoFechaRecepcion, $OrigenIdTipo, $OrigenNumero, $OrigenFecha, $idProveedor, $idTipoCompra, $idTipoProceso, $NumeroProceso, $idPaciente, $idCuentaAtencion, $idFuenteFinanciamiento, $idComprobantePago, $FechaModificacion, $idUsuarioModifica, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoNotaIngresoAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $DocumentoFechaRecepcion, $OrigenIdTipo, $OrigenNumero, $OrigenFecha, $idProveedor, $idTipoCompra, $idTipoProceso, $NumeroProceso, $idPaciente, $idCuentaAtencion, $idFuenteFinanciamiento, $idComprobantePago, $FechaModificacion, $idUsuarioModifica, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaSeleccionarPorId($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaSeleccionarPorId ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function FarmTipoConceptosDevuelveTodos() { 
		$data = self::DB()->select("EXEC FarmTipoConceptosDevuelveTodos ", []); 
		return $data; 
	}

	public static function farm_formdetEliminar($CODIGO_EJE, $CODIGO_PRE, $TIPSUM, $ANNOMES) { 
		$data = self::DB()->select("EXEC farm_formdetEliminar ?,?,?,?", [$CODIGO_EJE, $CODIGO_PRE, $TIPSUM, $ANNOMES]); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaRequeridaFechaSolicitud($FechaRequeridaDesde, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaRequeridaFechaSolicitud ?,?", [$FechaRequeridaDesde, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function CitasSeleccionarBloqueadasPorMedicoYFecha($IdMedico, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarBloqueadasPorMedicoYFecha ?,?", [$IdMedico, $Fecha]); 
		return $data; 
	}

	public static function ProCabeceraDatoAgregar($IdPrograma, $IdProCabecera, $IdCabDato, $CabDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProCabeceraDatoAgregar ?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdCabDato, $CabDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SeleccionaImagenologiaPorCuentaYServicioYFecha($IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaImagenologiaPorCuentaYServicioYFecha ?,?,?,?", [$IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function TiposOcupacionModificar($descripcion, $IdTipoOcupacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposOcupacionModificar ?,?,?", [$descripcion, $IdTipoOcupacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ActualizaRecetaCabeceraYDetalleItem($IdComprobantePago) { 
		$data = self::DB()->select("EXEC ActualizaRecetaCabeceraYDetalleItem ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function SacarPruebasPorGrupo($Grupo) { 
		$data = self::DB()->select("EXEC SacarPruebasPorGrupo ?", [$Grupo]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FacturacionServicioPagosFiltraPorIdOrdenPago($idOrdenPago) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosFiltraPorIdOrdenPago ?", [$idOrdenPago]); 
		return $data; 
	}

	public static function FarmDevuelveMovimientos($MovTipo, $IdAlmacen, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FarmDevuelveMovimientos ?,?,?,?", [$MovTipo, $IdAlmacen, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovCpt($Correlativo) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovCpt ?", [$Correlativo]); 
		return $data; 
	}

	public static function TiposRolesCQxModificar($IdRolesCQx, $Descripcion, $Bit, $Orden, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposRolesCQxModificar ?,?,?,?,?,?,?,?,?", [$IdRolesCQx, $Descripcion, $Bit, $Orden, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagSalaPuntoCargaAgregar($IdSala, $IdPuntoCarga, $EsActivo, $FechsCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagSalaPuntoCargaAgregar ?,?,?,?,?,?", [$IdSala, $IdPuntoCarga, $EsActivo, $FechsCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposConsultaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposConsultaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServicioDespachoSeleccionarPorId($idOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoSeleccionarPorId ?", [$idOrden]); 
		return $data; 
	}

	public static function PerinatalAtencionDxSeleccionarPorIdPerinatalAtencion($mo_idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDxSeleccionarPorIdPerinatalAtencion ?", [$mo_idPerinatalAtencion]); 
		return $data; 
	}

	public static function FacturacionSegurosEliminar($IdFacturacionSeguro, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionSegurosEliminar ?,?", [$IdFacturacionSeguro, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SPS_SIGES_ProSalud() { 
		$data = self::DB()->select("EXEC SPS_SIGES_ProSalud ", []); 
		return $data; 
	}

	public static function FacConsultarFacturacionReembolsosXidFactReembolsoFarmacia($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacConsultarFacturacionReembolsosXidFactReembolsoFarmacia ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function SP_CQx_FiltrarPacienteXIdOrdenOperatoriaMQCPT($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC SP_CQx_FiltrarPacienteXIdOrdenOperatoriaMQCPT ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function ProCabeceraEliminar($IdPrograma, $IdProCabecera, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProCabeceraEliminar ?,?,?", [$IdPrograma, $IdProCabecera, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriasClinicasPorIdGrupo($IdGrupo) { 
		$data = self::DB()->select("EXEC MovimientosHistoriasClinicasPorIdGrupo ?", [$IdGrupo]); 
		return $data; 
	}

	public static function LabActualizaResultados($FechaResultado, $IdOrden, $ResultadoAnalisis, $ObservacionResultado, $IdUsuario, $RealizaAnalisis, $IdAnalisis) { 
		$data = self::DB()->select("EXEC LabActualizaResultados ?,?,?,?,?,?,?", [$FechaResultado, $IdOrden, $ResultadoAnalisis, $ObservacionResultado, $IdUsuario, $RealizaAnalisis, $IdAnalisis]); 
		return $data; 
	}

	public static function farmInventarioCabeceraSeleccionarPorId($idInventario) { 
		$data = self::DB()->select("EXEC farmInventarioCabeceraSeleccionarPorId ?", [$idInventario]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaModificar($idPerinatalAtencion, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaModificar ?,?,?", [$idPerinatalAtencion, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmTipoConceptosDevuelveParaRegistroDeNiNs($TipoAlmacen, $TipoMov, $TipoSuministro) { 
		$data = self::DB()->select("EXEC FarmTipoConceptosDevuelveParaRegistroDeNiNs ?,?,?", [$TipoAlmacen, $TipoMov, $TipoSuministro]); 
		return $data; 
	}

	public static function Farm_formDetSeleccionarUltimoSaldoPorIdproductoXmes($Producto, $Almacen, $FechaMov) { 
		$data = self::DB()->select("EXEC Farm_formDetSeleccionarUltimoSaldoPorIdproductoXmes ?,?,?", [$Producto, $Almacen, $FechaMov]); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaRequeridaFechaSolDesdeHasta($FechaRequeridaDesde, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaRequeridaFechaSolDesdeHasta ?,?,?", [$FechaRequeridaDesde, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function labPruebasSeleccionarPorId($idPrueba) { 
		$data = self::DB()->select("EXEC labPruebasSeleccionarPorId ?", [$idPrueba]); 
		return $data; 
	}

	public static function RefConServicioPorCodigoRenaes($codigoServicioRenaes) { 
		$data = self::DB()->select("EXEC RefConServicioPorCodigoRenaes ?", [$codigoServicioRenaes]); 
		return $data; 
	}

	public static function SeleccionaImagenologiaPorCuentaYServicio($IdCuentaAtencion, $ServicioPaciente) { 
		$data = self::DB()->select("EXEC SeleccionaImagenologiaPorCuentaYServicio ?,?", [$IdCuentaAtencion, $ServicioPaciente]); 
		return $data; 
	}

	public static function TiposOcupacionEliminar($IdTipoOcupacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposOcupacionEliminar ?,?", [$IdTipoOcupacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function novafis_edadesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC novafis_edadesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ServicioConsumoConveniosPorFechas($FechaInicio, $FechaFin, $Orden) { 
		$data = self::DB()->select("EXEC ServicioConsumoConveniosPorFechas ?,?,?", [$FechaInicio, $FechaFin, $Orden]); 
		return $data; 
	}

	public static function AtencionesEmergenciaSegunFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesEmergenciaSegunFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FacturacionServicioPagosFiltraPorIdOrdenConexion($IdOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosFiltraPorIdOrdenConexion ?", [$IdOrden]); 
		return $data; 
	}

	public static function LabActualizaEstadoLaboratorio($IdOrden) { 
		$data = self::DB()->select("EXEC LabActualizaEstadoLaboratorio ?", [$IdOrden]); 
		return $data; 
	}

	public static function ReporteConsolidadodeServiciosExoneraciones() { 
		$data = self::DB()->select("EXEC ReporteConsolidadodeServiciosExoneraciones ", []); 
		return $data; 
	}

	public static function TiposRolesCQxEliminar($IdRolesCQx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposRolesCQxEliminar ?,?", [$IdRolesCQx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagenesXidOrden($IdOrden) { 
		$data = self::DB()->select("EXEC ImagenesXidOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function TiposConsultaSeleccionarPorId($IdTipoConsulta) { 
		$data = self::DB()->select("EXEC TiposConsultaSeleccionarPorId ?", [$IdTipoConsulta]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoModificar($idOrden, $IdProducto, $Cantidad, $Precio, $Total, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoModificar ?,?,?,?,?,?,?,?", [$idOrden, $IdProducto, $Cantidad, $Precio, $Total, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionIndicadoresSuplementoHierro($FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses) { 
		$data = self::DB()->select("EXEC PerinatalAtencionIndicadoresSuplementoHierro ?,?,?,?,?,?", [$FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses]); 
		return $data; 
	}

	public static function FacturacionSegurosAgregar($NroPlaca, $CodigoAutorizacion, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $IdCuentaAtencion, $TotalAsegurado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionSegurosAgregar ?,?,?,?,?,?,?", [$NroPlaca, $CodigoAutorizacion, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $IdCuentaAtencion, $TotalAsegurado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacConsultaReembolsosxIdCuentaAtencionServicio($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacConsultaReembolsosxIdCuentaAtencionServicio ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosSeleccionarPorId($idOrdenPago) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosSeleccionarPorId ?", [$idOrdenPago]); 
		return $data; 
	}

	public static function ProConsultarActualProgramaPaciente($IdPrograma, $IdPaciente) { 
		$data = self::DB()->select("EXEC ProConsultarActualProgramaPaciente ?,?", [$IdPrograma, $IdPaciente]); 
		return $data; 
	}

	public static function AtenInteGrupoHCPacienteSeleccionarPorId($IdPaciente) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCPacienteSeleccionarPorId ?", [$IdPaciente]); 
		return $data; 
	}

	public static function LabActualizaEstadoFacturacion($IdOrden) { 
		$data = self::DB()->select("EXEC LabActualizaEstadoFacturacion ?", [$IdOrden]); 
		return $data; 
	}

	public static function farmInventarioCabeceraModificar($idInventario, $idProducto, $Cantidad, $Precio, $Total, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioCabeceraModificar ?,?,?,?,?,?,?,?,?", [$idInventario, $idProducto, $Cantidad, $Precio, $Total, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaEliminarXidAtencion($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaEliminarXidAtencion ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabResultadoSeleccionarPorId($idAnalisis) { 
		$data = self::DB()->select("EXEC LabResultadoSeleccionarPorId ?", [$idAnalisis]); 
		return $data; 
	}

	public static function farm_formDetSeleccionaSoloGrabados($aniomes1, $aniomes2, $almacen) { 
		$data = self::DB()->select("EXEC farm_formDetSeleccionaSoloGrabados ?,?,?", [$aniomes1, $aniomes2, $almacen]); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaRequerida($FechaRequeridaDesde) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaRequerida ?", [$FechaRequeridaDesde]); 
		return $data; 
	}

	public static function labPruebasModificar($idPrueba, $CodigoPrueba, $CodigoCPT, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC labPruebasModificar ?,?,?,?", [$idPrueba, $CodigoPrueba, $CodigoCPT, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesItemsSeleccionarPorRol($IdRol) { 
		$data = self::DB()->select("EXEC RolesItemsSeleccionarPorRol ?", [$IdRol]); 
		return $data; 
	}

	public static function SeleccionaImagenologiaPorCuentaYFecha($IdCuentaAtencion, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaImagenologiaPorCuentaYFecha ?,?,?", [$IdCuentaAtencion, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function TiposSexoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposSexoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosDespachos($FechaIni, $FechaFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosDespachos ?,?,?", [$FechaIni, $FechaFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function ServicioConsumoConvenioConsultaExternaPorFechas($FechaInicio, $FechaFin, $idPaciente) { 
		$data = self::DB()->select("EXEC ServicioConsumoConvenioConsultaExternaPorFechas ?,?,?", [$FechaInicio, $FechaFin, $idPaciente]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function FacturacionServicioPagosFiltraPorIdOrden($idOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosFiltraPorIdOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function ActualizaCorrelativosPorAnio($Anio) { 
		$data = self::DB()->select("EXEC ActualizaCorrelativosPorAnio ?", [$Anio]); 
		return $data; 
	}

	public static function corregircomprobante($serie, $correlativo) { 
		$data = self::DB()->select("EXEC corregircomprobante ?,?", [$serie, $correlativo]); 
		return $data; 
	}

	public static function CajaComprobantesPagoModificar($TipoCambio, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $IdComprobantePago, $FechaCobranza, $IdTipoOrden, $Observaciones, $IdTipoComprobante, $IdCuentaAtencion, $IdEstadoComprobante, $IdGestionCaja, $IdTipoPago, $Total, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia, $idCaja, $idTurno, $idCajero, $DNI, $TieneCredito, $fechaEmision) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$TipoCambio, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $IdComprobantePago, $FechaCobranza, $IdTipoOrden, $Observaciones, $IdTipoComprobante, $IdCuentaAtencion, $IdEstadoComprobante, $IdGestionCaja, $IdTipoPago, $Total, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia, $idCaja, $idTurno, $idCajero, $DNI, $TieneCredito, $fechaEmision]); 
		return $data; 
	}

	public static function TiposRolesCQxAgregar($Descripcion, $Bit, $Orden, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposRolesCQxAgregar ?,?,?,?,?,?,?,?", [$Descripcion, $Bit, $Orden, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SaldoDetalladoPorItemSeleccionarPorCodigo($lcCodigoItem) { 
		$data = self::DB()->select("EXEC SaldoDetalladoPorItemSeleccionarPorCodigo ?", [$lcCodigoItem]); 
		return $data; 
	}

	public static function TiposConsultaModificar($Descripcion, $IdTipoConsulta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposConsultaModificar ?,?,?", [$Descripcion, $IdTipoConsulta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_DetalleDiagnosticoSeleccionarPorId($IdHisDetalleDiagnostico) { 
		$data = self::DB()->select("EXEC HIS_DetalleDiagnosticoSeleccionarPorId ?", [$IdHisDetalleDiagnostico]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoEliminar($idOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoEliminar ?,?", [$idOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function UspGeneraTramacenares() { 
		$data = self::DB()->select("EXEC UspGeneraTramacenares ", []); 
		return $data; 
	}

	public static function PerinatalAtencionIndicadoresSesionesDemostrativas($FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses) { 
		$data = self::DB()->select("EXEC PerinatalAtencionIndicadoresSesionesDemostrativas ?,?,?,?,?,?", [$FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses]); 
		return $data; 
	}

	public static function FacturacionServiciosAgregar($FechaCreacion, $IdProducto, $PrecioUnitario, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdPartidaPresupuestal, $IdCentroCosto, $IdServicioInternamiento, $IdComprobantePago, $TotalPorPagar, $IdAtencion, $IdUsuarioModifica, $IdPuntoCarga, $FechaModificacion, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $Cantidad, $IdUsuarioCrea, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionServiciosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$FechaCreacion, $IdProducto, $PrecioUnitario, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdPartidaPresupuestal, $IdCentroCosto, $IdServicioInternamiento, $IdComprobantePago, $TotalPorPagar, $IdAtencion, $IdUsuarioModifica, $IdPuntoCarga, $FechaModificacion, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $Cantidad, $IdUsuarioCrea, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function SPS_SIGES_Citas_HIS2($IdProg) { 
		$data = self::DB()->select("EXEC SPS_SIGES_Citas_HIS2 ?", [$IdProg]); 
		return $data; 
	}

	public static function FacConsultaReembolsosxIdCuentaAtencionFarmacia($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacConsultaReembolsosxIdCuentaAtencionFarmacia ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FactOrdenServicioPreventasServicio($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPreventasServicio ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function ProvinciasSeleccionarTodo() { 
		$data = self::DB()->select("EXEC ProvinciasSeleccionarTodo ", []); 
		return $data; 
	}

	public static function AtenInteGrupoHCPacienteModificar($IdPaciente, $IdGrupoHCPaciente, $IdAtenInteGrupo, $IdPregunta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCPacienteModificar ?,?,?,?,?", [$IdPaciente, $IdGrupoHCPaciente, $IdAtenInteGrupo, $IdPregunta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InteoTipoSistemaVerificaNombre($IdTipoSistema, $TipoSistema) { 
		$data = self::DB()->select("EXEC InteoTipoSistemaVerificaNombre ?,?", [$IdTipoSistema, $TipoSistema]); 
		return $data; 
	}

	public static function farmInventarioCabeceraEliminar($idInventario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioCabeceraEliminar ?,?", [$idInventario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaEliminar($idPerinatalAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaEliminar ?,?", [$idPerinatalAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmAlmacenesTipoSuministroSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FarmAlmacenesTipoSuministroSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farm_formDetXrangoMeses($aniomes1, $aniomes2, $almacen) { 
		$data = self::DB()->select("EXEC farm_formDetXrangoMeses ?,?,?", [$aniomes1, $aniomes2, $almacen]); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaReqDesdeHastaFechaSolicitud($FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaReqDesdeHastaFechaSolicitud ?,?,?", [$FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function labPruebasEliminar($idPrueba, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC labPruebasEliminar ?,?", [$idPrueba, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesItemsSeleccionarPorId($IdRolItem) { 
		$data = self::DB()->select("EXEC RolesItemsSeleccionarPorId ?", [$IdRolItem]); 
		return $data; 
	}

	public static function SeleccionaImagenologiaPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SeleccionaImagenologiaPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposSexoSeleccionarPorId($IdTipoSexo) { 
		$data = self::DB()->select("EXEC TiposSexoSeleccionarPorId ?", [$IdTipoSexo]); 
		return $data; 
	}

	public static function EspecialidadCESeleccionarTodos() { 
		$data = self::DB()->select("EXEC EspecialidadCESeleccionarTodos ", []); 
		return $data; 
	}

	public static function PerinatalCatalogoCie10xidModulo($idModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCie10xidModulo ?", [$idModulo]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospSeleccionarPorTipoCatalogo($lcFiltro, $lTipoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospSeleccionarPorTipoCatalogo ?,?", [$lcFiltro, $lTipoCatalogo]); 
		return $data; 
	}

	public static function FacturacionServicioPagosEliminar($idOrdenPago, $idProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosEliminar ?,?,?", [$idOrdenPago, $idProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosEliminar($IdEmpleado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EmpleadosEliminar ?,?", [$IdEmpleado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantesPagoModificaIdPacienteYRazonSocial($IdPaciente, $RazonSocial, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoModificaIdPacienteYRazonSocial ?,?,?", [$IdPaciente, $RazonSocial, $IdComprobantePago]); 
		return $data; 
	}

	public static function TiposTarifaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposTarifaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesSeleccionarXidAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesSeleccionarXidAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function TiposConsultaEliminar($IdTipoConsulta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposConsultaEliminar ?,?", [$IdTipoConsulta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_DetalleDiagnosticoObtenerDatosDetalleDiagnosticoPorIdDetalle($ml_IdDetalleHIS) { 
		$data = self::DB()->select("EXEC HIS_DetalleDiagnosticoObtenerDatosDetalleDiagnosticoPorIdDetalle ?", [$ml_IdDetalleHIS]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoAgregar($idOrden, $IdProducto, $Cantidad, $Precio, $Total, $labConfHIS, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoAgregar ?,?,?,?,?,?,?,?,?", [$idOrden, $IdProducto, $Cantidad, $Precio, $Total, $labConfHIS, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionIndicadoresLactanciaMaternaExclusiva($FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses) { 
		$data = self::DB()->select("EXEC PerinatalAtencionIndicadoresLactanciaMaternaExclusiva ?,?,?,?,?,?", [$FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses]); 
		return $data; 
	}

	public static function FarmaciaRecetasDetalleModificar($Cantidad, $IdFacturacionBienes, $IdRecetaDetalle, $IdProducto, $IdReceta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasDetalleModificar ?,?,?,?,?,?", [$Cantidad, $IdFacturacionBienes, $IdRecetaDetalle, $IdProducto, $IdReceta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ExportaPreciosSismedRegSant($idProducto) { 
		$data = self::DB()->select("EXEC ExportaPreciosSismedRegSant ?", [$idProducto]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosXImporteExoneradoMayorAcero($IdEmpleado, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosXImporteExoneradoMayorAcero ?,?,?", [$IdEmpleado, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function ProvinciasSeleccionarPorId($IdProvincia) { 
		$data = self::DB()->select("EXEC ProvinciasSeleccionarPorId ?", [$IdProvincia]); 
		return $data; 
	}

	public static function HGJ_SP_CAJA_DIARIO($PIDGESTIONCAJA) { 
		$data = self::DB()->select("EXEC HGJ_SP_CAJA_DIARIO ?", [$PIDGESTIONCAJA]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarXFechaMedico($IdMedico, $FechaProgramada) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarXFechaMedico ?,?", [$IdMedico, $FechaProgramada]); 
		return $data; 
	}

	public static function InteoTipoSistemaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC InteoTipoSistemaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmInventarioCabeceraDevuelveProductosPorId($lnIdInventario) { 
		$data = self::DB()->select("EXEC farmInventarioCabeceraDevuelveProductosPorId ?", [$lnIdInventario]); 
		return $data; 
	}

	public static function PerinatalAtencionDiariaAgregar($idPerinatalAtencion, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionDiariaAgregar ?,?,?", [$idPerinatalAtencion, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosCapitulosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC DiagnosticosCapitulosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagMovimientoImagenesActualizaHcRX($paciente, $hcRx) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesActualizaHcRX ?,?", [$paciente, $hcRx]); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaReqDesdeHastaFechaSolDesdeHasta($FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaReqDesdeHastaFechaSolDesdeHasta ?,?,?,?", [$FechaRequeridaDesde, $FechaRequeridaHasta, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function labPruebasAgregar($CodigoPrueba, $CodigoCPT, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC labPruebasAgregar ?,?,?", [$CodigoPrueba, $CodigoCPT, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesItemsSeleccionarItemsPorUsuarioYGrupo($lIdGrupo, $lIdUsuario) { 
		$data = self::DB()->select("EXEC RolesItemsSeleccionarItemsPorUsuarioYGrupo ?,?", [$lIdGrupo, $lIdUsuario]); 
		return $data; 
	}

	public static function SeleccionaFarmaciaPorCuentaYServicioYFecha($IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaFarmaciaPorCuentaYServicioYFecha ?,?,?,?", [$IdCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function TiposSexoModificar($Descripcion, $IdTipoSexo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSexoModificar ?,?,?", [$Descripcion, $IdTipoSexo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSoloCEconFuenteFinanciamiento($FechaIni, $FechaFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSoloCEconFuenteFinanciamiento ?,?,?", [$FechaIni, $FechaFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function PacientesDatosParaImpresionFiliacion($lnIdPaciente) { 
		$data = self::DB()->select("EXEC PacientesDatosParaImpresionFiliacion ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosFiltrarCatalogoFiltrarCatalogo($lcFiltro) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosFiltrarCatalogoFiltrarCatalogo ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FacturacionServicioPagosAgregar($idOrdenPago, $idProducto, $Cantidad, $Precio, $Total, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosAgregar ?,?,?,?,?,?", [$idOrdenPago, $idProducto, $Cantidad, $Precio, $Total, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosMedicosConsultar($idEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosMedicosConsultar ?", [$idEmpleado]); 
		return $data; 
	}

	public static function CajaComprobantesPagoEliminar($IdComprobantePago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoEliminar ?,?", [$IdComprobantePago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposTarifaSeleccionarPorId($idTipoTarifa) { 
		$data = self::DB()->select("EXEC TiposTarifaSeleccionarPorId ?", [$idTipoTarifa]); 
		return $data; 
	}

	public static function DiagnosticosSoloPartosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC DiagnosticosSoloPartosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function EstablecimientosFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC EstablecimientosFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function HIS_DetalleDiagnosticoObtenerDatosDetalleDiagnostico($ml_IdCabeceraHIS) { 
		$data = self::DB()->select("EXEC HIS_DetalleDiagnosticoObtenerDatosDetalleDiagnostico ?", [$ml_IdCabeceraHIS]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubGrupoXidGrupo($lIdGrupo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubGrupoXidGrupo ?", [$lIdGrupo]); 
		return $data; 
	}

	public static function PacientesMovimientosFiltro($fechaInicio, $fechaFin, $edadAnios, $idPaciente) { 
		$data = self::DB()->select("EXEC PacientesMovimientosFiltro ?,?,?,?", [$fechaInicio, $fechaFin, $edadAnios, $idPaciente]); 
		return $data; 
	}

	public static function FarmaciaRecetasDetalleEliminar($IdRecetaDetalle, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasDetalleEliminar ?,?", [$IdRecetaDetalle, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionReembolsosXboletaConexion($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosXboletaConexion ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosSeleccionarXidComprobantePago($IdComprobantePagoActual) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosSeleccionarXidComprobantePago ?", [$IdComprobantePagoActual]); 
		return $data; 
	}

	public static function ProvinciasSeleccionarPorDepartamento($IdDepartamento) { 
		$data = self::DB()->select("EXEC ProvinciasSeleccionarPorDepartamento ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function HGJ_SP_CAJA_GESTION_LISTA_PORFECHA_USUARIO($PID_CAJERO, $PFECHA) { 
		$data = self::DB()->select("EXEC HGJ_SP_CAJA_GESTION_LISTA_PORFECHA_USUARIO ?,?", [$PID_CAJERO, $PFECHA]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarXfechaConsultorio($idServicio, $fecha) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarXfechaConsultorio ?,?", [$idServicio, $fecha]); 
		return $data; 
	}

	public static function InteoTipoSistemASeleccionarPorId($IdTipoSistema) { 
		$data = self::DB()->select("EXEC InteoTipoSistemASeleccionarPorId ?", [$IdTipoSistema]); 
		return $data; 
	}

	public static function farmInventarioCabeceraAgregar($idInventario, $idProducto, $Cantidad, $Precio, $Total, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmInventarioCabeceraAgregar ?,?,?,?,?,?,?,?,?", [$idInventario, $idProducto, $Cantidad, $Precio, $Total, $CantidadSaldo, $CantidadFaltante, $CantidadSobrante, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionCredSeleccionarPorIdPaciente($ml_idPaciente) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCredSeleccionarPorIdPaciente ?", [$ml_idPaciente]); 
		return $data; 
	}

	public static function DiagnosticosCapitulosSeleccionarPorId($IdCapitulo) { 
		$data = self::DB()->select("EXEC DiagnosticosCapitulosSeleccionarPorId ?", [$IdCapitulo]); 
		return $data; 
	}

	public static function FarmaciaUltimoTicket() { 
		$data = self::DB()->select("EXEC FarmaciaUltimoTicket ", []); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicioFechaReqDesdeHasta($FechaRequeridaDesde, $FechaRequeridaHasta) { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicioFechaReqDesdeHasta ?,?", [$FechaRequeridaDesde, $FechaRequeridaHasta]); 
		return $data; 
	}

	public static function FactOrdenServicioEliminar($IdOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioEliminar ?,?", [$IdOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesPermisosXidEmpleado($lIdEmpleado) { 
		$data = self::DB()->select("EXEC RolesPermisosXidEmpleado ?", [$lIdEmpleado]); 
		return $data; 
	}

	public static function SeleccionaFarmaciaPorCuentaYServicio($IdCuentaAtencion, $ServicioPaciente) { 
		$data = self::DB()->select("EXEC SeleccionaFarmaciaPorCuentaYServicio ?,?", [$IdCuentaAtencion, $ServicioPaciente]); 
		return $data; 
	}

	public static function TiposSexoFiltrarTodos() { 
		$data = self::DB()->select("EXEC TiposSexoFiltrarTodos ", []); 
		return $data; 
	}

	public static function farmMovimientoVentasPacientesSegurosConCredito($FechaMovInicio, $FechaMovFin) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasPacientesSegurosConCredito ?,?", [$FechaMovInicio, $FechaMovFin]); 
		return $data; 
	}

	public static function PacientesDatosAdicionalesSeleccionarPorIdPaciente($lnIdPaciente) { 
		$data = self::DB()->select("EXEC PacientesDatosAdicionalesSeleccionarPorIdPaciente ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosFiltrarCatalogoDEBB($lcFiltro, $lTipoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosFiltrarCatalogoDEBB ?,?", [$lcFiltro, $lTipoCatalogo]); 
		return $data; 
	}

	public static function usp_listar_cita_agendada($sUps, $sCodMed, $sFecha, $sPachis) { 
		$data = self::DB()->select("EXEC usp_listar_cita_agendada ?,?,?,?", [$sUps, $sCodMed, $sFecha, $sPachis]); 
		return $data; 
	}

	public static function EMPLEADOSporIdMedicoIdEstablecimiento($ml_IdMedico, $IdEstabelecimiento) { 
		$data = self::DB()->select("EXEC EMPLEADOSporIdMedicoIdEstablecimiento ?,?", [$ml_IdMedico, $IdEstabelecimiento]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionAltaConDeudaYGarante($IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionAltaConDeudaYGarante ?,?,?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente]); 
		return $data; 
	}

	public static function TiposTarifaModificar($idTipoTarifa, $codigo, $TipoTarifa, $esFarmacia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposTarifaModificar ?,?,?,?,?", [$idTipoTarifa, $codigo, $TipoTarifa, $esFarmacia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarXcodigoCIEsinPtoDevuelveDescripcion($CodigoCIEsinPto) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarXcodigoCIEsinPtoDevuelveDescripcion ?", [$CodigoCIEsinPto]); 
		return $data; 
	}

	public static function PadronNominal_CabeceraSeleccionarPorId($IdPaNomCabecera) { 
		$data = self::DB()->select("EXEC PadronNominal_CabeceraSeleccionarPorId ?", [$IdPaNomCabecera]); 
		return $data; 
	}

	public static function RetornaTotalConsumoServiciosParaPagantePorNroCuenta($NroCuenta) { 
		$data = self::DB()->select("EXEC RetornaTotalConsumoServiciosParaPagantePorNroCuenta ?", [$NroCuenta]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubGrupoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubGrupoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesSItieneCodigoPrestacionSIS ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function FarmaciaRecetasDetalleAgregar($Cantidad, $IdFacturacionBienes, $IdProducto, $IdReceta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasDetalleAgregar ?,?,?,?,?", [$Cantidad, $IdFacturacionBienes, $IdProducto, $IdReceta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionReembolsosSeleccionarPorId($idFactReembolso) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosSeleccionarPorId ?", [$idFactReembolso]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosSeleccionarPorIdOrden($idOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosSeleccionarPorIdOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function ProvinciasModificar($IdDepartamento, $Nombre, $IdProvincia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProvinciasModificar ?,?,?,?", [$IdDepartamento, $Nombre, $IdProvincia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConObtenerIdProductoConsulta($IdEspecialidad) { 
		$data = self::DB()->select("EXEC RefConObtenerIdProductoConsulta ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function InteoTipoSistemaModificar($IdTipoSistema, $TipoSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoTipoSistemaModificar ?,?,?,?,?,?", [$IdTipoSistema, $TipoSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenBienInsumoConsultar($idTipoFinanciamiento, $idProducto) { 
		$data = self::DB()->select("EXEC FactOrdenBienInsumoConsultar ?,?", [$idTipoFinanciamiento, $idProducto]); 
		return $data; 
	}

	public static function PerinatalAtencionCredSeleccionarPorId($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCredSeleccionarPorId ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function DiagnosticosCapitulosModificar($Descripcion, $Codigo, $IdCapitulo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosCapitulosModificar ?,?,?,?", [$Descripcion, $Codigo, $IdCapitulo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantePagoAnuladosSunat() { 
		$data = self::DB()->select("EXEC CajaComprobantePagoAnuladosSunat ", []); 
		return $data; 
	}

	public static function RepCantidadHistoriaSolicitadasPorServicio() { 
		$data = self::DB()->select("EXEC RepCantidadHistoriaSolicitadasPorServicio ", []); 
		return $data; 
	}

	public static function FactOrdenServicioAgregar_x($IdPuntoCarga, $IdPaciente, $IdCuentaAtencion, $IdServicioPaciente, $idTipoFinanciamiento, $idFuenteFinanciamiento, $FechaCreacion, $IdUsuario, $FechaDespacho, $IdUsuarioDespacho, $IdEstadoFacturacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioAgregar_x ?,?,?,?,?,?,?,?,?,?,?,?", [$IdPuntoCarga, $IdPaciente, $IdCuentaAtencion, $IdServicioPaciente, $idTipoFinanciamiento, $idFuenteFinanciamiento, $FechaCreacion, $IdUsuario, $FechaDespacho, $IdUsuarioDespacho, $IdEstadoFacturacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProControlesAgregar($IdPrograma, $IdProCabecera, $IdControl, $IdAtencion, $FechaControl, $ControlOtroEESS, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProControlesAgregar ?,?,?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdAtencion, $FechaControl, $ControlOtroEESS, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SeleccionaFarmaciaPorCuentaYFecha($IdCuentaAtencion, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaFarmaciaPorCuentaYFecha ?,?,?", [$IdCuentaAtencion, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function TiposSexoEliminar($IdTipoSexo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSexoEliminar ?,?", [$IdTipoSexo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoVentasPacientesPagantesConCredito($FechaMovInicio, $FechaMovFin, $FechaCancInicio, $FechaCancFin) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasPacientesPagantesConCredito ?,?,?,?", [$FechaMovInicio, $FechaMovFin, $FechaCancInicio, $FechaCancFin]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorIdentificador($lnIdPaciente) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorIdentificador ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosFiltrarCatalogoBase($lcFiltro, $lTipoCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosFiltrarCatalogoBase ?,?", [$lcFiltro, $lTipoCatalogo]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasCabSeleccionarPorId($IdSuspensionOperacionCab) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasCabSeleccionarPorId ?", [$IdSuspensionOperacionCab]); 
		return $data; 
	}

	public static function farmInventarioSeleccionarPorIdAlmacen($idAlmacen) { 
		$data = self::DB()->select("EXEC farmInventarioSeleccionarPorIdAlmacen ?", [$idAlmacen]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionAbrir($IdCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionAbrir ?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposTarifaEliminar($idTipoTarifa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposTarifaEliminar ?,?", [$idTipoTarifa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarXcodigoCIEsinPto($CodigoCIEsinPto) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarXcodigoCIEsinPto ?", [$CodigoCIEsinPto]); 
		return $data; 
	}

	public static function PadronNominal_CabeceraModificar($IdPaNomCabecera, $IdResponsableAtencion, $IdCodigoRenaes, $Mes, $Año, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PadronNominal_CabeceraModificar ?,?,?,?,?,?", [$IdPaNomCabecera, $IdResponsableAtencion, $IdCodigoRenaes, $Mes, $Año, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RetornaTotalConsumoFarmaciaParaPagantePorNroCuenta($NroCuenta) { 
		$data = self::DB()->select("EXEC RetornaTotalConsumoFarmaciaParaPagantePorNroCuenta ?", [$NroCuenta]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubGrupoSeleccionarPorId($IdServicioSubGrupo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubGrupoSeleccionarPorId ?", [$IdServicioSubGrupo]); 
		return $data; 
	}

	public static function sp_ici_mensual_farm($idAlmacen, $pFechaInicio, $pFechaFin, $regenerar) { 
		$data = self::DB()->select("EXEC sp_ici_mensual_farm ?,?,?,?", [$idAlmacen, $pFechaInicio, $pFechaFin, $regenerar]); 
		return $data; 
	}

	public static function TarifasNULLplanesNULLlesAsignaValor($IdFormaPago, $IdFuenteFinanciamiento, $IdEstado, $IdEstadoAtencion, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC TarifasNULLplanesNULLlesAsignaValor ?,?,?,?,?", [$IdFormaPago, $IdFuenteFinanciamiento, $IdEstado, $IdEstadoAtencion, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function FarmaciaRecetasAgregar($IdMedicoOrdena, $IdServicioOrdena, $FechaReceta, $NroReceta, $IdCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasAgregar ?,?,?,?,?,?", [$IdMedicoOrdena, $IdServicioOrdena, $FechaReceta, $NroReceta, $IdCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionReembolsosSeleccionarPorCuentaPlanAreats($idCuentaAtencion, $idFuenteFinanciamiento, $idAreaTramitaSeguro, $idTipoConsumo) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosSeleccionarPorCuentaPlanAreats ?,?,?,?", [$idCuentaAtencion, $idFuenteFinanciamiento, $idAreaTramitaSeguro, $idTipoConsumo]); 
		return $data; 
	}

	public static function AtenInteListarPlanCrecimientoPaciente($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanCrecimientoPaciente ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function ProvinciasEliminar($IdProvincia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProvinciasEliminar ?,?", [$IdProvincia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaSeleccionarPorFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaSeleccionarPorFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function InteoTipoSistemaEliminar($IdTipoSistema, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoTipoSistemaEliminar ?,?", [$IdTipoSistema, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MARJustificacionAgregar($IdCita, $IdMedico, $Fecha, $Hora, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MARJustificacionAgregar ?,?,?,?,?,?,?,?,?,?", [$IdCita, $IdMedico, $Fecha, $Hora, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionCredModificar($idPerinatalAtencion, $EdadEnAnios, $CredNumero, $CredCheck, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCredModificar ?,?,?,?,?,?", [$idPerinatalAtencion, $EdadEnAnios, $CredNumero, $CredCheck, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosCapitulosEliminar($IdCapitulo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosCapitulosEliminar ?,?", [$IdCapitulo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoDebitoSeleccionarNumeroNota($IdTipoNota) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoSeleccionarNumeroNota ?", [$IdTipoNota]); 
		return $data; 
	}

	public static function PerinatalAtencionSeleccionarPorId($idPerinatalAtencion) { 
		$data = self::DB()->select("EXEC PerinatalAtencionSeleccionarPorId ?", [$idPerinatalAtencion]); 
		return $data; 
	}

	public static function FactOrdenServicioAgregar($IdPuntoCarga, $IdPaciente, $IdCuentaAtencion, $IdServicioPaciente, $idTipoFinanciamiento, $idFuenteFinanciamiento, $FechaCreacion, $IdUsuario, $FechaDespacho, $IdUsuarioDespacho, $IdEstadoFacturacion, $FechaHoraRealizaCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdPuntoCarga, $IdPaciente, $IdCuentaAtencion, $IdServicioPaciente, $idTipoFinanciamiento, $idFuenteFinanciamiento, $FechaCreacion, $IdUsuario, $FechaDespacho, $IdUsuarioDespacho, $IdEstadoFacturacion, $FechaHoraRealizaCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleSeleccionarXidCuentaIdItemDocumento($idCuentaAtencion, $IdProducto, $DocumentoNumero) { 
		$data = self::DB()->select("EXEC RecetaDetalleSeleccionarXidCuentaIdItemDocumento ?,?,?", [$idCuentaAtencion, $IdProducto, $DocumentoNumero]); 
		return $data; 
	}

	public static function SeleccionaFarmaciaPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SeleccionaFarmaciaPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposServicioModificar($Descripcion, $IdTipoServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposServicioModificar ?,?,?", [$Descripcion, $IdTipoServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosXfechasExoneracion($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosXfechasExoneracion ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorId($IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorId ?", [$IdPaciente]); 
		return $data; 
	}

	public static function MedicosFiltrarPorProgramacion($lcFiltro) { 
		$data = self::DB()->select("EXEC MedicosFiltrarPorProgramacion ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxEpicrisisSeleccionarPorProgramacion($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC CQxEpicrisisSeleccionarPorProgramacion ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function farmInventarioSeleccionarPorId($idInventario) { 
		$data = self::DB()->select("EXEC farmInventarioSeleccionarPorId ?", [$idInventario]); 
		return $data; 
	}

	public static function ReporteEgresosHospitalarios($IdDepartamentoEgreso, $IdServicioEgreso, $IdEspecialidadEgreso, $TipoEspecialidad, $FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC ReporteEgresosHospitalarios ?,?,?,?,?,?", [$IdDepartamentoEgreso, $IdServicioEgreso, $IdEspecialidadEgreso, $TipoEspecialidad, $FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function TraijeEmergenciaValidarUsuario($IdTriajeEmergencia) { 
		$data = self::DB()->select("EXEC TraijeEmergenciaValidarUsuario ?", [$IdTriajeEmergencia]); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarXCodigo($CodigoDx) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarXCodigo ?", [$CodigoDx]); 
		return $data; 
	}

	public static function PadronNominal_CabeceraEliminar($IdPaNomCabecera, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PadronNominal_CabeceraEliminar ?,?", [$IdPaNomCabecera, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanCrecPacienteDetSeleccionarPorId($IdPlanCrecimientoPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecPacienteDetSeleccionarPorId ?", [$IdPlanCrecimientoPaciente]); 
		return $data; 
	}

	public static function HIS_PacienteSeleccionarPorId($IdHisPaciente) { 
		$data = self::DB()->select("EXEC HIS_PacienteSeleccionarPorId ?", [$IdHisPaciente]); 
		return $data; 
	}

	public static function CajaComprobantePagoSeleccionarPaquetes($IdComprobantePago) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoSeleccionarPaquetes ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function FarmHistPrecioPorIdProducto($idProducto) { 
		$data = self::DB()->select("EXEC FarmHistPrecioPorIdProducto ?", [$idProducto]); 
		return $data; 
	}

	public static function FacturacionReembolsosSeleccionarPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosSeleccionarPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function AtenInteListarProcedimientosPacientePendientes($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarProcedimientosPacientePendientes ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function ProvinciasAgregar($IdProvincia, $Nombre, $IdDepartamento) { 
		$data = self::DB()->select("EXEC ProvinciasAgregar ?,?,?", [$IdProvincia, $Nombre, $IdDepartamento]); 
		return $data; 
	}

	public static function FactCatalogoServiciosXCodigoTipoFinanciamiento($IdTipoFinanciamiento, $codigo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosXCodigoTipoFinanciamiento ?,?", [$IdTipoFinanciamiento, $codigo]); 
		return $data; 
	}

	public static function InteoTipoSistemaAgregar($TipoSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoTipoSistemaAgregar ?,?,?,?,?", [$TipoSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoDetalleModificar($idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoDetalleModificar ?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionCredEliminarXidAtencion($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCredEliminarXidAtencion ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosCapitulosAgregar($Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosCapitulosAgregar ?,?,?", [$Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoDebitoEliminar($IdNota, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoEliminar ?,?", [$IdNota, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesEliminar($IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesEliminar ?,?", [$IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabRecojeExamenModificar($idRecojeExamen, $RecojeExamen, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabRecojeExamenModificar ?,?,?", [$idRecojeExamen, $RecojeExamen, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleSeleccionarPorIdRecetaIditem($idReceta, $idItem) { 
		$data = self::DB()->select("EXEC RecetaDetalleSeleccionarPorIdRecetaIditem ?,?", [$idReceta, $idItem]); 
		return $data; 
	}

	public static function TiposServicioEliminar($IdTipoServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposServicioEliminar ?,?", [$IdTipoServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabPruebasSeleccionarPorCpt($cpt) { 
		$data = self::DB()->select("EXEC LabPruebasSeleccionarPorCpt ?", [$cpt]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorHistoriaClinicaDefinitiva($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorHistoriaClinicaDefinitiva ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function MedicosFiltrar($lcFiltro) { 
		// $data = self::DB()->select("EXEC MedicosFiltrar ?", [$lcFiltro]); 
		$data = self::DB()->select("EXEC MedicosFiltrar $lcFiltro"); 
		return $data; 
	}

	public static function CQxEpicrisisSeleccionarPorId($IdEpicrisis) { 
		$data = self::DB()->select("EXEC CQxEpicrisisSeleccionarPorId ?", [$IdEpicrisis]); 
		return $data; 
	}

	public static function FactOrdenServicioPoridOrdenConexion($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPoridOrdenConexion ?", [$IdOrden]); 
		return $data; 
	}

	public static function SeleccionaDevolucionesPorCuentaYServicioYFecha($idCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaDevolucionesPorCuentaYServicioYFecha ?,?,?,?", [$idCuentaAtencion, $ServicioPaciente, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function TiposTarifaSoloFarmacia() { 
		$data = self::DB()->select("EXEC TiposTarifaSoloFarmacia ", []); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PadronNominal_CabeceraAgregar($IdResponsableAtencion, $IdCodigoRenaes, $Mes, $Año, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PadronNominal_CabeceraAgregar ?,?,?,?,?", [$IdResponsableAtencion, $IdCodigoRenaes, $Mes, $Año, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanCrecPacienteDetModificar($IdPlanCrecimientoPaciente, $IdPlanIntegralPaciente, $IdTriajeVariable, $VariableValor, $OrdenItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecPacienteDetModificar ?,?,?,?,?,?", [$IdPlanCrecimientoPaciente, $IdPlanIntegralPaciente, $IdTriajeVariable, $VariableValor, $OrdenItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_PacienteModificar($IdHisPaciente, $Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdPacienteGalenHos, $IdTipoDocumento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_PacienteModificar ?,?,?,?,?,?,?,?,?", [$IdHisPaciente, $Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdPacienteGalenHos, $IdTipoDocumento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesFiltraDatosParaFormatoSIS($lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesFiltraDatosParaFormatoSIS ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function farmHistPrecioModificar($idHistPrecio, $idProducto, $fecha, $PrecioCompra, $PrecioDistribucion, $PrecioVenta, $PrecioDonacion, $idUsuario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmHistPrecioModificar ?,?,?,?,?,?,?,?,?", [$idHistPrecio, $idProducto, $fecha, $PrecioCompra, $PrecioDistribucion, $PrecioVenta, $PrecioDonacion, $idUsuario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionReembolsosSeleccionarPorAnioMes($Anio, $Mes) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosSeleccionarPorAnioMes ?,?", [$Anio, $Mes]); 
		return $data; 
	}

	public static function AtenInteListarPlanSuplementoPacientePendGrupo($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanSuplementoPacientePendGrupo ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function ProvinciasActualizarInformacionFox($IdProvincia, $Nombre, $IdDepartamento) { 
		$data = self::DB()->select("EXEC ProvinciasActualizarInformacionFox ?,?,?", [$IdProvincia, $Nombre, $IdDepartamento]); 
		return $data; 
	}

	public static function FactCatalogoServiciosXidTipoFinanciamiento($idProducto, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosXidTipoFinanciamiento ?,?", [$idProducto, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesSeleccionarPorMovNumeroE($MovNumeroE, $MovTipoE) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesSeleccionarPorMovNumeroE ?,?", [$MovNumeroE, $MovTipoE]); 
		return $data; 
	}

	public static function ImagMovimientoDetalleEliminar($idMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoDetalleEliminar ?,?", [$idMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionCredEliminar($idPerinatalAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCredEliminar ?,?", [$idPerinatalAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposAltaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposAltaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function NotaCreditoDebitoCargarMotivo() { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoCargarMotivo ", []); 
		return $data; 
	}

	public static function PacientesSelecionarMayor10Menor12($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSelecionarMayor10Menor12 ?", [$anioCreacion]); 
		return $data; 
	}

	public static function LabRecojeExamenEliminar($idRecojeExamen, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabRecojeExamenEliminar ?,?", [$idRecojeExamen, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleSeleccionarPorId($idReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleSeleccionarPorId ?", [$idReceta]); 
		return $data; 
	}

	public static function TiposServicioAgregar($Descripcion, $IdTipoServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposServicioAgregar ?,?,?", [$Descripcion, $IdTipoServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantesPagoXfechasExoneradosFarmacia($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXfechasExoneradosFarmacia ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PacientesModificarDatosEneMal($IdPaciente, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $DireccionDomicilio, $NroDocumento, $SegundoNombre) { 
		$data = self::DB()->select("EXEC PacientesModificarDatosEneMal ?,?,?,?,?,?,?", [$IdPaciente, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $DireccionDomicilio, $NroDocumento, $SegundoNombre]); 
		return $data; 
	}

	public static function MedicosPorFiltroConEspecialidad($lcFiltro) { 
		$data = self::DB()->select("EXEC MedicosPorFiltroConEspecialidad ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxEpicrisisModificar($IdEpicrisis, $IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Observaciones, $Fecha, $NroEpicrisis, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxEpicrisisModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdEpicrisis, $IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Observaciones, $Fecha, $NroEpicrisis, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosXidOrdenIdProducto($IdOrden, $IdProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosXidOrdenIdProducto ?,?", [$IdOrden, $IdProducto]); 
		return $data; 
	}

	public static function SeleccionaDevolucionesPorCuentaYServicio($idCuentaAtencion, $ServicioPaciente) { 
		$data = self::DB()->select("EXEC SeleccionaDevolucionesPorCuentaYServicio ?,?", [$idCuentaAtencion, $ServicioPaciente]); 
		return $data; 
	}

	public static function TriajeEmergenciaModificar($IdTriajeEmergencia, $IdMotivoAtencionEmergencia, $IdMedicoTopico, $IdServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaModificar ?,?,?,?,?", [$IdTriajeEmergencia, $IdMotivoAtencionEmergencia, $IdMedicoTopico, $IdServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosSeleccionarTodoCamposPorCodigoCie2004($CodigoCie2004) { 
		$data = self::DB()->select("EXEC DiagnosticosSeleccionarTodoCamposPorCodigoCie2004 ?", [$CodigoCie2004]); 
		return $data; 
	}

	public static function CQxProgramacionSalaFiltrarPorAprobar($lcFiltro) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaFiltrarPorAprobar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FactOrdenesBienesSeleccionarPorIdComprobantePago($idComprobantePago) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesSeleccionarPorIdComprobantePago ?", [$idComprobantePago]); 
		return $data; 
	}

	public static function HIS_PacienteEliminar($IdHisPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_PacienteEliminar ?,?", [$IdHisPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesFiltraDatosCabecera($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesFiltraDatosCabecera ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function farmHistPrecioEliminar($idHistPrecio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmHistPrecioEliminar ?,?", [$idHistPrecio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionReembolsosModificar($idFactReembolso, $idCuentaAtencion, $ConsumoPorReembolsar, $ReembolsoPorPagar, $ReembolsoPagadoFarmacia, $ReembolsoPagadoServicio, $IdReembolsosAnteriores, $idDiagnostico, $NroReferenciaDestino, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosModificar ?,?,?,?,?,?,?,?,?,?", [$idFactReembolso, $idCuentaAtencion, $ConsumoPorReembolsar, $ReembolsoPorPagar, $ReembolsoPagadoFarmacia, $ReembolsoPagadoServicio, $IdReembolsosAnteriores, $idDiagnostico, $NroReferenciaDestino, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteListarPlanSuplementoPacienteGrupos($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanSuplementoPacienteGrupos ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function ServicioEsPuntoCarga($IdServicio) { 
		$data = self::DB()->select("EXEC ServicioEsPuntoCarga ?", [$IdServicio]); 
		return $data; 
	}

	public static function FactCatalogoServicioDevuelvePrecioUnitario($IdProducto, $IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FactCatalogoServicioDevuelvePrecioUnitario ?,?", [$IdProducto, $IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesSeleccionarPorIdProducto($MovNumero, $MovTipo, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesSeleccionarPorIdProducto ?,?,?", [$MovNumero, $MovTipo, $idProducto]); 
		return $data; 
	}

	public static function ImagMovimientoDetalleAgregar($idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoDetalleAgregar ?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionCredAgregar($idPerinatalAtencion, $EdadEnAnios, $CredNumero, $CredCheck, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionCredAgregar ?,?,?,?,?,?", [$idPerinatalAtencion, $EdadEnAnios, $CredNumero, $CredCheck, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposAltaSeleccionarPorId($IdTipoAlta) { 
		$data = self::DB()->select("EXEC TiposAltaSeleccionarPorId ?", [$IdTipoAlta]); 
		return $data; 
	}

	public static function NotaCreditoDebitoCargarEstadoNotaCredito() { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoCargarEstadoNotaCredito ", []); 
		return $data; 
	}

	public static function PacientesSeleccionarTotalMasculino($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarTotalMasculino ?", [$anioCreacion]); 
		return $data; 
	}

	public static function LabRecojeExamenAgregar($idRecojeExamen, $RecojeExamen, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabRecojeExamenAgregar ?,?,?", [$idRecojeExamen, $RecojeExamen, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleSeleccioarPorIdReceta($IdReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleSeleccioarPorIdReceta ?", [$IdReceta]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorFechasRecalculo($FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorFechasRecalculo ?,?", [$FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function ImagMotivoSalidasSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ImagMotivoSalidasSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CajaComprobantesPagoXfechasExoneradosServicios($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXfechasExoneradosServicios ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PacientesModificar($IdPaisNacimiento, $ApellidoMaterno, $DireccionDomicilio, $Observacion, $IdTipoNumeracion, $IdPaisProcedencia, $IdPaciente, $ApellidoPaterno, $PrimerNombre, $SegundoNombre, $TercerNombre, $FechaNacimiento, $NroDocumento, $Telefono, $Autogenerado, $IdTipoSexo, $IdProcedencia, $IdGradoInstruccion, $IdEstadoCivil, $IdDocIdentidad, $IdTipoOcupacion, $IdCentroPobladoDomicilio, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $NroHistoriaClinica, $IdCentroPobladoNacimiento, $IdCentroPobladoProcedencia, $IdDistritoProcedencia, $IdDistritoDomicilio, $IdDistritoNacimiento, $FichaFamiliar, $IdEtnia, $GrupoSanguineo, $FactorRh, $UsoWebReniec, $IdIdioma, $Email, $madreDocumento, $madreApellidoPaterno, $madreApellidoMaterno, $madrePrimerNombre, $madreSegundoNombre, $NroOrdenHijo, $madreTipoDocumento, $sector, $sectorista, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdPaisNacimiento, $ApellidoMaterno, $DireccionDomicilio, $Observacion, $IdTipoNumeracion, $IdPaisProcedencia, $IdPaciente, $ApellidoPaterno, $PrimerNombre, $SegundoNombre, $TercerNombre, $FechaNacimiento, $NroDocumento, $Telefono, $Autogenerado, $IdTipoSexo, $IdProcedencia, $IdGradoInstruccion, $IdEstadoCivil, $IdDocIdentidad, $IdTipoOcupacion, $IdCentroPobladoDomicilio, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $NroHistoriaClinica, $IdCentroPobladoNacimiento, $IdCentroPobladoProcedencia, $IdDistritoProcedencia, $IdDistritoDomicilio, $IdDistritoNacimiento, $FichaFamiliar, $IdEtnia, $GrupoSanguineo, $FactorRh, $UsoWebReniec, $IdIdioma, $Email, $madreDocumento, $madreApellidoPaterno, $madreApellidoMaterno, $madrePrimerNombre, $madreSegundoNombre, $NroOrdenHijo, $madreTipoDocumento, $sector, $sectorista, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicosPorFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC MedicosPorFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxEpicrisisEliminar($IdEpicrisis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxEpicrisisEliminar ?,?", [$IdEpicrisis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosXcuentaConexion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosXcuentaConexion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function SeleccionaDevolucionesPorCuentaYFecha($idCuentaAtencion, $FInicio, $FFinal) { 
		$data = self::DB()->select("EXEC SeleccionaDevolucionesPorCuentaYFecha ?,?,?", [$idCuentaAtencion, $FInicio, $FFinal]); 
		return $data; 
	}

	public static function TriajeEmergenciaSeleccionarPorId($IdTriajeEmergencia) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaSeleccionarPorId ?", [$IdTriajeEmergencia]); 
		return $data; 
	}

	public static function farmMovimientoNotaIngresoEliminar($MovNumero, $MovTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoNotaIngresoEliminar ?,?,?", [$MovNumero, $MovTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosSeleccionar($Filtro) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosSeleccionar ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxBuscarProgramacionSala1($lcSala, $lcFecha) { 
		$data = self::DB()->select("EXEC pa_CQxBuscarProgramacionSala1 ?,?", [$lcSala, $lcFecha]); 
		return $data; 
	}

	public static function HIS_PacienteAgregar($Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdPacienteGalenHos, $IdTipoDocumento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_PacienteAgregar ?,?,?,?,?,?,?,?", [$Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdPacienteGalenHos, $IdTipoDocumento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function atencionesMaxAtencionesXPacienteYTipoServicio($lIdPaciente, $lTipoServicio) { 
		$data = self::DB()->select("EXEC atencionesMaxAtencionesXPacienteYTipoServicio ?,?", [$lIdPaciente, $lTipoServicio]); 
		return $data; 
	}

	public static function farmHistPrecioAgregar($idProducto, $fecha, $PrecioCompra, $PrecioDistribucion, $PrecioVenta, $PrecioDonacion, $idUsuario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmHistPrecioAgregar ?,?,?,?,?,?,?,?", [$idProducto, $fecha, $PrecioCompra, $PrecioDistribucion, $PrecioVenta, $PrecioDonacion, $idUsuario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionReembolsosEliminar($idFactReembolso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosEliminar ?,?", [$idFactReembolso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteListarPlanSuplementoPaciente($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanSuplementoPaciente ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function RolesReportesRolesPermisosEliminar($IdRol) { 
		$data = self::DB()->select("EXEC RolesReportesRolesPermisosEliminar ?", [$IdRol]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoFiltraPorIdOrdenIdPuntoCarga($IdOrden, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoFiltraPorIdOrdenIdPuntoCarga ?,?", [$IdOrden, $idPuntoCarga]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesSeleccionarPorId($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesSeleccionarPorId ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function ImagMovimientoCPTModificar($idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoCPTModificar ?,?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaCitaMasProxima($lIdMedico, $idEspecialidad, $IdTipoServicio) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaCitaMasProxima ?,?,?", [$lIdMedico, $idEspecialidad, $IdTipoServicio]); 
		return $data; 
	}

	public static function TiposAltaModificar($Descripcion, $IdTipoAlta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposAltaModificar ?,?,?", [$Descripcion, $IdTipoAlta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesSeleccionarTotalFemenino($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarTotalFemenino ?", [$anioCreacion]); 
		return $data; 
	}

	public static function FactOrdenServicioModificar($IdOrden, $IdPuntoCarga, $IdPaciente, $IdCuentaAtencion, $IdServicioPaciente, $idTipoFinanciamiento, $idFuenteFinanciamiento, $FechaCreacion, $IdUsuario, $FechaDespacho, $IdUsuarioDespacho, $IdEstadoFacturacion, $FechaHoraRealizaCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactOrdenServicioModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdOrden, $IdPuntoCarga, $IdPaciente, $IdCuentaAtencion, $IdServicioPaciente, $idTipoFinanciamiento, $idFuenteFinanciamiento, $FechaCreacion, $IdUsuario, $FechaDespacho, $IdUsuarioDespacho, $IdEstadoFacturacion, $FechaHoraRealizaCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetallePorIdReceta($idReceta) { 
		$data = self::DB()->select("EXEC RecetaDetallePorIdReceta ?", [$idReceta]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorFechasPuntoCarga($FechaInicio, $FechaFin, $idPuntoCarga, $idOrden) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorFechasPuntoCarga ?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $idOrden]); 
		return $data; 
	}

	public static function TiposServicioSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposServicioSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CajaComprobantesPagoPorFechasConNombreCajas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoPorFechasConNombreCajas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorNroHistoriaClinicaTop1() { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorNroHistoriaClinicaTop1 ", []); 
		return $data; 
	}

	public static function ReporteConsolidadodeServiciosSinExoneraciones($Estados) { 
		$data = self::DB()->select("EXEC ReporteConsolidadodeServiciosSinExoneraciones ?", [$Estados]); 
		return $data; 
	}

	public static function CQxEpicrisisAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Observaciones, $Fecha, $NroEpicrisis, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxEpicrisisAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Observaciones, $Fecha, $NroEpicrisis, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosXcuenta($idCuenta) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosXcuenta ?", [$idCuenta]); 
		return $data; 
	}

	public static function SeleccionaDevolucionesPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SeleccionaDevolucionesPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function TiposFinanciamientoXidentificador($IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC TiposFinanciamientoXidentificador ?", [$IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function farmMovimientoNotaIngresoModificar($MovNumero, $MovTipo, $DocumentoFechaRecepcion, $OrigenIdTipo, $OrigenNumero, $OrigenFecha, $idProveedor, $idTipoCompra, $idTipoProceso, $NumeroProceso, $idPaciente, $idCuentaAtencion, $idComprobantePago, $idFuenteFinanciamiento, $FechaModificacion, $idUsuarioModifica, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoNotaIngresoModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $DocumentoFechaRecepcion, $OrigenIdTipo, $OrigenNumero, $OrigenFecha, $idProveedor, $idTipoCompra, $idTipoProceso, $NumeroProceso, $idPaciente, $idCuentaAtencion, $idComprobantePago, $idFuenteFinanciamiento, $FechaModificacion, $idUsuarioModifica, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaParaDevolver3($lcFiltro, $lnIdArchivoClinico, $lcParametro231, $lIdUsuario) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaParaDevolver3 ?,?,?,?", [$lcFiltro, $lnIdArchivoClinico, $lcParametro231, $lIdUsuario]); 
		return $data; 
	}

	public static function FacturacionPaquetesModificarAtencionIdNull($IdProducto, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesModificarAtencionIdNull ?,?", [$IdProducto, $IdComprobantePago]); 
		return $data; 
	}

	public static function HIS_PACIENTEactualizaIdPacienteGalenHos($IdPacienteGalenHos, $NroDocumentoIdentidad) { 
		$data = self::DB()->select("EXEC HIS_PACIENTEactualizaIdPacienteGalenHos ?,?", [$IdPacienteGalenHos, $NroDocumentoIdentidad]); 
		return $data; 
	}

	public static function AtencionesMaxAtencionesXPacienteYCuenta($lIdPaciente, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesMaxAtencionesXPacienteYCuenta ?,?", [$lIdPaciente, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function FarmaciaRecetasModificar($IdMedicoOrdena, $IdServicioOrdena, $FechaReceta, $NroReceta, $IdCuentaAtencion, $IdReceta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasModificar ?,?,?,?,?,?,?", [$IdMedicoOrdena, $IdServicioOrdena, $FechaReceta, $NroReceta, $IdCuentaAtencion, $IdReceta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoDonacionesSeleccionarPorId($movNumero, $movTipo) { 
		$data = self::DB()->select("EXEC FarmMovimientoDonacionesSeleccionarPorId ?,?", [$movNumero, $movTipo]); 
		return $data; 
	}

	public static function AtenInteListarPlanProcedimientosPacientePendientes($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanProcedimientosPacientePendientes ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarPorId($IdSubclasificacionDx) { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarPorId ?", [$IdSubclasificacionDx]); 
		return $data; 
	}

	public static function HIS_ModificarEstadoLote($IdHisLote, $IdEstadoLote) { 
		$data = self::DB()->select("EXEC HIS_ModificarEstadoLote ?,?", [$IdHisLote, $IdEstadoLote]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesModificar($MovNumero, $MovTipo, $idProducto, $CantidadAdevolver, $IdComprobantePago, $IdEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $MovNumeroE, $MovTipoE, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesModificar ?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $CantidadAdevolver, $IdComprobantePago, $IdEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $MovNumeroE, $MovTipoE, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoCPTEliminar($idMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoCPTEliminar ?,?", [$idMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaModificarHoraPorCitaAdicional($IdProgramacion, $HoraFin, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaModificarHoraPorCitaAdicional ?,?,?", [$IdProgramacion, $HoraFin, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposAltaEliminar($IdTipoAlta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposAltaEliminar ?,?", [$IdTipoAlta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC PacientesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function antecedentesbuscar($idantecedente) { 
		$data = self::DB()->select("EXEC antecedentesbuscar ?", [$idantecedente]); 
		return $data; 
	}

	public static function RecetaDetalleModificaSaldoEnDespachoRecetaYCantidadDespachada($SaldoEnDespachoReceta, $CantidadDespachada, $IdReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleModificaSaldoEnDespachoRecetaYCantidadDespachada ?,?,?", [$SaldoEnDespachoReceta, $CantidadDespachada, $IdReceta]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorFechasDinamicoOrden($FechaEgresoIni, $FechaEgresoFin, $TipoOrden) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorFechasDinamicoOrden ?,?,?", [$FechaEgresoIni, $FechaEgresoFin, $TipoOrden]); 
		return $data; 
	}

	public static function TiposServicioSeleccionarPorId($IdTipoServicio) { 
		$data = self::DB()->select("EXEC TiposServicioSeleccionarPorId ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function atencionesPorIdAtencionConTurnoYfuentefinanciamiento($idatencion) { 
		$data = self::DB()->select("EXEC atencionesPorIdAtencionConTurnoYfuentefinanciamiento ?", [$idatencion]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorNroHistoriaClinica($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorNroHistoriaClinica ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function FarmaciaFiltraTodosMovimientos($Where) { 
		$data = self::DB()->select("EXEC FarmaciaFiltraTodosMovimientos ?", [$Where]); 
		return $data; 
	}

	public static function Enfermeria_ValoresComboSeleccionarPorId($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC Enfermeria_ValoresComboSeleccionarPorId ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function facturacionServicioFinanciamientosSoloExonerados($IdOrden, $IdProducto) { 
		$data = self::DB()->select("EXEC facturacionServicioFinanciamientosSoloExonerados ?,?", [$IdOrden, $IdProducto]); 
		return $data; 
	}

	public static function FacturacionServiciosSeleccionarPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServiciosSeleccionarPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposFinanciamientosTarifaSeleccionarPorPlan($IdFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC TiposFinanciamientosTarifaSeleccionarPorPlan ?", [$IdFuenteFinanciamiento]); 
		return $data; 
	}

	public static function farmMovimientoNotaIngresoSeleccionarXmovimiento($movnumero, $movtipo) { 
		$data = self::DB()->select("EXEC farmMovimientoNotaIngresoSeleccionarXmovimiento ?,?", [$movnumero, $movtipo]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaParaDevolver2($lcFiltro, $lnIdArchivoClinico, $lcParametro231, $lIdUsuario) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaParaDevolver2 ?,?,?,?", [$lcFiltro, $lnIdArchivoClinico, $lcParametro231, $lIdUsuario]); 
		return $data; 
	}

	public static function FacturacionPaquetesModificar($idComprobantePago, $idOrdenPago, $idProducto, $idFactPaquete, $IdPuntoCarga, $idEspecialidadServicio, $AtencionId, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesModificar ?,?,?,?,?,?,?,?", [$idComprobantePago, $idOrdenPago, $idProducto, $idFactPaquete, $IdPuntoCarga, $idEspecialidadServicio, $AtencionId, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlantillaItemPlanSeleccionarPorId($IdPlantillaItemPlan) { 
		$data = self::DB()->select("EXEC AtenIntePlantillaItemPlanSeleccionarPorId ?", [$IdPlantillaItemPlan]); 
		return $data; 
	}

	public static function AtencionesListaCuentasXpaciente($ml_idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesListaCuentasXpaciente ?", [$ml_idPaciente]); 
		return $data; 
	}

	public static function FarmaciaRecetasEliminar($IdReceta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmaciaRecetasEliminar ?,?", [$IdReceta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoDonacionesModificar($movNumero, $movTipo, $idCuentaAtencion, $idPrescriptorReceta, $idCoordinadorServicioSocial, $idDiagnostico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmMovimientoDonacionesModificar ?,?,?,?,?,?,?", [$movNumero, $movTipo, $idCuentaAtencion, $idPrescriptorReceta, $idCoordinadorServicioSocial, $idDiagnostico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteListarPlanProcedimientosPaciente($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanProcedimientosPaciente ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarIdPorCodigoYClasificacion($Codigo, $IdClasificacionDx) { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarIdPorCodigoYClasificacion ?,?", [$Codigo, $IdClasificacionDx]); 
		return $data; 
	}

	public static function HIS_LotesPasoMaximoPaginasPermitido($ml_IdEstablecimientoActual) { 
		$data = self::DB()->select("EXEC HIS_LotesPasoMaximoPaginasPermitido ?", [$ml_IdEstablecimientoActual]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesEliminarPorMovNumeroE($MovNumeroE, $MovTipoE, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesEliminarPorMovNumeroE ?,?,?", [$MovNumeroE, $MovTipoE, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoCPTAgregar($idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoCPTAgregar ?,?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Suna_TramaPresSaludConsultoriosDx($IdAtencion) { 
		$data = self::DB()->select("EXEC Suna_TramaPresSaludConsultoriosDx ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposAltaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposAltaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoBuscaPorIdComprobante($IdComprobante) { 
		$data = self::DB()->select("EXEC NotaCreditoBuscaPorIdComprobante ?", [$IdComprobante]); 
		return $data; 
	}

	public static function PacientesSeleccionarRn($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarRn ?", [$anioCreacion]); 
		return $data; 
	}

	public static function HIS_colegiosSeleccionarPorId($cod_col) { 
		$data = self::DB()->select("EXEC HIS_colegiosSeleccionarPorId ?", [$cod_col]); 
		return $data; 
	}

	public static function RecetaDetalleModificaSaldoEnDespachoReceta($IdReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleModificaSaldoEnDespachoReceta ?", [$IdReceta]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorFechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorFechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function TiposServicioSeleccionarDeEmergencia() { 
		$data = self::DB()->select("EXEC TiposServicioSeleccionarDeEmergencia ", []); 
		return $data; 
	}

	public static function RecetaDetalleXultimaViaAdministracion($idproducto) { 
		$data = self::DB()->select("EXEC RecetaDetalleXultimaViaAdministracion ?", [$idproducto]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorNroHistoria($lnNroHistoriaClinica) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorNroHistoria ?", [$lnNroHistoriaClinica]); 
		return $data; 
	}

	public static function SeleccionaCierreCajaServiciosTotales($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $SoloCredito) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaServiciosTotales ?,?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $SoloCredito]); 
		return $data; 
	}

	public static function Enfermeria_ValoresComboEliminar($IdCuentaAtencion, $IdVisita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_ValoresComboEliminar ?,?,?", [$IdCuentaAtencion, $IdVisita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosSeleccionarPorIdOrdenIdProducto($idOrden, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosSeleccionarPorIdOrdenIdProducto ?,?", [$idOrden, $idProducto]); 
		return $data; 
	}

	public static function FacturacionServiciosSeleccionarCPT($FechaEgrIni, $FechaEgrFin, $Sexo) { 
		$data = self::DB()->select("EXEC FacturacionServiciosSeleccionarCPT ?,?,?", [$FechaEgrIni, $FechaEgrFin, $Sexo]); 
		return $data; 
	}

	public static function TiposFinanciamientosSeleccionarPorGeneraPagos($generaPago, $TipoGeneraPago) { 
		$data = self::DB()->select("EXEC TiposFinanciamientosSeleccionarPorGeneraPagos ?,?", [$generaPago, $TipoGeneraPago]); 
		return $data; 
	}

	public static function farmMovimientoNotaIngresoSeleccionarPorId($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC farmMovimientoNotaIngresoSeleccionarPorId ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FacturacionPaquetesModificaAtencionId($AtencionId, $IdProducto, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesModificaAtencionId ?,?,?", [$AtencionId, $IdProducto, $IdComprobantePago]); 
		return $data; 
	}

	public static function AtenIntePlantillaItemPlanModificar($IdPlantillaItemPlan, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlantillaItemPlanModificar ?,?,?,?", [$IdPlantillaItemPlan, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesFiltraIngresosPorIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesFiltraIngresosPorIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function His_EstadosCalidadSeleccionarPorId($IdEstado) { 
		$data = self::DB()->select("EXEC His_EstadosCalidadSeleccionarPorId ?", [$IdEstado]); 
		return $data; 
	}

	public static function FarmMovimientoDonacionesEliminar($movNumero, $movTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmMovimientoDonacionesEliminar ?,?,?", [$movNumero, $movTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteListarPlanIntegralProcedimientosPaciente($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanIntegralProcedimientosPaciente ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarDxInterconsultas() { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarDxInterconsultas ", []); 
		return $data; 
	}

	public static function HIS_LotesModificar($IdHisLote, $IdEstablecimiento, $Lote, $NroHojas, $Mes, $Anio, $IdEstadoLote, $Cerrado, $DobleDigitacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_LotesModificar ?,?,?,?,?,?,?,?,?,?", [$IdHisLote, $IdEstablecimiento, $Lote, $NroHojas, $Mes, $Anio, $IdEstadoLote, $Cerrado, $DobleDigitacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesEliminar($MovNumero, $MovTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesEliminar ?,?,?", [$MovNumero, $MovTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CuentaPruebasConResultados($IdProducto, $IdAnalisis, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC CuentaPruebasConResultados ?,?,?,?", [$IdProducto, $IdAnalisis, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function SeleccionarOrdenesPendientesDePago($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC SeleccionarOrdenesPendientesDePago ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FactOrdenServicioActualizaIdFuenteFinanciamientoPagantes() { 
		$data = self::DB()->select("EXEC FactOrdenServicioActualizaIdFuenteFinanciamientoPagantes ", []); 
		return $data; 
	}

	public static function NotaCreditoDebitoTipoNotaSeleccionarPorId($IdTipoNota, $TipoCompNota) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoTipoNotaSeleccionarPorId ?,?", [$IdTipoNota, $TipoCompNota]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorSectorComunidad($lcSectorComunidad, $Left) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorSectorComunidad ?,?", [$lcSectorComunidad, $Left]); 
		return $data; 
	}

	public static function HIS_colegiosModificar($cod_col, $des_col, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_colegiosModificar ?,?,?", [$cod_col, $des_col, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleModificar($idReceta, $idItem, $CantidadPedida, $Precio, $Total, $SaldoEnRegistroReceta, $SaldoEnDespachoReceta, $CantidadDespachada, $idDosisRecetada, $idEstadoDetalle, $MotivoAnulacionMedico, $observaciones, $IdViaAdministracion, $IdUsuarioAuditoria, $dx, $WhereIdRecetaItem) { 
		$data = self::DB()->select("EXEC RecetaDetalleModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idReceta, $idItem, $CantidadPedida, $Precio, $Total, $SaldoEnRegistroReceta, $SaldoEnDespachoReceta, $CantidadDespachada, $idDosisRecetada, $idEstadoDetalle, $MotivoAnulacionMedico, $observaciones, $IdViaAdministracion, $IdUsuarioAuditoria, $dx, $WhereIdRecetaItem]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorFechasSoloConSeguro($FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorFechasSoloConSeguro ?,?", [$FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function TiposServicioSeleccionarCQ() { 
		$data = self::DB()->select("EXEC TiposServicioSeleccionarCQ ", []); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaMovXcuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaMovXcuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorLongitudNroDocumento8IdTipoSexo2() { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorLongitudNroDocumento8IdTipoSexo2 ", []); 
		return $data; 
	}

	public static function SeleccionaCierreCajaServiciosServiciosHospitalarios($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idProducto) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaServiciosServiciosHospitalarios ?,?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idProducto]); 
		return $data; 
	}

	public static function Enfermeria_ValoresComboAgregar($IdCuentaAtencion, $IdVisita, $IdVariable, $IdValorCombo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_ValoresComboAgregar ?,?,?,?,?", [$IdCuentaAtencion, $IdVisita, $IdVariable, $IdValorCombo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosSeleccionarPorId($idOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosSeleccionarPorId ?", [$idOrden]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionCerradoAutomatico($IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionCerradoAutomatico ?,?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre]); 
		return $data; 
	}

	public static function TiposFinanciamientoSoloFarmacia() { 
		$data = self::DB()->select("EXEC TiposFinanciamientoSoloFarmacia ", []); 
		return $data; 
	}

	public static function FarmMovimientosDetalleDevuelveTodosItemsSOPORTE($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FarmMovimientosDetalleDevuelveTodosItemsSOPORTE ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function FarmTipoCompraDevuelveSegunFiltro($Filtro) { 
		$data = self::DB()->select("EXEC FarmTipoCompraDevuelveSegunFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function FacturacionPaquetesEliminar($idComprobantePago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesEliminar ?,?", [$idComprobantePago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmAlmacenUltimoAlmacen() { 
		$data = self::DB()->select("EXEC FarmAlmacenUltimoAlmacen ", []); 
		return $data; 
	}

	public static function AtencionesFiltraEgresosPorIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesFiltraEgresosPorIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function His_EstadosCalidadModificar($IdEstado, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC His_EstadosCalidadModificar ?,?,?", [$IdEstado, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoDonacionesAgregar($movNumero, $movTipo, $idCuentaAtencion, $idPrescriptorReceta, $idCoordinadorServicioSocial, $idDiagnostico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FarmMovimientoDonacionesAgregar ?,?,?,?,?,?,?", [$movNumero, $movTipo, $idCuentaAtencion, $idPrescriptorReceta, $idCoordinadorServicioSocial, $idDiagnostico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteListarPlanIntegralDesarrolloPaciente($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanIntegralDesarrolloPaciente ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarDxHospMuerteFetal() { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarDxHospMuerteFetal ", []); 
		return $data; 
	}

	public static function HIS_LotesEliminar($IdHisLote, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_LotesEliminar ?,?", [$IdHisLote, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesDevolucionesAgregar($MovNumero, $MovTipo, $idProducto, $CantidadAdevolver, $IdComprobantePago, $IdEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $MovNumeroE, $MovTipoE, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesDevolucionesAgregar ?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $CantidadAdevolver, $IdComprobantePago, $IdEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $MovNumeroE, $MovTipoE, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CuentaPruebas($IdProducto, $FechaInicial, $FechaFinal, $idTipoServicio) { 
		$data = self::DB()->select("EXEC CuentaPruebas ?,?,?,?", [$IdProducto, $FechaInicial, $FechaFinal, $idTipoServicio]); 
		return $data; 
	}

	public static function SeleccionaDiagnosticoDeAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SeleccionaDiagnosticoDeAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposAnestesiaEliminar($IdAnestesia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposAnestesiaEliminar ?,?", [$IdAnestesia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoDebitoTipoNotaModificar($IdTipoNota, $TipoNota, $NroSerie, $NroDocumento, $NroDocumentoInicial, $NroDocumentoFinal, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoTipoNotaModificar ?,?,?,?,?,?,?", [$IdTipoNota, $TipoNota, $NroSerie, $NroDocumento, $NroDocumentoInicial, $NroDocumentoFinal, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalAtencionModificar($idPerinatalAtencion, $idPaciente, $idModulo, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $GrafYimc, $FechaAtencion, $CredN, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionModificar ?,?,?,?,?,?,?,?,?,?,?", [$idPerinatalAtencion, $idPaciente, $idModulo, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $GrafYimc, $FechaAtencion, $CredN, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_colegiosEliminar($cod_col, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_colegiosEliminar ?,?", [$cod_col, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleModificacantidadDespachada($IdReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleModificacantidadDespachada ?", [$IdReceta]); 
		return $data; 
	}

	public static function pa_CQxObtenerDtsOOMQ($idOOperatMQ) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerDtsOOMQ ?", [$idOOperatMQ]); 
		return $data; 
	}

	public static function TiposServicioSeleccionarAsistenciales() { 
		$data = self::DB()->select("EXEC TiposServicioSeleccionarAsistenciales ", []); 
		return $data; 
	}

	public static function SuSalud_upsSeleccionarTodos() { 
		$data = self::DB()->select("EXEC SuSalud_upsSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesSeleccionarPorIdTipoNumeracion1() { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorIdTipoNumeracion1 ", []); 
		return $data; 
	}

	public static function SeleccionaCierreCajaServiciosRedondeo($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaServiciosRedondeo ?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante]); 
		return $data; 
	}

	public static function HIS_DetalleDiagnosticoModificar($IdHisDetalleDiagnostico, $IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleDiagnosticoModificar ?,?,?,?,?,?", [$IdHisDetalleDiagnostico, $IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosPorIdCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosPorIdCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIESeleccionarPorId($IdOrdenOperatoriaCIE) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIESeleccionarPorId ?", [$IdOrdenOperatoriaCIE]); 
		return $data; 
	}

	public static function TiposFinanciamientoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposFinanciamientoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmMovimientosDetalleDevuelveTodosItems($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FarmMovimientosDetalleDevuelveTodosItems ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function farmSaldoTotalesSoloMayoresAcero($Filtro, $Order) { 
		$data = self::DB()->select("EXEC farmSaldoTotalesSoloMayoresAcero ?,?", [$Filtro, $Order]); 
		return $data; 
	}

	public static function FacturacionPaquetesCEporIdPuntoCargaNrocuentaIdEspecialidad($idPuntoCarga, $IdCuentaAtencion, $IdEspecialidad) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesCEporIdPuntoCargaNrocuentaIdEspecialidad ?,?,?", [$idPuntoCarga, $IdCuentaAtencion, $IdEspecialidad]); 
		return $data; 
	}

	public static function farmAlmacenSeleccionarTodosMenosExternos() { 
		$data = self::DB()->select("EXEC farmAlmacenSeleccionarTodosMenosExternos ", []); 
		return $data; 
	}

	public static function AtencionesFacturacionCuentasAtencionidFuenteFinanciamientoNull() { 
		$data = self::DB()->select("EXEC AtencionesFacturacionCuentasAtencionidFuenteFinanciamientoNull ", []); 
		return $data; 
	}

	public static function His_EstadosCalidadEliminar($IdEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC His_EstadosCalidadEliminar ?,?", [$IdEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoSeleccionPorProveedorProductosIngresados($FechaInicio, $FechaFin, $idAlmacenDestino, $idAlmacenOrigen, $idProveedor) { 
		$data = self::DB()->select("EXEC FarmMovimientoSeleccionPorProveedorProductosIngresados ?,?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacenDestino, $idAlmacenOrigen, $idProveedor]); 
		return $data; 
	}

	public static function AtenInteListarPlanDesarrolloPacienteVencidos($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanDesarrolloPacienteVencidos ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarDxHospMortalidad() { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarDxHospMortalidad ", []); 
		return $data; 
	}

	public static function HIS_LotesDisminuirNroHojaHIS($ml_IdLote) { 
		$data = self::DB()->select("EXEC HIS_LotesDisminuirNroHojaHIS ?", [$ml_IdLote]); 
		return $data; 
	}

	public static function InteoProveedorSistemaVerificaNombre($IdProveedorSistema, $ProveedorSistema) { 
		$data = self::DB()->select("EXEC InteoProveedorSistemaVerificaNombre ?,?", [$IdProveedorSistema, $ProveedorSistema]); 
		return $data; 
	}

	public static function farmDevuelveSaldosSinLotesSegunAlmacenSOPORTE($IdAlmacen, $Orden, $Filtro) { 
		$data = self::DB()->select("EXEC farmDevuelveSaldosSinLotesSegunAlmacenSOPORTE ?,?,?", [$IdAlmacen, $Orden, $Filtro]); 
		return $data; 
	}

	public static function Sunasa_TramaPresSaludEmergenciaDx($IdAtencion) { 
		$data = self::DB()->select("EXEC Sunasa_TramaPresSaludEmergenciaDx ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposAnestesiaAgregar($Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposAnestesiaAgregar ?,?,?,?,?,?", [$Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoDebitoTipoNotaEliminar($IdTipoNota, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoTipoNotaEliminar ?,?", [$IdTipoNota, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesFacturacionCuentasAtencionSeleccionarXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC PacientesFacturacionCuentasAtencionSeleccionarXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function HIS_colegiosAgregar($des_col, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_colegiosAgregar ?,?", [$des_col, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleItemSeleccionarPorId($idReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleItemSeleccionarPorId ?", [$idReceta]); 
		return $data; 
	}

	public static function pa_CQxObtenerConsentimientosAgregados($idOOperat, $idOOperatMQ) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerConsentimientosAgregados ?,?", [$idOOperat, $idOOperatMQ]); 
		return $data; 
	}

	public static function TiposCondicionAltaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCondicionAltaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function labResultadoItemsXfechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC labResultadoItemsXfechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PacientesFiltrarParaReporteHistoriaCE($IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesFiltrarParaReporteHistoriaCE ?", [$IdPaciente]); 
		return $data; 
	}

	public static function SeleccionaCierreCajaServicios($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $SoloCredito) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaServicios ?,?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $SoloCredito]); 
		return $data; 
	}

	public static function HIS_DetalleDiagnosticoEliminar($IdHisDetalleDiagnostico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleDiagnosticoEliminar ?,?", [$IdHisDetalleDiagnostico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosModificar($idOrden, $idProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdEstadoFacturacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosModificar ?,?,?,?,?,?,?,?,?,?,?", [$idOrden, $idProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdEstadoFacturacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEModificar($IdOrdenOperatoriaCIE) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEModificar ?", [$IdOrdenOperatoriaCIE]); 
		return $data; 
	}

	public static function TiposFinanciamientoSeleccionarSoloIngresaPrecios() { 
		$data = self::DB()->select("EXEC TiposFinanciamientoSeleccionarSoloIngresaPrecios ", []); 
		return $data; 
	}

	public static function LaboratorioXidOrden($IdOrden) { 
		$data = self::DB()->select("EXEC LaboratorioXidOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function FarmAlmacenFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC FarmAlmacenFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FacturacionPaquetesAgregar($idComprobantePago, $idOrdenPago, $idProducto, $idFactPaquete, $IdPuntoCarga, $idEspecialidadServicio, $AtencionId, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesAgregar ?,?,?,?,?,?,?,?", [$idComprobantePago, $idOrdenPago, $idProducto, $idFactPaquete, $IdPuntoCarga, $idEspecialidadServicio, $AtencionId, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmAlmacenSeleccionarTodos() { 
		$data = self::DB()->select("EXEC farmAlmacenSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagCatalgoServicioDuracionAgregar($IdProducto, $DuracionEnMin, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagCatalgoServicioDuracionAgregar ?,?,?,?,?,?", [$IdProducto, $DuracionEnMin, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function His_EstadosCalidadAgregar($IdEstado, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC His_EstadosCalidadAgregar ?,?,?", [$IdEstado, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoSeleccionPorAlmacenProductosIngresados($FechaInicio, $FechaFin, $idAlmacenDestino, $idAlmacenOrigen) { 
		$data = self::DB()->select("EXEC FarmMovimientoSeleccionPorAlmacenProductosIngresados ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacenDestino, $idAlmacenOrigen]); 
		return $data; 
	}

	public static function AtenInteListarPlanDesarrolloPacientePendientes($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanDesarrolloPacientePendientes ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarDxHospIngreso() { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarDxHospIngreso ", []); 
		return $data; 
	}

	public static function HIS_LotesConsultarRegistrosLotesPorIdEstablec($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC HIS_LotesConsultarRegistrosLotesPorIdEstablec ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function InteoProveedorSistemaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC InteoProveedorSistemaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmDevuelveSaldosSinLotesSegunAlmacen($IdAlmacen, $Orden, $Filtro) { 
		$data = self::DB()->select("EXEC farmDevuelveSaldosSinLotesSegunAlmacen ?,?,?", [$IdAlmacen, $Orden, $Filtro]); 
		return $data; 
	}

	public static function Sunasa_TramaPresSaludHospParto($FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC Sunasa_TramaPresSaludHospParto ?,?", [$FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function TiposAnestesiaSeleccionarPorId($IdAnestesia) { 
		$data = self::DB()->select("EXEC TiposAnestesiaSeleccionarPorId ?", [$IdAnestesia]); 
		return $data; 
	}

	public static function NotaCreditoDebitoTipoNotaAgregar($IdTipoNota, $TipoNota, $NroSerie, $NroDocumento, $NroDocumentoInicial, $NroDocumentoFinal, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoTipoNotaAgregar ?,?,?,?,?,?,?", [$IdTipoNota, $TipoNota, $NroSerie, $NroDocumento, $NroDocumentoInicial, $NroDocumentoFinal, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesSeleccionarPorIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function DisminuyeDevolucionesDePacientes($MovNumero, $MovTipo, $IdProducto) { 
		$data = self::DB()->select("EXEC DisminuyeDevolucionesDePacientes ?,?,?", [$MovNumero, $MovTipo, $IdProducto]); 
		return $data; 
	}

	public static function RecetaDetalleItemModificar($idReceta, $idItem, $DocumentoDespacho, $CantidadDespachada, $idComprobantePago, $idEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaDetalleItemModificar ?,?,?,?,?,?,?", [$idReceta, $idItem, $DocumentoDespacho, $CantidadDespachada, $idComprobantePago, $idEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxServicioxMQListar($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC pa_CQxServicioxMQListar ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function TiposCondicionAltaSeleccionarPorId($IdCondicionAlta) { 
		$data = self::DB()->select("EXEC TiposCondicionAltaSeleccionarPorId ?", [$IdCondicionAlta]); 
		return $data; 
	}

	public static function labResultadoXfechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC labResultadoXfechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PacientesFiltrarHistoriasParaAdmision($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC PacientesFiltrarHistoriasParaAdmision ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function SeleccionaCierreCajaInsumosTotales($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor, $SoloCredito) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaInsumosTotales ?,?,?,?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor, $SoloCredito]); 
		return $data; 
	}

	public static function HIS_DetalleDiagnosticoAgregar($IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleDiagnosticoAgregar ?,?,?,?,?", [$IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveSiElInventarioYaExiste($NroInventario) { 
		$data = self::DB()->select("EXEC DevuelveSiElInventarioYaExiste ?", [$NroInventario]); 
		return $data; 
	}

	public static function AtencionesEliminar($IdAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEliminar ?,?", [$IdAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposFinanciamientoSeleccionarSoloConPlan() { 
		$data = self::DB()->select("EXEC TiposFinanciamientoSeleccionarSoloConPlan ", []); 
		return $data; 
	}

	public static function LabOrdenConResultados($IdAnalisis, $IdMovimiento) { 
		$data = self::DB()->select("EXEC LabOrdenConResultados ?,?", [$IdAnalisis, $IdMovimiento]); 
		return $data; 
	}

	public static function LabResultadosPorItemsSeleccionarXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC LabResultadosPorItemsSeleccionarXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto($IdCuentaAtencion, $IdComprobantePago, $idOrdenPago, $idProducto, $lbEsNull) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesActualizaXidComprobIdOrdenIdProducto ?,?,?,?,?", [$IdCuentaAtencion, $IdComprobantePago, $idOrdenPago, $idProducto, $lbEsNull]); 
		return $data; 
	}

	public static function farmAlmacenSeleccionarPorId($idAlmacen) { 
		$data = self::DB()->select("EXEC farmAlmacenSeleccionarPorId ?", [$idAlmacen]); 
		return $data; 
	}

	public static function HistoriaUltimoServicioDondeEstubo($IdPaciente) { 
		$data = self::DB()->select("EXEC HistoriaUltimoServicioDondeEstubo ?", [$IdPaciente]); 
		return $data; 
	}

	public static function GruposIndicacionAltaSeleccionarPorId($IdIndicacionAlta) { 
		$data = self::DB()->select("EXEC GruposIndicacionAltaSeleccionarPorId ?", [$IdIndicacionAlta]); 
		return $data; 
	}

	public static function FarmActualizaSaldosPorProducto($lcEntradaSalida, $IdAlmacen, $IdProducto, $Lote, $FechaVencimiento, $Cantidad, $precio, $idTipoSalidaBienInsumo) { 
		$data = self::DB()->select("EXEC FarmActualizaSaldosPorProducto ?,?,?,?,?,?,?,?", [$lcEntradaSalida, $IdAlmacen, $IdProducto, $Lote, $FechaVencimiento, $Cantidad, $precio, $idTipoSalidaBienInsumo]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamFiltrarXmovNumeroProductoTFinanc($MovNumero, $IdProducto, $IdtipoFinanciamiento, $MovTipo) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamFiltrarXmovNumeroProductoTFinanc ?,?,?,?", [$MovNumero, $IdProducto, $IdtipoFinanciamiento, $MovTipo]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarDxHospEgreso() { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarDxHospEgreso ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospXidProductoOrdenadoXtipofinanciamiento($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospXidProductoOrdenadoXtipofinanciamiento ?", [$IdProducto]); 
		return $data; 
	}

	public static function InteoProveedorSistemaSeleccionarPorId($IdProveedorSistema) { 
		$data = self::DB()->select("EXEC InteoProveedorSistemaSeleccionarPorId ?", [$IdProveedorSistema]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Sunasa_TramaPresSaludHospitalizacionDxIngreso($IdAtencion) { 
		$data = self::DB()->select("EXEC Sunasa_TramaPresSaludHospitalizacionDxIngreso ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposAnestesiaModificar($IdAnestesia, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposAnestesiaModificar ?,?,?,?,?,?,?", [$IdAnestesia, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoDebitoSeleccionarPorId($IdNota) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoSeleccionarPorId ?", [$IdNota]); 
		return $data; 
	}

	public static function PacientesMenoresAunaEdad($ml_EdadMaxima) { 
		$data = self::DB()->select("EXEC PacientesMenoresAunaEdad ?", [$ml_EdadMaxima]); 
		return $data; 
	}

	public static function FactCatalogoServiciosGrupoAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosGrupoAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleItemEliminar($idReceta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaDetalleItemEliminar ?,?", [$idReceta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesSeleccionarPorFechasPuntoCarga($FechaInicio, $FechaFin, $idPuntoCarga, $idOrden) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesSeleccionarPorFechasPuntoCarga ?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $idOrden]); 
		return $data; 
	}

	public static function TiposCondicionAltaModificar($Descripcion, $IdCondicionAlta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionAltaModificar ?,?,?", [$Descripcion, $IdCondicionAlta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ReporteIngresosHospitalariosXfuente($idFuenteFinanciamiento, $diasEstancia, $FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC ReporteIngresosHospitalariosXfuente ?,?,?,?", [$idFuenteFinanciamiento, $diasEstancia, $FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function PacientesFiltrarConHistoriasTemporales($NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $dni, $FichaFamiliar) { 
		$data = self::DB()->select("EXEC PacientesFiltrarConHistoriasTemporales ?,?,?,?,?,?", [$NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $dni, $FichaFamiliar]); 
		return $data; 
	}

	public static function SeleccionaCierreCajaInsumosRedondeoAnulados($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaInsumosRedondeoAnulados ?,?,?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor]); 
		return $data; 
	}

	public static function CQxRegistroAnestesiologiaCabSeleccionarPorId($IdRegistroAnestesiologiaCab) { 
		$data = self::DB()->select("EXEC CQxRegistroAnestesiologiaCabSeleccionarPorId ?", [$IdRegistroAnestesiologiaCab]); 
		return $data; 
	}

	public static function ServicioUsaGalenHos($IdServicio) { 
		$data = self::DB()->select("EXEC ServicioUsaGalenHos ?", [$IdServicio]); 
		return $data; 
	}

	public static function HIS_ProgMedEstMRxMedicoMesYanio($IdEstablecimiento, $IdServicio, $IdMedico, $IdMes, $Anio, $IdTurno) { 
		$data = self::DB()->select("EXEC HIS_ProgMedEstMRxMedicoMesYanio ?,?,?,?,?,?", [$IdEstablecimiento, $IdServicio, $IdMedico, $IdMes, $Anio, $IdTurno]); 
		return $data; 
	}

	public static function TiposFinanciamientoSeleccionarPorId($IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC TiposFinanciamientoSeleccionarPorId ?", [$IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function LabMovimientoSeleccionarPorFechasPuntoCargaSalidas($FechaInicio, $FechaFin, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC LabMovimientoSeleccionarPorFechasPuntoCargaSalidas ?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga]); 
		return $data; 
	}

	public static function ProcedimientosFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC ProcedimientosFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ActualizaFacturacionPaquetesYCajaComprobantesPagoIdNull($IdComprobantePago, $IdOrdenPago, $IdProducto) { 
		$data = self::DB()->select("EXEC ActualizaFacturacionPaquetesYCajaComprobantesPagoIdNull ?,?,?", [$IdComprobantePago, $IdOrdenPago, $IdProducto]); 
		return $data; 
	}

	public static function FarmAlmacenObtieneCodigoSismed($idTipoSuministro) { 
		$data = self::DB()->select("EXEC FarmAlmacenObtieneCodigoSismed ?", [$idTipoSuministro]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoXidCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoXidCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function GruposIndicacionAltaModificar($IdIndicacionAlta, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC GruposIndicacionAltaModificar ?,?,?,?,?,?,?", [$IdIndicacionAlta, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmActualizaSaldosMensualRS($lcEntradaSalida, $IdAlmacen, $IdProducto, $Cantidad, $FechaMov, $Lote, $FechaVencimiento, $precio, $idTipoSalidaBienInsumo) { 
		$data = self::DB()->select("EXEC FarmActualizaSaldosMensualRS ?,?,?,?,?,?,?,?,?", [$lcEntradaSalida, $IdAlmacen, $IdProducto, $Cantidad, $FechaMov, $Lote, $FechaVencimiento, $precio, $idTipoSalidaBienInsumo]); 
		return $data; 
	}

	public static function AtenInteListarPlanCrecimientoPacientePendientes($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanCrecimientoPacientePendientes ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarDxHospComplicaciones() { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarDxHospComplicaciones ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospXidProducto($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospXidProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function InteoProveedorSistemaModificar($IdProveedorSistema, $ProveedorSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoProveedorSistemaModificar ?,?,?,?,?,?", [$IdProveedorSistema, $ProveedorSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioAgregar($IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaLab, $idPersonaRecoge, $idDiagnostico, $EsDiagnosticoDefinitivo, $OrdenaPrueba, $Paciente, $IdTipoSexo, $FechaNacimiento, $eo_fum, $Eo_EG, $colegiatura, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaLab, $idPersonaRecoge, $idDiagnostico, $EsDiagnosticoDefinitivo, $OrdenaPrueba, $Paciente, $IdTipoSexo, $FechaNacimiento, $eo_fum, $Eo_EG, $colegiatura, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Sunasa_TramaPresSaludHospitalizacionDxAlta($IdAtencion) { 
		$data = self::DB()->select("EXEC Sunasa_TramaPresSaludHospitalizacionDxAlta ?", [$IdAtencion]); 
		return $data; 
	}

	public static function PaisesModificarCodigo($IdPais, $Codigo) { 
		$data = self::DB()->select("EXEC PaisesModificarCodigo ?,?", [$IdPais, $Codigo]); 
		return $data; 
	}

	public static function NotaCreditoRegistrosTotalesPorNumero($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC NotaCreditoRegistrosTotalesPorNumero ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function ProcedimientosXpaciente($lnIdPaciente) { 
		$data = self::DB()->select("EXEC ProcedimientosXpaciente ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function HIS_ConsultarEstadosLote() { 
		$data = self::DB()->select("EXEC HIS_ConsultarEstadosLote ", []); 
		return $data; 
	}

	public static function RecetaDetalleItemAgregar($idReceta, $idItem, $DocumentoDespacho, $CantidadDespachada, $idComprobantePago, $idEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaDetalleItemAgregar ?,?,?,?,?,?,?", [$idReceta, $idItem, $DocumentoDespacho, $CantidadDespachada, $idComprobantePago, $idEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesSeleccionarPorFechasPtoInsumos($FechaInicio, $FechaFin, $idPuntoCarga, $idOrden) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesSeleccionarPorFechasPtoInsumos ?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $idOrden]); 
		return $data; 
	}

	public static function TiposCondicionAltaEliminar($IdCondicionAlta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionAltaEliminar ?,?", [$IdCondicionAlta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasNOexistentes() { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasNOexistentes ", []); 
		return $data; 
	}

	public static function PacientesFiltrarConHistoriasDefinitivas($NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $dni, $FichaFamiliar) { 
		$data = self::DB()->select("EXEC PacientesFiltrarConHistoriasDefinitivas ?,?,?,?,?,?", [$NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $dni, $FichaFamiliar]); 
		return $data; 
	}

	public static function SeleccionaCierreCajaInsumosRedondeo($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaInsumosRedondeo ?,?,?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor]); 
		return $data; 
	}

	public static function CQxRegistroAnestesiologiaCabModificar($IdRegistroAnestesiologiaCab, $IdDiagnosticoPostOperatorio, $Observaciones, $IdTiposDestinoOperacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRegistroAnestesiologiaCabModificar ?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $IdDiagnosticoPostOperatorio, $Observaciones, $IdTiposDestinoOperacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaAutomatica($IdReceta) { 
		$data = self::DB()->select("EXEC RecetaAutomatica ?", [$IdReceta]); 
		return $data; 
	}

	public static function CREATE_OR_UPDATE_FILIACIONSIS($idSiasis, $Codigo, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $AfiliacionNroIntegrante, $DocumentoTipo, $CodigoEstablAdscripcion, $AfiliacionFecha, $Paterno, $Materno, $Pnombre, $Onombres, $Genero, $Fnacimiento, $IdDistritoDomicilio, $Estado, $Fbaja, $DocumentoNumero, $MotivoBaja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CREATE_OR_UPDATE_FILIACIONSIS ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idSiasis, $Codigo, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $AfiliacionNroIntegrante, $DocumentoTipo, $CodigoEstablAdscripcion, $AfiliacionFecha, $Paterno, $Materno, $Pnombre, $Onombres, $Genero, $Fnacimiento, $IdDistritoDomicilio, $Estado, $Fbaja, $DocumentoNumero, $MotivoBaja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ProgMedEstMRSeleccionarPorId($IdHisProgMedEstMR) { 
		$data = self::DB()->select("EXEC HIS_ProgMedEstMRSeleccionarPorId ?", [$IdHisProgMedEstMR]); 
		return $data; 
	}

	public static function TiposFinanciamientoSeleccionarParaCaja() { 
		$data = self::DB()->select("EXEC TiposFinanciamientoSeleccionarParaCaja ", []); 
		return $data; 
	}

	public static function LabMovimientoSeleccionarPorFechasPuntoCargaIngresos($FechaInicio, $FechaFin, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC LabMovimientoSeleccionarPorFechasPuntoCargaIngresos ?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga]); 
		return $data; 
	}

	public static function ProcedimientosEliminar($IdProcedimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProcedimientosEliminar ?,?", [$IdProcedimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ActualizaFacturacionPaquetesYCajaComprobantesPago($AtencionId, $IdComprobantePago, $IdOrdenPago, $IdProducto, $IdPaciente) { 
		$data = self::DB()->select("EXEC ActualizaFacturacionPaquetesYCajaComprobantesPago ?,?,?,?,?", [$AtencionId, $IdComprobantePago, $IdOrdenPago, $IdProducto, $IdPaciente]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarParaModificacionDeCuentaBienesInsumos($lIdEmpleadoActual, $lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarParaModificacionDeCuentaBienesInsumos ?,?", [$lIdEmpleadoActual, $lIdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposCondicionPacienteCondicionAlEstablecimientoYservicio($IdPaciente, $ldFechaIngreso, $IdAtencion) { 
		$data = self::DB()->select("EXEC TiposCondicionPacienteCondicionAlEstablecimientoYservicio ?,?,?", [$IdPaciente, $ldFechaIngreso, $IdAtencion]); 
		return $data; 
	}

	public static function GruposIndicacionAltaEliminar($IdIndicacionAlta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC GruposIndicacionAltaEliminar ?,?", [$IdIndicacionAlta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmActualizaSaldosMensual($lcEntradaSalida, $IdAlmacen, $IdProducto, $Cantidad, $FechaMov, $Lote, $FechaVencimiento, $precio, $idTipoSalidaBienInsumo) { 
		$data = self::DB()->select("EXEC FarmActualizaSaldosMensual ?,?,?,?,?,?,?,?,?", [$lcEntradaSalida, $IdAlmacen, $IdProducto, $Cantidad, $FechaMov, $Lote, $FechaVencimiento, $precio, $idTipoSalidaBienInsumo]); 
		return $data; 
	}

	public static function ServicioSeUsanModulosPerinatalyMaterno($IdCita) { 
		$data = self::DB()->select("EXEC ServicioSeUsanModulosPerinatalyMaterno ?", [$IdCita]); 
		return $data; 
	}

	public static function SubclasificacionDiagnosticosSeleccionarDxConsultaExterna() { 
		$data = self::DB()->select("EXEC SubclasificacionDiagnosticosSeleccionarDxConsultaExterna ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospSeleccionarPorIdYtipoFinanciamiento($idProducto, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospSeleccionarPorIdYtipoFinanciamiento ?,?", [$idProducto, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function InteoProveedorSistemaEliminar($IdProveedorSistema, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoProveedorSistemaEliminar ?,?", [$IdProveedorSistema, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoCPTSeleccionarPorFechas($FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC LabMovimientoCPTSeleccionarPorFechas ?,?", [$FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function Sunasa_TramaEmisionCitas($FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC Sunasa_TramaEmisionCitas ?,?", [$FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function PaisesModificar($Nombre, $IdPais, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PaisesModificar ?,?,?", [$Nombre, $IdPais, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoFarmNotaIngreso($DocumentoNumero) { 
		$data = self::DB()->select("EXEC NotaCreditoFarmNotaIngreso ?", [$DocumentoNumero]); 
		return $data; 
	}

	public static function ProcedimientosSeleccionarPorCodigo($CodigoCpt) { 
		$data = self::DB()->select("EXEC ProcedimientosSeleccionarPorCodigo ?", [$CodigoCpt]); 
		return $data; 
	}

	public static function EstadosCamaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EstadosCamaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function RecetaDetalleSoloFarmaciaSeleccionarXidCuentaAtencion($idCuentaAtencion, $SoloRegistradasYnoDespachadas) { 
		$data = self::DB()->select("EXEC RecetaDetalleSoloFarmaciaSeleccionarXidCuentaAtencion ?,?", [$idCuentaAtencion, $SoloRegistradasYnoDespachadas]); 
		return $data; 
	}

	public static function HistoriaPagoCita($IdAtencion, $Motivo) { 
		$data = self::DB()->select("EXEC HistoriaPagoCita ?,?", [$IdAtencion, $Motivo]); 
		return $data; 
	}

	public static function TiposCondicionAltaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionAltaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasNOexistentes() { 
		$data = self::DB()->select("EXEC CitasNOexistentes ", []); 
		return $data; 
	}

	public static function PacientesFiltraPorNroDocumentoYtipo($nroDocumento, $idDocIdentidad) { 
		$data = self::DB()->select("EXEC PacientesFiltraPorNroDocumentoYtipo ?,?", [$nroDocumento, $idDocIdentidad]); 
		return $data; 
	}

	public static function SeleccionaCierreCajaInsumos($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor, $SoloCredito) { 
		$data = self::DB()->select("EXEC SeleccionaCierreCajaInsumos ?,?,?,?,?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idCajero, $idTComprobante, $idFarmacia, $idVendedor, $SoloCredito]); 
		return $data; 
	}

	public static function CQxRegistroAnestesiologiaCabEliminar($IdRegistroAnestesiologiaCab, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRegistroAnestesiologiaCabEliminar ?,?", [$IdRegistroAnestesiologiaCab, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioDevolucionesSeleccionarPorIdOrdenIdProducto($idOrden, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioDevolucionesSeleccionarPorIdOrdenIdProducto ?,?", [$idOrden, $idProducto]); 
		return $data; 
	}

	public static function HIS_ProgMedEstMRporMedicoEstablecFecha($IdMedico, $IdEstablecimiento, $Anio, $Mes) { 
		$data = self::DB()->select("EXEC HIS_ProgMedEstMRporMedicoEstablecFecha ?,?,?,?", [$IdMedico, $IdEstablecimiento, $Anio, $Mes]); 
		return $data; 
	}

	public static function TiposFormatosCQxModificar($IdFormatosCQx, $Descripcion, $IdRolesCQx, $Objeto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposFormatosCQxModificar ?,?,?,?,?,?,?,?,?", [$IdFormatosCQx, $Descripcion, $IdRolesCQx, $Objeto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoSalidasXidMovimiento($IdMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoSalidasXidMovimiento ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function ProcedimientosAgregar($EdadMinDias, $IdProducto, $IdTipoSexo, $DescripcionOPCS, $CodigoOPCS, $EdadMaxDias, $Restriccion, $CodigoCPT2004, $CodigoCPT99, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProcedimientosAgregar ?,?,?,?,?,?,?,?,?,?,?", [$EdadMinDias, $IdProducto, $IdTipoSexo, $DescripcionOPCS, $CodigoOPCS, $EdadMaxDias, $Restriccion, $CodigoCPT2004, $CodigoCPT99, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ActualizaFacturacionPaquetesEnCaso($IdMovimiento, $IdProducto, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC ActualizaFacturacionPaquetesEnCaso ?,?,?", [$IdMovimiento, $IdProducto, $IdComprobantePago]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarParaExoneracionBienesInsumos($lIdEmpleadoActual, $lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarParaExoneracionBienesInsumos ?,?", [$lIdEmpleadoActual, $lIdCuentaAtencion]); 
		return $data; 
	}

	public static function sp_ici_mensual_cabecera_farm($idAlmacen, $pFechaInicio, $pFechaFin, $regenerar) { 
		$data = self::DB()->select("EXEC sp_ici_mensual_cabecera_farm ?,?,?,?", [$idAlmacen, $pFechaInicio, $pFechaFin, $regenerar]); 
		return $data; 
	}

	public static function farmMovimientoVentasDetalleXidProducto($idProducto) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasDetalleXidProducto ?", [$idProducto]); 
		return $data; 
	}

	public static function GruposIndicacionAltaAgregar($Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC GruposIndicacionAltaAgregar ?,?,?,?,?,?", [$Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionReembolsosAgregar($idFactReembolso, $idCuentaAtencion, $ConsumoPorReembolsar, $ReembolsoPorPagar, $ReembolsoPagadoFarmacia, $ReembolsoPagadoServicio, $IdReembolsosAnteriores, $idDiagnostico, $NroReferenciaDestino, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosAgregar ?,?,?,?,?,?,?,?,?,?", [$idFactReembolso, $idCuentaAtencion, $ConsumoPorReembolsar, $ReembolsoPorPagar, $ReembolsoPagadoFarmacia, $ReembolsoPagadoServicio, $IdReembolsosAnteriores, $idDiagnostico, $NroReferenciaDestino, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaDevolucionesSeleccionarPorId($idDevolucion) { 
		$data = self::DB()->select("EXEC CajaDevolucionesSeleccionarPorId ?", [$idDevolucion]); 
		return $data; 
	}

	public static function TiposMotivoAtencionEmergenciaSeleccionarPorIdTriaje($IdMotivoAtencionEmergencia) { 
		$data = self::DB()->select("EXEC TiposMotivoAtencionEmergenciaSeleccionarPorIdTriaje ?", [$IdMotivoAtencionEmergencia]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospSeleccionarPorIdTipoFinanciamientoIdProducto($IdProducto, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospSeleccionarPorIdTipoFinanciamientoIdProducto ?,?", [$IdProducto, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function InteoProveedorSistemaAgregar($ProveedorSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteoProveedorSistemaAgregar ?,?,?,?,?", [$ProveedorSistema, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoCPTModificar($idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoCPTModificar ?,?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TriajeEmergenciaListarPorId($IdTriajeEmergencia) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaListarPorId ?", [$IdTriajeEmergencia]); 
		return $data; 
	}

	public static function PaisesFiltrarTodos() { 
		$data = self::DB()->select("EXEC PaisesFiltrarTodos ", []); 
		return $data; 
	}

	public static function NotaCreditoDevueltosPorNumYFecha($NroSerie, $NroDocumento, $FDesde, $FHasta) { 
		$data = self::DB()->select("EXEC NotaCreditoDevueltosPorNumYFecha ?,?,?,?", [$NroSerie, $NroDocumento, $FDesde, $FHasta]); 
		return $data; 
	}

	public static function his_historicoAtencionesSeleccionarPorId($idPaciente) { 
		$data = self::DB()->select("EXEC his_historicoAtencionesSeleccionarPorId ?", [$idPaciente]); 
		return $data; 
	}

	public static function TipoFinanciamientosParaCatalogoBienes() { 
		$data = self::DB()->select("EXEC TipoFinanciamientosParaCatalogoBienes ", []); 
		return $data; 
	}

	public static function ConsumoMedicamentosPorIdAntencionConSeguroYparticular($IdAtencion) { 
		$data = self::DB()->select("EXEC ConsumoMedicamentosPorIdAntencionConSeguroYparticular ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposCondicionOcupacionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCondicionOcupacionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaNoLlegaAlArchivoClinico($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaNoLlegaAlArchivoClinico ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PacientesFiltraPorApellidosYnombre($ap, $am, $PN) { 
		$data = self::DB()->select("EXEC PacientesFiltraPorApellidosYnombre ?,?,?", [$ap, $am, $PN]); 
		return $data; 
	}

	public static function ReportDiarioDeCaja($Estados) { 
		$data = self::DB()->select("EXEC ReportDiarioDeCaja ?", [$Estados]); 
		return $data; 
	}

	public static function CQxRegistroAnestesiologiaCabAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $IdTiposDestinoOperacion, $IdDiagnosticoPostOperatorio, $Fecha, $Hora, $Observaciones, $NroRegistroAnestesiologia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRegistroAnestesiologiaCabAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $IdTiposDestinoOperacion, $IdDiagnosticoPostOperatorio, $Fecha, $Hora, $Observaciones, $NroRegistroAnestesiologia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioDevolucionesSeleccionarPorId($idOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioDevolucionesSeleccionarPorId ?", [$idOrden]); 
		return $data; 
	}

	public static function HIS_ProgMedEstMRporMedicoAnioMes($IdMedico, $ms_Fecha) { 
		$data = self::DB()->select("EXEC HIS_ProgMedEstMRporMedicoAnioMes ?,?", [$IdMedico, $ms_Fecha]); 
		return $data; 
	}

	public static function TiposFormatosCQxEliminar($IdFormatosCQx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposFormatosCQxEliminar ?,?", [$IdFormatosCQx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoSalidasSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoSalidasSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function FactPuntosCargaSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC FactPuntosCargaSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function ActualizaFacturacionPaquetePorProductoYComprobante($IdProducto, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC ActualizaFacturacionPaquetePorProductoYComprobante ?,?", [$IdProducto, $IdComprobantePago]); 
		return $data; 
	}

	public static function EmpleadosRetornaLoginUsuario($idCodigoUsuario) { 
		$data = self::DB()->select("EXEC EmpleadosRetornaLoginUsuario ?", [$idCodigoUsuario]); 
		return $data; 
	}

	public static function sp_ici_mensual($fecha, $formatoFechaServidor, $regenerar) { 
		$data = self::DB()->select("EXEC sp_ici_mensual ?,?,?", [$fecha, $formatoFechaServidor, $regenerar]); 
		return $data; 
	}

	public static function farmMovimientoVentasDetalleXcuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasDetalleXcuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FuentesFinanciamientoTarifasSeleccionarPorIdFuenteFinanciamiento($IdFuenteFinanciamiento, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoTarifasSeleccionarPorIdFuenteFinanciamiento ?,?", [$IdFuenteFinanciamiento, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function farmMovimientoDetalleSumaTotales($ldFechaInicial, $ldFechaFinal) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleSumaTotales ?,?", [$ldFechaInicial, $ldFechaFinal]); 
		return $data; 
	}

	public static function CajaDevolucionesPorFechasUsuario($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaDevolucionesPorFechasUsuario ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function TiposMotivoAtencionEmergenciaSeleccionarPorId($IdMotivoAtencionEmergencia) { 
		$data = self::DB()->select("EXEC TiposMotivoAtencionEmergenciaSeleccionarPorId ?", [$IdMotivoAtencionEmergencia]); 
		return $data; 
	}

	public static function sp_CqxFactOrdenServicioSeleccionarPorIdPaciente($idPaciente) { 
		$data = self::DB()->select("EXEC sp_CqxFactOrdenServicioSeleccionarPorIdPaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function ActualizaIdServicioNULL($IdServicioPaciente, $IdOrden) { 
		$data = self::DB()->select("EXEC ActualizaIdServicioNULL ?,?", [$IdServicioPaciente, $IdOrden]); 
		return $data; 
	}

	public static function LabMovimientoCPTEliminar($idMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoCPTEliminar ?,?", [$idMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TramaPrestacionesSaludHospPartoDx($IdAtencion) { 
		$data = self::DB()->select("EXEC TramaPrestacionesSaludHospPartoDx ?", [$IdAtencion]); 
		return $data; 
	}

	public static function PaisesEliminar($IdPais, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PaisesEliminar ?,?", [$IdPais, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoParaSunatPorNumYFecha($FDesde, $FHasta, $nSerie, $nDocumento) { 
		$data = self::DB()->select("EXEC NotaCreditoParaSunatPorNumYFecha ?,?,?,?", [$FDesde, $FHasta, $nSerie, $nDocumento]); 
		return $data; 
	}

	public static function his_historicoAtencionesModificar($idPaciente, $fecha, $diagnost, $cpt, $ups, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC his_historicoAtencionesModificar ?,?,?,?,?,?", [$idPaciente, $fecha, $diagnost, $cpt, $ups, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function tempMovimientosInsertar($IdMovimiento, $lIdUsuario) { 
		$data = self::DB()->select("EXEC tempMovimientosInsertar ?,?", [$IdMovimiento, $lIdUsuario]); 
		return $data; 
	}

	public static function ProControlesSeleccionarPorId($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProControlesSeleccionarPorId ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function ConsumoCptEnLaboratorioPorIdAntencionParaParticulares($IdAtencion) { 
		$data = self::DB()->select("EXEC ConsumoCptEnLaboratorioPorIdAntencionParaParticulares ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposCondicionOcupacionSeleccionarPorId($IdCondicionOcupacion) { 
		$data = self::DB()->select("EXEC TiposCondicionOcupacionSeleccionarPorId ?", [$IdCondicionOcupacion]); 
		return $data; 
	}

	public static function farmMovimientoFiltrarXfechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC farmMovimientoFiltrarXfechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PerinatalCatalogoCie10SeleccionarTodoporIdModulo($IdModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCie10SeleccionarTodoporIdModulo ?", [$IdModulo]); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaSolicitud($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaSolicitud ?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde]); 
		return $data; 
	}

	public static function FacturacionBienesPagosXCuenta($ml_idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosXCuenta ?", [$ml_idCuentaAtencion]); 
		return $data; 
	}

	public static function FacturacionServicioDevolucionesModificar($idOrden, $idProducto, $CantidadAdevolver, $IdComprobantePago, $idEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioDevolucionesModificar ?,?,?,?,?,?,?,?", [$idOrden, $idProducto, $CantidadAdevolver, $IdComprobantePago, $idEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ProgMedEstMRModificar($IdHisProgMedEstMR, $IdMedico, $IdServicio, $IdEstablecimiento, $FechaProgramada, $IdTurno, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_ProgMedEstMRModificar ?,?,?,?,?,?,?", [$IdHisProgMedEstMR, $IdMedico, $IdServicio, $IdEstablecimiento, $FechaProgramada, $IdTurno, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposFormatosCQxAgregar($Descripcion, $IdRolesCQx, $Objeto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposFormatosCQxAgregar ?,?,?,?,?,?,?,?", [$Descripcion, $IdRolesCQx, $Objeto, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoSalidasModificar($IdMovimiento, $IdResponsable, $IdMotivoSalida, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoSalidasModificar ?,?,?,?", [$IdMovimiento, $IdResponsable, $IdMotivoSalida, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactPuntosCargaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC FactPuntosCargaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function ServiciosFacturadosPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC ServiciosFacturadosPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function EmpleadosObtenerDatosDigitador($ml_idUsuario) { 
		$data = self::DB()->select("EXEC EmpleadosObtenerDatosDigitador ?", [$ml_idUsuario]); 
		return $data; 
	}

	public static function farmMovimientoVentasDetalleSeleccionarXidCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasDetalleSeleccionarXidCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FiltrarFactCatalogoPaqueteXtipoPaquete($tipoPaquete, $descripcion) { 
		$data = self::DB()->select("EXEC FiltrarFactCatalogoPaqueteXtipoPaquete ?,?", [$tipoPaquete, $descripcion]); 
		return $data; 
	}

	public static function FarmMovimientoDetalleSeleccionarXcodigo($codigo) { 
		$data = self::DB()->select("EXEC FarmMovimientoDetalleSeleccionarXcodigo ?", [$codigo]); 
		return $data; 
	}

	public static function CajaDevolucionesModificar($idDevolucion, $idComprobantePago, $montoDevuelto, $montoTotal, $fechaDevolucion, $idUsuario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaDevolucionesModificar ?,?,?,?,?,?,?", [$idDevolucion, $idComprobantePago, $montoDevuelto, $montoTotal, $fechaDevolucion, $idUsuario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposMotivoAtencionEmergenciaModificar($IdMotivoAtencionEmergencia, $Descripcion, $IdPrioridadEmergencia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposMotivoAtencionEmergenciaModificar ?,?,?,?,?,?,?,?", [$IdMotivoAtencionEmergencia, $Descripcion, $IdPrioridadEmergencia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SP_CQx_OrdenOperatoria_SeleccionarPorId($IdPaciente) { 
		$data = self::DB()->select("EXEC SP_CQx_OrdenOperatoria_SeleccionarPorId ?", [$IdPaciente]); 
		return $data; 
	}

	public static function a_categoriaeessSeleccionarPorCatAbreviatura($Cat_Abreviatura) { 
		$data = self::DB()->select("EXEC a_categoriaeessSeleccionarPorCatAbreviatura ?", [$Cat_Abreviatura]); 
		return $data; 
	}

	public static function LabMovimientoCPTAgregar($idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoCPTAgregar ?,?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $cantidad, $precio, $importe, $ResultadoAutomatico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxRutaDetSelPorOrdenOperatoria($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC CQxRutaDetSelPorOrdenOperatoria ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function NotaCreditoRegistrosTotalesPorNumYFecha($NroSerie, $NroDocumento, $RazonSocial, $FDesde, $FHasta) { 
		$data = self::DB()->select("EXEC NotaCreditoRegistrosTotalesPorNumYFecha ?,?,?,?,?", [$NroSerie, $NroDocumento, $RazonSocial, $FDesde, $FHasta]); 
		return $data; 
	}

	public static function his_historicoAtencionesEliminarTodas() { 
		$data = self::DB()->select("EXEC his_historicoAtencionesEliminarTodas ", []); 
		return $data; 
	}

	public static function tempMovimientosEliminarXidUsuario($lIdUsuario) { 
		$data = self::DB()->select("EXEC tempMovimientosEliminarXidUsuario ?", [$lIdUsuario]); 
		return $data; 
	}

	public static function ProControlesModificar($IdPrograma, $IdProCabecera, $IdControl, $IdAtencion, $FechaControl, $ControlOtroEESS, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProControlesModificar ?,?,?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdAtencion, $FechaControl, $ControlOtroEESS, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ConsumoCptEnLaboratorioPorIdAntencionConSeguro($IdAtencion) { 
		$data = self::DB()->select("EXEC ConsumoCptEnLaboratorioPorIdAntencionConSeguro ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposCondicionOcupacionModificar($Descripcion, $IdCondicionOcupacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionOcupacionModificar ?,?,?", [$Descripcion, $IdCondicionOcupacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoFiltrarIntervSanitaria($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC farmMovimientoFiltrarIntervSanitaria ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PerinatalCatalogoCie10SeleccionarPorIdModulo($IdModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCie10SeleccionarPorIdModulo ?", [$IdModulo]); 
		return $data; 
	}

	public static function RepFiltrarHistoriaSolicitadasFechaSolDesdeHasta($IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde, $FechaSolicitudHasta) { 
		$data = self::DB()->select("EXEC RepFiltrarHistoriaSolicitadasFechaSolDesdeHasta ?,?,?,?,?,?", [$IdResponsable, $IdTipoServicio, $SeleccionaFilaParametro231, $IncluyeHistoriasQueSalieron, $FechaSolicitudDesde, $FechaSolicitudHasta]); 
		return $data; 
	}

	public static function FacturacionBienesPagosSeleccionarPorMovnumeroIdProducto($MovNumero, $MovTipo, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosSeleccionarPorMovnumeroIdProducto ?,?,?", [$MovNumero, $MovTipo, $idProducto]); 
		return $data; 
	}

	public static function FacturacionServicioDevolucionesEliminar($idOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioDevolucionesEliminar ?,?", [$idOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ProgMedEstMREliminar($IdHisProgMedEstMR, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_ProgMedEstMREliminar ?,?", [$IdHisProgMedEstMR, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SunasaTiposRegimenSeleccionarTodos() { 
		$data = self::DB()->select("EXEC SunasaTiposRegimenSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabMovimientoSalidasEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoSalidasEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaGestionFiltrar($lcFiltro1, $lcFiltro2) { 
		$data = self::DB()->select("EXEC CajaGestionFiltrar ?,?", [$lcFiltro1, $lcFiltro2]); 
		return $data; 
	}

	public static function AtenInteListarPlanCrecimientoPacienteDet($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanCrecimientoPacienteDet ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function EmpleadosObtenerConElMismoDNI($lnIdTipoDocumento, $lcDNI) { 
		$data = self::DB()->select("EXEC EmpleadosObtenerConElMismoDNI ?,?", [$lnIdTipoDocumento, $lcDNI]); 
		return $data; 
	}

	public static function HGJ_SP_REPROGRAMACION_CITA_CORREGIR($IdMedico, $nroCuenta, $fechaCita, $horaInicioCita, $horaFinCita, $tipoProducto, $IdEmpleado) { 
		$data = self::DB()->select("EXEC HGJ_SP_REPROGRAMACION_CITA_CORREGIR ?,?,?,?,?,?,?", [$IdMedico, $nroCuenta, $fechaCita, $horaInicioCita, $horaFinCita, $tipoProducto, $IdEmpleado]); 
		return $data; 
	}

	public static function HIS_TurnosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC HIS_TurnosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function farmMovimientoDetalleSeleccionarSalidasXitem($MovNumeroS, $IdProducto) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleSeleccionarSalidasXitem ?,?", [$MovNumeroS, $IdProducto]); 
		return $data; 
	}

	public static function CajaDevolucionesFiltrar($IdComprobante, $ApellidoPaterno, $ApellidoMaterno, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaDevolucionesFiltrar ?,?,?,?,?", [$IdComprobante, $ApellidoPaterno, $ApellidoMaterno, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function TiposMotivoAtencionSeleccionarPorId($IdMotivoAtencionEmergencia) { 
		$data = self::DB()->select("EXEC TiposMotivoAtencionSeleccionarPorId ?", [$IdMotivoAtencionEmergencia]); 
		return $data; 
	}

	public static function SP_CQx_Insertar_OrdenOperatoria($IdPaciente) { 
		$data = self::DB()->select("EXEC SP_CQx_Insertar_OrdenOperatoria ?", [$IdPaciente]); 
		return $data; 
	}

	public static function EmpleadosLugarDeTrabajoEliminar($IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosLugarDeTrabajoEliminar ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function farmMovimientoDetalleEliminar($MovNumero, $MovTipo, $idProducto, $lote, $FechaVencimiento, $idTipoSalidaBienInsumo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleEliminar ?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $lote, $FechaVencimiento, $idTipoSalidaBienInsumo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxRutaDetSeleccionarPorId($IdRutaDet) { 
		$data = self::DB()->select("EXEC CQxRutaDetSeleccionarPorId ?", [$IdRutaDet]); 
		return $data; 
	}

	public static function NotaCreditoDebitoSeleccionarPorNroSerie($NroSerie, $IdTipoComprobante) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoSeleccionarPorNroSerie ?,?", [$NroSerie, $IdTipoComprobante]); 
		return $data; 
	}

	public static function his_historicoAtencionesEliminar($idPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC his_historicoAtencionesEliminar ?,?", [$idPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SVGEstructuraSeleccionarPorId($Tipo, $Codigo) { 
		$data = self::DB()->select("EXEC SVGEstructuraSeleccionarPorId ?,?", [$Tipo, $Codigo]); 
		return $data; 
	}

	public static function ProSeleccionarControlesAnteriores($IdPrograma, $IdProCabecera, $IdControlSeleccionado) { 
		$data = self::DB()->select("EXEC ProSeleccionarControlesAnteriores ?,?,?", [$IdPrograma, $IdProCabecera, $IdControlSeleccionado]); 
		return $data; 
	}

	public static function ConsumoCptEnImagenesPorIdAntencionParaParticulares($IdAtencion) { 
		$data = self::DB()->select("EXEC ConsumoCptEnImagenesPorIdAntencionParaParticulares ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposCondicionOcupacionEliminar($IdCondicionOcupacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionOcupacionEliminar ?,?", [$IdCondicionOcupacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmDevuelveMovimientosParaICIeIDIPorTproducto($FechaInicio, $FechaFin, $idAlmacen, $movTipo) { 
		$data = self::DB()->select("EXEC farmDevuelveMovimientosParaICIeIDIPorTproducto ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacen, $movTipo]); 
		return $data; 
	}

	public static function PerinatalCatalogoCie10ModificarCodigoHis($IdModulo, $IdLista, $IdDiagnostico, $CodigoHIS) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCie10ModificarCodigoHis ?,?,?,?", [$IdModulo, $IdLista, $IdDiagnostico, $CodigoHIS]); 
		return $data; 
	}

	public static function FacturacionServiciosSeleccionarPorId($IdFacturacionServicio) { 
		$data = self::DB()->select("EXEC FacturacionServiciosSeleccionarPorId ?", [$IdFacturacionServicio]); 
		return $data; 
	}

	public static function FacturacionBienesPagosSeleccionarPorMovnumero($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosSeleccionarPorMovnumero ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function FacturacionServicioDevolucionesAgregar($idOrden, $idProducto, $CantidadAdevolver, $IdComprobantePago, $idEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioDevolucionesAgregar ?,?,?,?,?,?,?,?", [$idOrden, $idProducto, $CantidadAdevolver, $IdComprobantePago, $idEstadoDevolucion, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ProgMedEstMRAgregar($IdMedico, $IdServicio, $IdEstablecimiento, $FechaProgramada, $IdTurno, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_ProgMedEstMRAgregar ?,?,?,?,?,?", [$IdMedico, $IdServicio, $IdEstablecimiento, $FechaProgramada, $IdTurno, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposFormatosCQxSeleccionar() { 
		$data = self::DB()->select("EXEC TiposFormatosCQxSeleccionar ", []); 
		return $data; 
	}

	public static function LabMovimientoSalidasAgregar($IdMovimiento, $IdResponsable, $IdMotivoSalida, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoSalidasAgregar ?,?,?,?", [$IdMovimiento, $IdResponsable, $IdMotivoSalida, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaGestionSeleccionarXFiltroOrdenadoXFApertura($Filtro) { 
		$data = self::DB()->select("EXEC CajaGestionSeleccionarXFiltroOrdenadoXFApertura ?", [$Filtro]); 
		return $data; 
	}

	public static function AtenInteListarPlanDesarrolloPacienteDet($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenInteListarPlanDesarrolloPacienteDet ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function EmpleadosModificar($Usuario, $Clave, $FechaAlta, $FechaIngreso, $CodigoPlanilla, $DNI, $IdTipoEmpleado, $IdCondicionTrabajo, $Nombres, $ApellidoMaterno, $ApellidoPaterno, $IdEmpleado, $IdUsuarioAuditoria, $LoginEstado, $LoginPC, $FechaNacimiento, $idTipoDestacado, $IdEstablecimientoExterno, $HisCodigoDigitador, $ReniecAutorizado, $idTipoDocumento, $idSupervisor, $EsActivo) { 
		$data = self::DB()->select("EXEC EmpleadosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Usuario, $Clave, $FechaAlta, $FechaIngreso, $CodigoPlanilla, $DNI, $IdTipoEmpleado, $IdCondicionTrabajo, $Nombres, $ApellidoMaterno, $ApellidoPaterno, $IdEmpleado, $IdUsuarioAuditoria, $LoginEstado, $LoginPC, $FechaNacimiento, $idTipoDestacado, $IdEstablecimientoExterno, $HisCodigoDigitador, $ReniecAutorizado, $idTipoDocumento, $idSupervisor, $EsActivo]); 
		return $data; 
	}

	public static function ActualizaFechaEgresoEnCEparaLosQtienenDx($horaEgreso, $IdAtencion) { 
		$data = self::DB()->select("EXEC ActualizaFechaEgresoEnCEparaLosQtienenDx ?,?", [$horaEgreso, $IdAtencion]); 
		return $data; 
	}

	public static function HIS_TurnosSeleccionarPorId($IdHisTurno) { 
		$data = self::DB()->select("EXEC HIS_TurnosSeleccionarPorId ?", [$IdHisTurno]); 
		return $data; 
	}

	public static function farmMovimientoDetalleSeleccionarPorId($MovNumero) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleSeleccionarPorId ?", [$MovNumero]); 
		return $data; 
	}

	public static function CajaDevolucionesEliminar($idcomprobantepago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaDevolucionesEliminar ?,?", [$idcomprobantepago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposDestinoAtencionSoloSIS($lnIdTipoServicio) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionSoloSIS ?", [$lnIdTipoServicio]); 
		return $data; 
	}

	public static function Sp_CQx_Antecedentes_ListarHabitos($IdPaciente) { 
		$data = self::DB()->select("EXEC Sp_CQx_Antecedentes_ListarHabitos ?", [$IdPaciente]); 
		return $data; 
	}

	public static function EmpleadosLugarDeTrabajoAgregar($IdEmpleado, $IdLaboraArea, $IdLaboraSubArea) { 
		$data = self::DB()->select("EXEC EmpleadosLugarDeTrabajoAgregar ?,?,?", [$IdEmpleado, $IdLaboraArea, $IdLaboraSubArea]); 
		return $data; 
	}

	public static function farmMovimientoDetalleDevuelveSalidasSegunAlmacenProductoLote($idAlmacen, $idProducto, $lote, $fechaVencimiento) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleDevuelveSalidasSegunAlmacenProductoLote ?,?,?,?", [$idAlmacen, $idProducto, $lote, $fechaVencimiento]); 
		return $data; 
	}

	public static function CQxRutaDetModificar($IdRutaDet, $IdRuta, $IdOrdenOperatoria, $IdCuentaAtencion, $Fecha, $Hora, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRutaDetModificar ?,?,?,?,?,?,?,?,?,?,?", [$IdRutaDet, $IdRuta, $IdOrdenOperatoria, $IdCuentaAtencion, $Fecha, $Hora, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoConsultarOrdenServicio($IdComprobantePago) { 
		$data = self::DB()->select("EXEC NotaCreditoConsultarOrdenServicio ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function his_historicoAtencionesAgregar($idPaciente, $fecha, $diagnost, $cpt, $ups, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC his_historicoAtencionesAgregar ?,?,?,?,?,?", [$idPaciente, $fecha, $diagnost, $cpt, $ups, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TipoFinanciadorSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TipoFinanciadorSeleccionarTodos ", []); 
		return $data; 
	}

	public static function pa_CQxObtenerSala($sparam) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerSala ?", [$sparam]); 
		return $data; 
	}

	public static function ConsumoCptEnImagenesPorIdAntencionConSeguro($IdAtencion) { 
		$data = self::DB()->select("EXEC ConsumoCptEnImagenesPorIdAntencionConSeguro ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposCondicionOcupacionAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionOcupacionAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionAnulada($IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionAnulada ?,?,?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente]); 
		return $data; 
	}

	public static function PacientesSeleccionarXTipoNumeracionHistoriaClinica() { 
		$data = self::DB()->select("EXEC PacientesSeleccionarXTipoNumeracionHistoriaClinica ", []); 
		return $data; 
	}

	public static function FuentesFinanciamientoSegunFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoSegunFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function FacturacionBienesPagosSeleccionarPorId($IdOrden) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosSeleccionarPorId ?", [$IdOrden]); 
		return $data; 
	}

	public static function RecetasFarmaciaConSinDespachoXcuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC RecetasFarmaciaConSinDespachoXcuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function HisLotesXEstablecimientoyLote($idestablecimiento, $idhislote) { 
		$data = self::DB()->select("EXEC HisLotesXEstablecimientoyLote ?,?", [$idestablecimiento, $idhislote]); 
		return $data; 
	}

	public static function TiposFinanciamientoModificar($Descripcion, $IdTipoFinanciamiento, $esOficina, $esSalida, $SeIngresPrecios, $EsFarmacia, $idCajaTiposComprobante, $tipoVenta, $SeImprimeComprobante, $esFuenteFinanciamiento, $GeneraPago, $idTipoConcepto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposFinanciamientoModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$Descripcion, $IdTipoFinanciamiento, $esOficina, $esSalida, $SeIngresPrecios, $EsFarmacia, $idCajaTiposComprobante, $tipoVenta, $SeImprimeComprobante, $esFuenteFinanciamiento, $GeneraPago, $idTipoConcepto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasSeleccionarDisponiblesPorMedicoYFecha($IdMedico, $Fecha) { 
		$data = self::DB()->select("EXEC CitasSeleccionarDisponiblesPorMedicoYFecha ?,?", [$IdMedico, $Fecha]); 
		return $data; 
	}

	public static function MARJustificacionSeleccionarPorId($IdJustificacion) { 
		$data = self::DB()->select("EXEC MARJustificacionSeleccionarPorId ?", [$IdJustificacion]); 
		return $data; 
	}

	public static function AtenInteListarDesarrolloPacienteDetPorId($IdPlanIntegralPaciente, $IdPlanDesarrolloPaciente) { 
		$data = self::DB()->select("EXEC AtenInteListarDesarrolloPacienteDetPorId ?,?", [$IdPlanIntegralPaciente, $IdPlanDesarrolloPaciente]); 
		return $data; 
	}

	public static function EmpleadosDevuelveSoloServicioSocial() { 
		$data = self::DB()->select("EXEC EmpleadosDevuelveSoloServicioSocial ", []); 
		return $data; 
	}

	public static function usp_listar_ici_diario() { 
		$data = self::DB()->select("EXEC usp_listar_ici_diario ", []); 
		return $data; 
	}

	public static function AtencionesSeleccionarNroHistoriaClinicaNull() { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarNroHistoriaClinicaNull ", []); 
		return $data; 
	}

	public static function HIS_TurnosModificar($IdHisTurno, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TurnosModificar ?,?,?", [$IdHisTurno, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmaciaMuestraSaldosPorCodigo($lcCodigo) { 
		$data = self::DB()->select("EXEC FarmaciaMuestraSaldosPorCodigo ?", [$lcCodigo]); 
		return $data; 
	}

	public static function CajaDevolucionesConsultarTodos() { 
		$data = self::DB()->select("EXEC CajaDevolucionesConsultarTodos ", []); 
		return $data; 
	}

	public static function TiposDestinoAtencionSeleccionarPorId($IdDestinoAtencion) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionSeleccionarPorId ?", [$IdDestinoAtencion]); 
		return $data; 
	}

	public static function Sp_CQx_Antecedentes_Listar($idpaciente) { 
		$data = self::DB()->select("EXEC Sp_CQx_Antecedentes_Listar ?", [$idpaciente]); 
		return $data; 
	}

	public static function EmpleadosLugarDeTrabajoSeleccionarPorId($lnIdUsuario) { 
		$data = self::DB()->select("EXEC EmpleadosLugarDeTrabajoSeleccionarPorId ?", [$lnIdUsuario]); 
		return $data; 
	}

	public static function FarmMovimientoDetalleDevuelveSaldosConLotesSegunAlmacenCliente($lnIdAlmacen, $lnOrden, $lcFiltro) { 
		$data = self::DB()->select("EXEC FarmMovimientoDetalleDevuelveSaldosConLotesSegunAlmacenCliente ?,?,?", [$lnIdAlmacen, $lnOrden, $lcFiltro]); 
		return $data; 
	}

	public static function CQxRutaDetEliminar($IdRutaDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRutaDetEliminar ?,?", [$IdRutaDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function NotaCreditoConsultarCitaPorNCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC NotaCreditoConsultarCitaPorNCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function His_LotesConsultarFiltro($IdEstablecimiento, $IdEstado) { 
		$data = self::DB()->select("EXEC His_LotesConsultarFiltro ?,?", [$IdEstablecimiento, $IdEstado]); 
		return $data; 
	}

	public static function TipoFinanciadorSeleccionarPorId($idTipoFinanciador) { 
		$data = self::DB()->select("EXEC TipoFinanciadorSeleccionarPorId ?", [$idTipoFinanciador]); 
		return $data; 
	}

	public static function pa_CQxMedicoPrincipalListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxMedicoPrincipalListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function usp_programacion_ups($sUps, $sPeriodo, $sCodMed) { 
		$data = self::DB()->select("EXEC usp_programacion_ups ?,?,?", [$sUps, $sPeriodo, $sCodMed]); 
		return $data; 
	}

	public static function TiposCondicionPacienteAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionPacienteAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesEliminarPorIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesEliminarPorIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function FacturacionSegurosSeleccionarPorId($IdFacturacionSeguro) { 
		$data = self::DB()->select("EXEC FacturacionSegurosSeleccionarPorId ?", [$IdFacturacionSeguro]); 
		return $data; 
	}

	public static function FacturacionBienesPagosSeleccionarPorCuentaTodosOconexion($Cuenta) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosSeleccionarPorCuentaTodosOconexion ?", [$Cuenta]); 
		return $data; 
	}

	public static function RefConConsultarTurnoRef($IdTipoTurnoRef) { 
		$data = self::DB()->select("EXEC RefConConsultarTurnoRef ?", [$IdTipoTurnoRef]); 
		return $data; 
	}

	public static function His_ConsultarHojasRegistradas($IdLote, $IdEstablecimiento) { 
		$data = self::DB()->select("EXEC His_ConsultarHojasRegistradas ?,?", [$IdLote, $IdEstablecimiento]); 
		return $data; 
	}

	public static function TiposFinanciamientoEliminar($IdTipoFinanciamiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposFinanciamientoEliminar ?,?", [$IdTipoFinanciamiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LaboratorioPruebasPorEmpleado($FechaInicio, $FechaFin, $idEmpleado) { 
		$data = self::DB()->select("EXEC LaboratorioPruebasPorEmpleado ?,?,?", [$FechaInicio, $FechaFin, $idEmpleado]); 
		return $data; 
	}

	public static function MARJustificacionModificar($IdJustificacion, $IdCita, $IdMedico, $Fecha, $Hora, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MARJustificacionModificar ?,?,?,?,?,?,?,?,?,?,?", [$IdJustificacion, $IdCita, $IdMedico, $Fecha, $Hora, $Descripcion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosSeleccionarPorIdComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosSeleccionarPorIdComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function EmpleadosDevuelvePrescriptores() { 
		$data = self::DB()->select("EXEC EmpleadosDevuelvePrescriptores ", []); 
		return $data; 
	}

	public static function AtencionesSeleccionarMedicoPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarMedicoPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function HIS_TurnosEliminar($IdHisTurno, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TurnosEliminar ?,?", [$IdHisTurno, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmNiNsConCabeceraSinDetalle() { 
		$data = self::DB()->select("EXEC FarmNiNsConCabeceraSinDetalle ", []); 
		return $data; 
	}

	public static function CajaDevolucionesBuscarApellido2($ApellidoMaterno) { 
		$data = self::DB()->select("EXEC CajaDevolucionesBuscarApellido2 ?", [$ApellidoMaterno]); 
		return $data; 
	}

	public static function TiposDestinoAtencionSeleccionarDestinosDeObsEmergencia() { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionSeleccionarDestinosDeObsEmergencia ", []); 
		return $data; 
	}

	public static function SP_CQx_FiltrarPacienteXIdOrdenOperatoriaCPT($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC SP_CQx_FiltrarPacienteXIdOrdenOperatoriaCPT ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function FacturacionPagosACuentaModificar($IdPagosACuenta, $IdAtencion, $TotalPagado, $FechaPago, $IdComprobantePago, $IdEmpleadoCajero, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPagosACuentaModificar ?,?,?,?,?,?,?", [$IdPagosACuenta, $IdAtencion, $TotalPagado, $FechaPago, $IdComprobantePago, $IdEmpleadoCajero, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveDatosDeLaMadreDelPacienteActual($lnIdNacimientoSeleccionado1) { 
		$data = self::DB()->select("EXEC DevuelveDatosDeLaMadreDelPacienteActual ?", [$lnIdNacimientoSeleccionado1]); 
		return $data; 
	}

	public static function PadronNominal_DetalleSeleccionarPorId($IdPaNomDetalle) { 
		$data = self::DB()->select("EXEC PadronNominal_DetalleSeleccionarPorId ?", [$IdPaNomDetalle]); 
		return $data; 
	}

	public static function farmMovimientoDetalleModificar($MovNumero, $MovTipo, $idProducto, $Lote, $FechaVencimiento, $Item, $Cantidad, $Precio, $Total, $RegistroSanitario, $idTipoSalidaBienInsumo, $DocumentoNumero, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $Lote, $FechaVencimiento, $Item, $Cantidad, $Precio, $Total, $RegistroSanitario, $idTipoSalidaBienInsumo, $DocumentoNumero, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_LotesAgregar($IdEstablecimiento, $Lote, $NroHojas, $Mes, $Anio, $IdEstadoLote, $Cerrado, $DobleDigitacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_LotesAgregar ?,?,?,?,?,?,?,?,?", [$IdEstablecimiento, $Lote, $NroHojas, $Mes, $Anio, $IdEstadoLote, $Cerrado, $DobleDigitacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TipoFinanciadorModificar($idTipoFinanciador, $nombre, $denominacion, $codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TipoFinanciadorModificar ?,?,?,?,?", [$idTipoFinanciador, $nombre, $denominacion, $codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicamentosInsumosSeleccionarPorCodigoDevuelveNombre($Codigo) { 
		$data = self::DB()->select("EXEC MedicamentosInsumosSeleccionarPorCodigoDevuelveNombre ?", [$Codigo]); 
		return $data; 
	}

	public static function usp_listar_ups($sPaciente) { 
		$data = self::DB()->select("EXEC usp_listar_ups ?", [$sPaciente]); 
		return $data; 
	}

	public static function ImagRecojeExamenSeleccionaPorID($idRecojeExamen) { 
		$data = self::DB()->select("EXEC ImagRecojeExamenSeleccionaPorID ?", [$idRecojeExamen]); 
		return $data; 
	}

	public static function RefConPacientesFiltrarPorDNI($idDocIdentidad, $NroDocumento) { 
		$data = self::DB()->select("EXEC RefConPacientesFiltrarPorDNI ?,?", [$idDocIdentidad, $NroDocumento]); 
		return $data; 
	}

	public static function CQxRecuperacionAnestesiaSeleccionarPorId($IdRecuperacionAnestesia) { 
		$data = self::DB()->select("EXEC CQxRecuperacionAnestesiaSeleccionarPorId ?", [$IdRecuperacionAnestesia]); 
		return $data; 
	}

	public static function FacturacionBienesPagosSeleccionarPorCuentaTodos($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosSeleccionarPorCuentaTodos ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function Enfermeria_RecetasDespachadasPorCuenta($IdCuentaAtencion, $FechaVisita) { 
		$data = self::DB()->select("EXEC Enfermeria_RecetasDespachadasPorCuenta ?,?", [$IdCuentaAtencion, $FechaVisita]); 
		return $data; 
	}

	public static function His_ExportaDAtosAlHISCabecera($IdMesElegido, $Anio) { 
		$data = self::DB()->select("EXEC His_ExportaDAtosAlHISCabecera ?,?", [$IdMesElegido, $Anio]); 
		return $data; 
	}

	public static function TiposFinanciamientoDevuelveComoSeTrabajaEnEstadoCuenta($IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC TiposFinanciamientoDevuelveComoSeTrabajaEnEstadoCuenta ?", [$IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function LaboratorioDevuelveAlertaDeCantidades() { 
		$data = self::DB()->select("EXEC LaboratorioDevuelveAlertaDeCantidades ", []); 
		return $data; 
	}

	public static function MARJustificacionEliminar($IdJustificacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MARJustificacionEliminar ?,?", [$IdJustificacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxExamenFisicoDetAgregar($IdExamenFisico, $Valor, $IdUsuario, $Estacion) { 
		$data = self::DB()->select("EXEC CQxExamenFisicoDetAgregar ?,?,?,?", [$IdExamenFisico, $Valor, $IdUsuario, $Estacion]); 
		return $data; 
	}

	public static function EmpleadosDevuelveNombreUsuario($IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosDevuelveNombreUsuario ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_Detallado($orden) { 
		$data = self::DB()->select("EXEC FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_Detallado ?", [$orden]); 
		return $data; 
	}

	public static function AtencionesSeleccionarMedicoEgresoPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarMedicoEgresoPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function HIS_TurnosAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TurnosAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FiltraSaldoParaElAjuste($DctoAjuste, $IdAlmacenA) { 
		$data = self::DB()->select("EXEC FiltraSaldoParaElAjuste ?,?", [$DctoAjuste, $IdAlmacenA]); 
		return $data; 
	}

	public static function ServiciosDondeEstuvoElPacientePorId($idPaciente, $idServicio, $idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosDondeEstuvoElPacientePorId ?,?,?", [$idPaciente, $idServicio, $idAtencion]); 
		return $data; 
	}

	public static function TiposDestinoAtencionSeleccionarDestinosDeHospitalizacion($TipoServicioHosp) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionSeleccionarDestinosDeHospitalizacion ?", [$TipoServicioHosp]); 
		return $data; 
	}

	public static function AtenInteListarPreguntasPorPacienteYGrupo($IdPaciente, $IdAtenInteGrupo) { 
		$data = self::DB()->select("EXEC AtenInteListarPreguntasPorPacienteYGrupo ?,?", [$IdPaciente, $IdAtenInteGrupo]); 
		return $data; 
	}

	public static function FacturacionPagosACuentaEliminar($IdPagosACuenta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPagosACuentaEliminar ?,?", [$IdPagosACuenta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoDetalleActualizaEspaciosDeCadaLote() { 
		$data = self::DB()->select("EXEC FarmMovimientoDetalleActualizaEspaciosDeCadaLote ", []); 
		return $data; 
	}

	public static function CQxObtMEdicosOperacionSuspendida($idordenoperatoriamq) { 
		$data = self::DB()->select("EXEC CQxObtMEdicosOperacionSuspendida ?", [$idordenoperatoriamq]); 
		return $data; 
	}

	public static function PadronNominal_DetalleModificar($IdPaNomDetalle, $IdTipoDoc, $NumDocumento, $HistClinica, $ApellidoPaterno, $ApellidoMaterno, $Nombres, $idSexo, $FecNacimiento, $IdTipoSeguro, $NumAfiliacion, $FecEvaluacion, $Peso, $Talla, $IdDiagNutricional, $CodRenaes, $IdDiagPE, $IdDiagPT, $IdDiagTE, $Hemoglobina, $heces, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PadronNominal_DetalleModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdPaNomDetalle, $IdTipoDoc, $NumDocumento, $HistClinica, $ApellidoPaterno, $ApellidoMaterno, $Nombres, $idSexo, $FecNacimiento, $IdTipoSeguro, $NumAfiliacion, $FecEvaluacion, $Peso, $Talla, $IdDiagNutricional, $CodRenaes, $IdDiagPE, $IdDiagPT, $IdDiagTE, $Hemoglobina, $heces, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaNroDocumentoSeleccionarPorIdCaja($lIdCaja) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoSeleccionarPorIdCaja ?", [$lIdCaja]); 
		return $data; 
	}

	public static function HIS_LotesActualizarXidLoteYnroHoja($NumHoja, $ml_IdLote) { 
		$data = self::DB()->select("EXEC HIS_LotesActualizarXidLoteYnroHoja ?,?", [$NumHoja, $ml_IdLote]); 
		return $data; 
	}

	public static function TipoFinanciadorEliminar($idTipoFinanciador, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TipoFinanciadorEliminar ?,?", [$idTipoFinanciador, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicamentosInsumosSeleccionarPorCodigo($CodigoDigemid) { 
		$data = self::DB()->select("EXEC MedicamentosInsumosSeleccionarPorCodigo ?", [$CodigoDigemid]); 
		return $data; 
	}

	public static function usp_fechas_minsa($sPeriodo, $sMedcod, $sUps) { 
		$data = self::DB()->select("EXEC usp_fechas_minsa ?,?,?", [$sPeriodo, $sMedcod, $sUps]); 
		return $data; 
	}

	public static function TiposDocIdentidadEliminar($IdDocIdentidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposDocIdentidadEliminar ?,?", [$IdDocIdentidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleSoloServiciosSeleccionarXidCuentaAtencion($idCuentaAtencion, $SoloRegistradasYnoDespachadas) { 
		$data = self::DB()->select("EXEC RecetaDetalleSoloServiciosSeleccionarXidCuentaAtencion ?,?", [$idCuentaAtencion, $SoloRegistradasYnoDespachadas]); 
		return $data; 
	}

	public static function CQxRecuperacionAnestesiaModificar($IdRecuperacionAnestesia, $IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRecuperacionAnestesiaModificar ?,?,?,?,?,?,?,?,?", [$IdRecuperacionAnestesia, $IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesPagosSeleccionarPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosSeleccionarPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function Enfermeria_RecDetalleModificarEstadoConcluido($idReceta, $idItem) { 
		$data = self::DB()->select("EXEC Enfermeria_RecDetalleModificarEstadoConcluido ?,?", [$idReceta, $idItem]); 
		return $data; 
	}

	public static function FarmVentasXpaciente($lnIdPaciente) { 
		$data = self::DB()->select("EXEC FarmVentasXpaciente ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function TiposResultadoServInterm() { 
		$data = self::DB()->select("EXEC TiposResultadoServInterm ", []); 
		return $data; 
	}

	public static function PacientesConsultarTodos() { 
		$data = self::DB()->select("EXEC PacientesConsultarTodos ", []); 
		return $data; 
	}

	public static function HIS_TEMPORALBuscarInconsistencia($TxtValidacion) { 
		$data = self::DB()->select("EXEC HIS_TEMPORALBuscarInconsistencia ?", [$TxtValidacion]); 
		return $data; 
	}

	public static function CQxEvaluacionPreAnestesicaCabAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $IdAnestesiologo, $Efectiva, $Emergencia, $IdServicio, $UltimaIngestaAlimientos, $Indicaciones, $PlanAnestesico, $IdUsuario, $Estacion, $HoraIngreso, $IdExamenFisico, $Valor, $IdUsuario1, $Estacion2) { 
		$data = self::DB()->select("EXEC CQxEvaluacionPreAnestesicaCabAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $IdAnestesiologo, $Efectiva, $Emergencia, $IdServicio, $UltimaIngestaAlimientos, $Indicaciones, $PlanAnestesico, $IdUsuario, $Estacion, $HoraIngreso, $IdExamenFisico, $Valor, $IdUsuario1, $Estacion2]); 
		return $data; 
	}

	public static function EmpleadosDevuelveNombre($IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosDevuelveNombre ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General($orden) { 
		$data = self::DB()->select("EXEC FarmDevuelveSaldosConSinLotesPorAlmacen_Todos_General ?", [$orden]); 
		return $data; 
	}

	public static function AtencionesSeleccionarIdAtencionXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarIdAtencionXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function His_ValidacionesConsultarTodos() { 
		$data = self::DB()->select("EXEC His_ValidacionesConsultarTodos ", []); 
		return $data; 
	}

	public static function FiltrarMedicosPorDepartamentoyEspecialidad($IdDepartamento, $IdEspecialidad) { 
		$data = self::DB()->select("EXEC FiltrarMedicosPorDepartamentoyEspecialidad ?,?", [$IdDepartamento, $IdEspecialidad]); 
		return $data; 
	}

	public static function ServiciosDondeEstuvoElPaciente($idPaciente, $idAtencion) { 
		$data = self::DB()->select("EXEC ServiciosDondeEstuvoElPaciente ?,?", [$idPaciente, $idAtencion]); 
		return $data; 
	}

	public static function TiposDestinoAtencionSeleccionarDestinosDeConsultorioExterno() { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionSeleccionarDestinosDeConsultorioExterno ", []); 
		return $data; 
	}

	public static function FarmMovimientoVentasSeleccionarPorCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasSeleccionarPorCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function AtenInteValorPesoSeleccionarPorId($IdValorPeso) { 
		$data = self::DB()->select("EXEC AtenInteValorPesoSeleccionarPorId ?", [$IdValorPeso]); 
		return $data; 
	}

	public static function FarmMovimientoDetalleSeleccionaPorFechasTipoConceptoAlmOrigen($FechaInicio, $FechaFin, $idAlmacenOrigen, $idTipoConcepto) { 
		$data = self::DB()->select("EXEC FarmMovimientoDetalleSeleccionaPorFechasTipoConceptoAlmOrigen ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacenOrigen, $idTipoConcepto]); 
		return $data; 
	}

	public static function Enfermeria_VariablesSeleccionarPorId($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC Enfermeria_VariablesSeleccionarPorId ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function PadronNominal_DetalleEliminar($IdPaNomDetalle, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PadronNominal_DetalleEliminar ?,?", [$IdPaNomDetalle, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaNroDocumentoAgregar($IdTipoComprobante, $NroDocumento, $NroSerie, $NroDocumentoFinal, $IdCaja, $NroDocumentoInicial, $FacturaSinIGV, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoAgregar ?,?,?,?,?,?,?,?", [$IdTipoComprobante, $NroDocumento, $NroSerie, $NroDocumentoFinal, $IdCaja, $NroDocumentoInicial, $FacturaSinIGV, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SunasaPacientesHistoricosSeleccionarPorIdPaciente($idPaciente) { 
		$data = self::DB()->select("EXEC SunasaPacientesHistoricosSeleccionarPorIdPaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function TipoFinanciadorAgregar($nombre, $denominacion, $codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TipoFinanciadorAgregar ?,?,?,?", [$nombre, $denominacion, $codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoModificar($IdMovimiento, $MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdLabEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoModificar ?,?,?,?,?,?,?,?", [$IdMovimiento, $MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdLabEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function usp_listar_programacion($sPeriodo, $sUps, $sCodMed, $sFecha) { 
		$data = self::DB()->select("EXEC usp_listar_programacion ?,?,?,?", [$sPeriodo, $sUps, $sCodMed, $sFecha]); 
		return $data; 
	}

	public static function TiposDocIdentidadDevuelveTipoDocumentoSis($idTipoDocumentoGalenhos) { 
		$data = self::DB()->select("EXEC TiposDocIdentidadDevuelveTipoDocumentoSis ?", [$idTipoDocumentoGalenhos]); 
		return $data; 
	}

	public static function RecetaDetalleServicioPorIdReceta($idReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleServicioPorIdReceta ?", [$idReceta]); 
		return $data; 
	}

	public static function CQxRecuperacionAnestesiaEliminar($IdRecuperacionAnestesia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRecuperacionAnestesiaEliminar ?,?", [$IdRecuperacionAnestesia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesPagosModificarXidOrdenIdProducto($IdOrden, $IdProducto, $CantidadPagar, $PrecioVenta, $TotalPagar, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosModificarXidOrdenIdProducto ?,?,?,?,?,?", [$IdOrden, $IdProducto, $CantidadPagar, $PrecioVenta, $TotalPagar, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriasClinicasParaDevolverPacienteHospitalizado($idPaciente, $fechaHoy, $idEmpleadoArchivo) { 
		$data = self::DB()->select("EXEC MovimientosHistoriasClinicasParaDevolverPacienteHospitalizado ?,?,?", [$idPaciente, $fechaHoy, $idEmpleadoArchivo]); 
		return $data; 
	}

	public static function HIS_BuscaResponsableFiltro($IdEstablecimiento, $idservicio, $Anio, $Mes, $Nombre) { 
		$data = self::DB()->select("EXEC HIS_BuscaResponsableFiltro ?,?,?,?,?", [$IdEstablecimiento, $idservicio, $Anio, $Mes, $Nombre]); 
		return $data; 
	}

	public static function TiposReferenciaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposReferenciaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesConHistoriasTemporales() { 
		$data = self::DB()->select("EXEC PacientesConHistoriasTemporales ", []); 
		return $data; 
	}

	public static function Sunasa_ProgramacionAsistencialEliminar() { 
		$data = self::DB()->select("EXEC Sunasa_ProgramacionAsistencialEliminar ", []); 
		return $data; 
	}

	public static function CQxIndicacionAltaCabSelPorProgramacion($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaCabSelPorProgramacion ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function EmpleadosDevuelveCoordinadores() { 
		$data = self::DB()->select("EXEC EmpleadosDevuelveCoordinadores ", []); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorTipoServicio($idTipoServicio, $FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorTipoServicio ?,?,?", [$idTipoServicio, $FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function His_FuentesFinanciamiento() { 
		$data = self::DB()->select("EXEC His_FuentesFinanciamiento ", []); 
		return $data; 
	}

	public static function FiltrarMedicosPorDepartamento($IdDepartamento) { 
		$data = self::DB()->select("EXEC FiltrarMedicosPorDepartamento ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function AtencionesParaOrdenOperatoria() { 
		$data = self::DB()->select("EXEC AtencionesParaOrdenOperatoria ", []); 
		return $data; 
	}

	public static function TiposDestinoAtencionSeleccionarDestinosDeConsultorioEmergencia() { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionSeleccionarDestinosDeConsultorioEmergencia ", []); 
		return $data; 
	}

	public static function farmMovimientoVentasPorCuenta($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasPorCuenta ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function AtenInteValorPesoPorSexoYDesviacion($InIdTipoSexo, $NroDesviacion) { 
		$data = self::DB()->select("EXEC AtenInteValorPesoPorSexoYDesviacion ?,?", [$InIdTipoSexo, $NroDesviacion]); 
		return $data; 
	}

	public static function FarmMovimientoDetalleSeleccionaPorFechasTipoConceptoAlmacen($FechaInicio, $FechaFin, $idTipoConcepto, $idAlmacenDestino) { 
		$data = self::DB()->select("EXEC FarmMovimientoDetalleSeleccionaPorFechasTipoConceptoAlmacen ?,?,?,?", [$FechaInicio, $FechaFin, $idTipoConcepto, $idAlmacenDestino]); 
		return $data; 
	}

	public static function Enfermeria_VariablesModificar($IdCuentaAtencion, $IdVisita, $IdVariable, $VariableDato, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Enfermeria_VariablesModificar ?,?,?,?,?", [$IdCuentaAtencion, $IdVisita, $IdVariable, $VariableDato, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PadronNominal_DetalleAgregar($IdTipoDoc, $NumDocumento, $HistClinica, $ApellidoPaterno, $ApellidoMaterno, $Nombres, $idSexo, $FecNacimiento, $IdTipoSeguro, $NumAfiliacion, $FecEvaluacion, $Peso, $Talla, $IdDiagNutricional, $CodRenaes, $IdDiagPE, $IdDiagPT, $IdDiagTE, $Hemoglobina, $heces, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PadronNominal_DetalleAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdTipoDoc, $NumDocumento, $HistClinica, $ApellidoPaterno, $ApellidoMaterno, $Nombres, $idSexo, $FecNacimiento, $IdTipoSeguro, $NumAfiliacion, $FecEvaluacion, $Peso, $Talla, $IdDiagNutricional, $CodRenaes, $IdDiagPE, $IdDiagPT, $IdDiagTE, $Hemoglobina, $heces, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaNroDocumentoModificar($IdTipoComprobante, $NroDocumento, $NroSerie, $NroDocumentoFinal, $IdCaja, $NroDocumentoInicial, $FacturaSinIGV, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoModificar ?,?,?,?,?,?,?,?", [$IdTipoComprobante, $NroDocumento, $NroSerie, $NroDocumentoFinal, $IdCaja, $NroDocumentoInicial, $FacturaSinIGV, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SunasaPacientesHistoricosSeleccionarPorId($idSunasaPacienteHistorico) { 
		$data = self::DB()->select("EXEC SunasaPacientesHistoricosSeleccionarPorId ?", [$idSunasaPacienteHistorico]); 
		return $data; 
	}

	public static function CentrosCostosSeleccionarXidentificador($IdCentroCosto) { 
		$data = self::DB()->select("EXEC CentrosCostosSeleccionarXidentificador ?", [$IdCentroCosto]); 
		return $data; 
	}

	public static function ImagSalaPuntoCargaSeleccionarPorIdSala($IdSala) { 
		$data = self::DB()->select("EXEC ImagSalaPuntoCargaSeleccionarPorIdSala ?", [$IdSala]); 
		return $data; 
	}

	public static function usp_listar_periodo_programacion() { 
		$data = self::DB()->select("EXEC usp_listar_periodo_programacion ", []); 
		return $data; 
	}

	public static function TiposDocIdentidadDevuelveIdSis($lnIdTipoDocumentoGalenHos) { 
		$data = self::DB()->select("EXEC TiposDocIdentidadDevuelveIdSis ?", [$lnIdTipoDocumentoGalenHos]); 
		return $data; 
	}

	public static function ProTratamientosSeleccionarPorIdControl($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProTratamientosSeleccionarPorIdControl ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function CQxRecuperacionAnestesiaAgregar($IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxRecuperacionAnestesiaAgregar ?,?,?,?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $Satisfactorio, $No_Satisfactorio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesPagosModificar($IdOrden, $IdProducto, $CantidadPagar, $PrecioVenta, $TotalPagar, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosModificar ?,?,?,?,?,?", [$IdOrden, $IdProducto, $CantidadPagar, $PrecioVenta, $TotalPagar, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosActualizaNULLenIdPartida($IdPartida) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosActualizaNULLenIdPartida ?", [$IdPartida]); 
		return $data; 
	}

	public static function HIS_ConsultarRegMuestraLotes($IdHisLote) { 
		$data = self::DB()->select("EXEC HIS_ConsultarRegMuestraLotes ?", [$IdHisLote]); 
		return $data; 
	}

	public static function TiposReferenciaSeleccionarPorId($IdTipoReferencia) { 
		$data = self::DB()->select("EXEC TiposReferenciaSeleccionarPorId ?", [$IdTipoReferencia]); 
		return $data; 
	}

	public static function PacientesBuscarEneMal($EneMal) { 
		$data = self::DB()->select("EXEC PacientesBuscarEneMal ?", [$EneMal]); 
		return $data; 
	}

	public static function Sunasa_ProgramacionAsistencialAgregar($Cod_ipress, $PerInfProgAsistencial, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $Actividad, $SubActividad, $TipoOferta, $FecRegActividad, $FecAperActividad, $FecModifActividad, $FecSusActividad, $FecReProgAsistencia, $FecIniAsistencial, $HorIniTurno, $FecFinAsistencial, $HorFinTurno, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_ProgramacionAsistencialAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Cod_ipress, $PerInfProgAsistencial, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $Actividad, $SubActividad, $TipoOferta, $FecRegActividad, $FecAperActividad, $FecModifActividad, $FecSusActividad, $FecReProgAsistencia, $FecIniAsistencial, $HorIniTurno, $FecFinAsistencial, $HorFinTurno, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxIndicacionAltaCabSeleccionarPorId($IdIndicacionAltaCab) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaCabSeleccionarPorId ?", [$IdIndicacionAltaCab]); 
		return $data; 
	}

	public static function InteoIntegracionSistemaVerifica($IdIntegracionSistema, $IdTipoSistema, $IdProveedorSistema) { 
		$data = self::DB()->select("EXEC InteoIntegracionSistemaVerifica ?,?,?", [$IdIntegracionSistema, $IdTipoSistema, $IdProveedorSistema]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorMedicoIngresoYfechasIngreso($idMedicoIngreso, $FechaIni, $FechaFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorMedicoIngresoYfechasIngreso ?,?,?", [$idMedicoIngreso, $FechaIni, $FechaFin]); 
		return $data; 
	}

	public static function HIS_TiposSexo() { 
		$data = self::DB()->select("EXEC HIS_TiposSexo ", []); 
		return $data; 
	}

	public static function HIS_DatosEstablecimientoXidEstablecimiento($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC HIS_DatosEstablecimientoXidEstablecimiento ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function AtencionesNacimientosXidPacienteDeMadre($ml_IdPacienteMadre) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosXidPacienteDeMadre ?", [$ml_IdPacienteMadre]); 
		return $data; 
	}

	public static function TiposDestinoAtencionModificar($IdTipoServicio, $Descripcion, $Codigo, $IdDestinoAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionModificar ?,?,?,?,?", [$IdTipoServicio, $Descripcion, $Codigo, $IdDestinoAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoVentasModificar($movNumero, $movTipo, $tipoVenta, $idPreVenta, $idTipoFinanciamiento, $idPrescriptor, $idTipoReceta, $idDiagnostico, $idCuentaAtencion, $IdServicioPaciente, $idFuenteFinanciamiento, $idPaciente, $FechaHoraPrescribe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$movNumero, $movTipo, $tipoVenta, $idPreVenta, $idTipoFinanciamiento, $idPrescriptor, $idTipoReceta, $idDiagnostico, $idCuentaAtencion, $IdServicioPaciente, $idFuenteFinanciamiento, $idPaciente, $FechaHoraPrescribe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteValorPesoModificar($IdValorPeso, $IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorPeso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteValorPesoModificar ?,?,?,?,?,?", [$IdValorPeso, $IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorPeso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Enfermeria_ConsultarDatosActualesPaciente($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC Enfermeria_ConsultarDatosActualesPaciente ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ObtenerListaCodigosProductosHisPorCodigoyNombre($codigodiagcpt, $descripciondiagcpt) { 
		$data = self::DB()->select("EXEC ObtenerListaCodigosProductosHisPorCodigoyNombre ?,?", [$codigodiagcpt, $descripciondiagcpt]); 
		return $data; 
	}

	public static function CajaComprobantePagoPorSerieDocumento($nroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoPorSerieDocumento ?,?", [$nroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function SunasaPacientesHistoricosModificar($idSunasaPacienteHistorico, $idPaciente, $CodigoIAFA, $idPaisTitular, $idTipoDocumentoTitular, $NroDocumentoTitular, $ApellidoCasada, $ValidacionRegIdentidad, $NroCarnetIdentidad, $EstadoDelSeguro, $IdAfiliacion, $ProductoYplan, $FechaInicioAfiliacion, $FechaFinalAfiliacion, $idRegimen, $CodigoEstablecimientoIAFA, $CodigoEstablecimientoRENAES, $idParentesco, $RUCempleador, $AnteriorIdTipoDocumentoAsegurado, $AnteriorNroDocumentoAsegurado, $DNIusarioOperacion, $idOperacion, $FechaEnvio, $SisSepelioParienteEncargado, $SisSepelioDni, $SisSepelioFnacimiento, $SisSepelioSexo, $SisNroAfiliacion, $YaNoTieneSeguro, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SunasaPacientesHistoricosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idSunasaPacienteHistorico, $idPaciente, $CodigoIAFA, $idPaisTitular, $idTipoDocumentoTitular, $NroDocumentoTitular, $ApellidoCasada, $ValidacionRegIdentidad, $NroCarnetIdentidad, $EstadoDelSeguro, $IdAfiliacion, $ProductoYplan, $FechaInicioAfiliacion, $FechaFinalAfiliacion, $idRegimen, $CodigoEstablecimientoIAFA, $CodigoEstablecimientoRENAES, $idParentesco, $RUCempleador, $AnteriorIdTipoDocumentoAsegurado, $AnteriorNroDocumentoAsegurado, $DNIusarioOperacion, $idOperacion, $FechaEnvio, $SisSepelioParienteEncargado, $SisSepelioDni, $SisSepelioFnacimiento, $SisSepelioSexo, $SisNroAfiliacion, $YaNoTieneSeguro, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CentrosCostoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CentrosCostoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagSalaPuntoCargaSeleccionarPorId($IdSala, $IdPuntoCarga) { 
		$data = self::DB()->select("EXEC ImagSalaPuntoCargaSeleccionarPorId ?,?", [$IdSala, $IdPuntoCarga]); 
		return $data; 
	}

	public static function FarmMovimientoDetalleFactCatalogoBienesInsumosSeleccionarPorCodigo($Codigo) { 
		$data = self::DB()->select("EXEC FarmMovimientoDetalleFactCatalogoBienesInsumosSeleccionarPorCodigo ?", [$Codigo]); 
		return $data; 
	}

	public static function CajaTiposComprobanteSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CajaTiposComprobanteSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SiFechasNoLaborablesEliminaXmesAnio($idSala, $mes, $anio) { 
		$data = self::DB()->select("EXEC SiFechasNoLaborablesEliminaXmesAnio ?,?,?", [$idSala, $mes, $anio]); 
		return $data; 
	}

	public static function ProTratamientosEliminarTodos($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProTratamientosEliminarTodos ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function farmSaldoMensualFiltrarFecha($Where) { 
		$data = self::DB()->select("EXEC farmSaldoMensualFiltrarFecha ?", [$Where]); 
		return $data; 
	}

	public static function FacturacionBienesPagosEliminar($IdOrden, $idProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosEliminar ?,?,?", [$IdOrden, $idProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaXidPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaXidPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function farmMovimientosVentasDetalleDevuelveTodosItems($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC farmMovimientosVentasDetalleDevuelveTodosItems ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function TiposReferenciaModificar($Descripcion, $IdTipoReferencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposReferenciaModificar ?,?,?", [$Descripcion, $IdTipoReferencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LaboratorioYaRegistroPrueba($idCuentaAtencion, $fechaDespacho, $idProductoCPT) { 
		$data = self::DB()->select("EXEC LaboratorioYaRegistroPrueba ?,?,?", [$idCuentaAtencion, $fechaDespacho, $idProductoCPT]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionPorPartosSeleccionarPorId($PeriodoReporte) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionPorPartosSeleccionarPorId ?", [$PeriodoReporte]); 
		return $data; 
	}

	public static function CQxIndicacionAltaCabModificar($IdIndicacionAltaCab, $IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Fecha, $Hora, $NroIndicacionAlta, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaCabModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdIndicacionAltaCab, $IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Fecha, $Hora, $NroIndicacionAlta, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabEmpleado($idEmpleado) { 
		$data = self::DB()->select("EXEC LabEmpleado ?", [$idEmpleado]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorIdPaciente($idPaciente, $idTipoServicio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorIdPaciente ?,?", [$idPaciente, $idTipoServicio]); 
		return $data; 
	}

	public static function HIS_TiposCondicionPaciente() { 
		$data = self::DB()->select("EXEC HIS_TiposCondicionPaciente ", []); 
		return $data; 
	}

	public static function MedicosProgramadosFiltrar($IdTipoServicio, $Fecha, $Hora, $ApellidoPaterno, $ApellidoMaterno, $Nombres, $CodigoPlanilla, $IdEspecialidad) { 
		$data = self::DB()->select("EXEC MedicosProgramadosFiltrar ?,?,?,?,?,?,?,?", [$IdTipoServicio, $Fecha, $Hora, $ApellidoPaterno, $ApellidoMaterno, $Nombres, $CodigoPlanilla, $IdEspecialidad]); 
		return $data; 
	}

	public static function AtencionesNacimientosXidAtencion($lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosXidAtencion ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function TiposDestinoAtencionEliminar($IdDestinoAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionEliminar ?,?", [$IdDestinoAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoVentasFiltrarMovnumeroIdTipoFinanc($MovNumero, $LcMovTipo, $IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasFiltrarMovnumeroIdTipoFinanc ?,?,?", [$MovNumero, $LcMovTipo, $IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function AtenInteValorPesoEliminar($IdValorPeso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteValorPesoEliminar ?,?", [$IdValorPeso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoDetalleFarmMovimientoSeleccionarMovTipoS() { 
		$data = self::DB()->select("EXEC FarmMovimientoDetalleFarmMovimientoSeleccionarMovTipoS ", []); 
		return $data; 
	}

	public static function EnfermeriaCargarDatosVariablePorVisita($IdCuentaAtencion, $IdVisita) { 
		$data = self::DB()->select("EXEC EnfermeriaCargarDatosVariablePorVisita ?,?", [$IdCuentaAtencion, $IdVisita]); 
		return $data; 
	}

	public static function PadronNominalFiltrarNroHisClinica($numdocumento, $apellidopaterno, $apellidomaterno, $nombres, $histclinica) { 
		$data = self::DB()->select("EXEC PadronNominalFiltrarNroHisClinica ?,?,?,?,?", [$numdocumento, $apellidopaterno, $apellidomaterno, $nombres, $histclinica]); 
		return $data; 
	}

	public static function CajaComprobantePagoProductosPorNroSerieNroDocumento($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoProductosPorNroSerieNroDocumento ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function SunasaPacientesHistoricosEliminar($idSunasaPacienteHistorico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SunasaPacientesHistoricosEliminar ?,?", [$idSunasaPacienteHistorico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CentrosCostoSeleccionarPorId($IdCentroCosto) { 
		$data = self::DB()->select("EXEC CentrosCostoSeleccionarPorId ?", [$IdCentroCosto]); 
		return $data; 
	}

	public static function ImagMovimientoEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaCabeceraPorRangoFechas($fechaInicio, $fechaFin, $apellidoP, $idEstado) { 
		$data = self::DB()->select("EXEC RecetaCabeceraPorRangoFechas ?,?,?,?", [$fechaInicio, $fechaFin, $apellidoP, $idEstado]); 
		return $data; 
	}

	public static function AtencionesConvenioModificar($idPaciente, $idProducto, $nroOficio, $fechaSesion, $importeSesion, $IdAtencionesConvenio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesConvenioModificar ?,?,?,?,?,?,?", [$idPaciente, $idProducto, $nroOficio, $fechaSesion, $importeSesion, $IdAtencionesConvenio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProTratamientosEliminar($IdPrograma, $IdProCabecera, $IdControl, $IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProTratamientosEliminar ?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FuentesFinanciamientoDevuelveTodosSegunFiltro($Filtro) { 
		$data = self::DB()->select("EXEC FuentesFinanciamientoDevuelveTodosSegunFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function FacturacionBienesPagosAgregar($IdOrden, $IdProducto, $CantidadPagar, $PrecioVenta, $TotalPagar, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesPagosAgregar ?,?,?,?,?,?", [$IdOrden, $IdProducto, $CantidadPagar, $PrecioVenta, $TotalPagar, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaUltimaUbicacion($IdPaciente) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaUltimaUbicacion ?", [$IdPaciente]); 
		return $data; 
	}

	public static function farmMovimientoDetalleSeleccionarDevolucionesPorTipoConceptoAlmacen($FechaInicio, $FechaFin, $idAlmacenDestino, $idTipoConcepto) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleSeleccionarDevolucionesPorTipoConceptoAlmacen ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacenDestino, $idTipoConcepto]); 
		return $data; 
	}

	public static function TiposReferenciaEliminar($IdTipoReferencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposReferenciaEliminar ?,?", [$IdTipoReferencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarSoloAdministrativos() { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarSoloAdministrativos ", []); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionPorPartosModificar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecParto, $SemanaGestacion, $TipoParto, $DiagAtencion, $EstadoRecienNacido, $HoraNacieminto, $PesoNeonato, $ApgarPrimerMinuto, $ApgarCincoMinutos, $FechaCirugia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionPorPartosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecParto, $SemanaGestacion, $TipoParto, $DiagAtencion, $EstadoRecienNacido, $HoraNacieminto, $PesoNeonato, $ApgarPrimerMinuto, $ApgarCincoMinutos, $FechaCirugia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxIndicacionAltaCabEliminar($IdIndicacionAltaCab, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaCabEliminar ?,?", [$IdIndicacionAltaCab, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarPorId($IdEspecialidad) { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarPorId ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorIdFuenteFinanciamiento($lnIdFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorIdFuenteFinanciamiento ?", [$lnIdFuenteFinanciamiento]); 
		return $data; 
	}

	public static function HIS_TipoEdadSeleccionarTodos() { 
		$data = self::DB()->select("EXEC HIS_TipoEdadSeleccionarTodos ", []); 
		return $data; 
	}

	public static function MedicosEspecialidadSeleccionarPorMedico($IdMedico) { 
		$data = self::DB()->select("EXEC MedicosEspecialidadSeleccionarPorMedico ?", [$IdMedico]); 
		return $data; 
	}

	public static function AtencionesNacimientosSeleccionarXidPaciente($lnIdPaciente) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosSeleccionarXidPaciente ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function TiposDestinoAtencionDevuelveIdSis($lnIdDestinoAtencionGalenHos) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionDevuelveIdSis ?", [$lnIdDestinoAtencionGalenHos]); 
		return $data; 
	}

	public static function farmMovimientoVentasFiltrarMovnumero($MovNumero) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasFiltrarMovnumero ?", [$MovNumero]); 
		return $data; 
	}

	public static function AtenInteValorPesoAgregar($IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorPeso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteValorPesoAgregar ?,?,?,?,?", [$IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorPeso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CentrosPobladosSeleccionarPorId($IdCentroPoblado) { 
		$data = self::DB()->select("EXEC CentrosPobladosSeleccionarPorId ?", [$IdCentroPoblado]); 
		return $data; 
	}

	public static function DevuelveCantidadDeCitasAdicionales($IdMedico, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC DevuelveCantidadDeCitasAdicionales ?,?,?", [$IdMedico, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function PadNominalSeleccionarDxNutricionalPorRangoZ($RefCodLab, $Z) { 
		$data = self::DB()->select("EXEC PadNominalSeleccionarDxNutricionalPorRangoZ ?,?", [$RefCodLab, $Z]); 
		return $data; 
	}

	public static function NotaCreditoDebitoAgregar($IdComprobantePago, $IdTipoNota, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $Total, $IdUsuarioAutoriza, $FechaAprueba, $TipoCambio, $Observaciones, $IdEstadoNota, $FechaPagado, $IdGestionCaja, $IdPaciente, $IdCajero, $idTurno, $idCaja, $idFarmacia, $idMotivo, $Direccion, $TipoAnulacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdComprobantePago, $IdTipoNota, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $Total, $IdUsuarioAutoriza, $FechaAprueba, $TipoCambio, $Observaciones, $IdEstadoNota, $FechaPagado, $IdGestionCaja, $IdPaciente, $IdCajero, $idTurno, $idCaja, $idFarmacia, $idMotivo, $Direccion, $TipoAnulacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SunasaPacientesHistoricosAgregar($idPaciente, $CodigoIAFA, $idPaisTitular, $idTipoDocumentoTitular, $NroDocumentoTitular, $ApellidoCasada, $ValidacionRegIdentidad, $NroCarnetIdentidad, $EstadoDelSeguro, $IdAfiliacion, $ProductoYplan, $FechaInicioAfiliacion, $FechaFinalAfiliacion, $idRegimen, $CodigoEstablecimientoIAFA, $CodigoEstablecimientoRENAES, $idParentesco, $RUCempleador, $AnteriorIdTipoDocumentoAsegurado, $AnteriorNroDocumentoAsegurado, $DNIusarioOperacion, $idOperacion, $FechaEnvio, $SisSepelioParienteEncargado, $SisSepelioDni, $SisSepelioFnacimiento, $SisSepelioSexo, $SisNroAfiliacion, $YaNoTieneSeguro, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SunasaPacientesHistoricosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idPaciente, $CodigoIAFA, $idPaisTitular, $idTipoDocumentoTitular, $NroDocumentoTitular, $ApellidoCasada, $ValidacionRegIdentidad, $NroCarnetIdentidad, $EstadoDelSeguro, $IdAfiliacion, $ProductoYplan, $FechaInicioAfiliacion, $FechaFinalAfiliacion, $idRegimen, $CodigoEstablecimientoIAFA, $CodigoEstablecimientoRENAES, $idParentesco, $RUCempleador, $AnteriorIdTipoDocumentoAsegurado, $AnteriorNroDocumentoAsegurado, $DNIusarioOperacion, $idOperacion, $FechaEnvio, $SisSepelioParienteEncargado, $SisSepelioDni, $SisSepelioFnacimiento, $SisSepelioSexo, $SisNroAfiliacion, $YaNoTieneSeguro, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CentrosCostoModificar($Codigo, $IdCentroCosto, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CentrosCostoModificar ?,?,?,?", [$Codigo, $IdCentroCosto, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function RecetaCabeceraPoridReceta($lnidReceta) { 
		$data = self::DB()->select("EXEC RecetaCabeceraPoridReceta ?", [$lnidReceta]); 
		return $data; 
	}

	public static function AtencionesConvenioEliminar($IdAtencionesConvenio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesConvenioEliminar ?,?", [$IdAtencionesConvenio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasQnoSalenAun($fechaCita) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasQnoSalenAun ?", [$fechaCita]); 
		return $data; 
	}

	public static function ProTratamientosAgregar($IdPrograma, $IdProCabecera, $IdControl, $IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProTratamientosAgregar ?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesInsumoAgregar($FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdEstadoOrden, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesInsumoAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdEstadoOrden, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria, $idPaciente, $idformaPago, $idFarmacia]); 
		return $data; 
	}

	public static function CQxChequeoCirujanoCabSeleccionarPorId($IdChequeoCirujanoCab) { 
		$data = self::DB()->select("EXEC CQxChequeoCirujanoCabSeleccionarPorId ?", [$IdChequeoCirujanoCab]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaSeleccionaUltimoMovimientoPorPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaSeleccionaUltimoMovimientoPorPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function FacturacionReembolsosXcuentaAtencion($ml_idCuenta) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosXcuentaAtencion ?", [$ml_idCuenta]); 
		return $data; 
	}

	public static function TiposReferenciaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposReferenciaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarPorIdProducto($IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarPorIdProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionPorPartosEliminar($PeriodoReporte, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionPorPartosEliminar ?,?", [$PeriodoReporte, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxIndicacionAltaCabAgregar($IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Fecha, $Hora, $NroIndicacionAlta, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaCabAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdMedico, $Fecha, $Hora, $NroIndicacionAlta, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarTodos($IdDepartamento) { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarTodos ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function atencionesSeleccionarPorIdCuentaAtencion($lnIdCuentaAtencion, $mda_FechaInicio, $mda_FechaFin) { 
		$data = self::DB()->select("EXEC atencionesSeleccionarPorIdCuentaAtencion ?,?,?", [$lnIdCuentaAtencion, $mda_FechaInicio, $mda_FechaFin]); 
		return $data; 
	}

	public static function HIS_FACTCATALOGOSERVICIOSSeleccionarPorId($IdDiagCpt) { 
		$data = self::DB()->select("EXEC HIS_FACTCATALOGOSERVICIOSSeleccionarPorId ?", [$IdDiagCpt]); 
		return $data; 
	}

	public static function MedicosEspecialidadSeleccionarPorId($IdMedicoEspecialidad) { 
		$data = self::DB()->select("EXEC MedicosEspecialidadSeleccionarPorId ?", [$IdMedicoEspecialidad]); 
		return $data; 
	}

	public static function AtencionesNacimientosSeleccionarXIdNacimiento($IdNacimiento) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosSeleccionarXIdNacimiento ?", [$IdNacimiento]); 
		return $data; 
	}

	public static function TiposDestinoAtencionAgregar($IdTipoServicio, $Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposDestinoAtencionAgregar ?,?,?,?", [$IdTipoServicio, $Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoVentasSeleccionarPorId($movNumero, $movTipo) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasSeleccionarPorId ?,?", [$movNumero, $movTipo]); 
		return $data; 
	}

	public static function AtenInteValorTallaSeleccionarPorId($IdValorTalla) { 
		$data = self::DB()->select("EXEC AtenInteValorTallaSeleccionarPorId ?", [$IdValorTalla]); 
		return $data; 
	}

	public static function CentrosPobladosSeleccionarPorDistrito($IdDistrito) { 
		$data = self::DB()->select("EXEC CentrosPobladosSeleccionarPorDistrito ?", [$IdDistrito]); 
		return $data; 
	}

	public static function CQxProgramacionSalaSeleccionarTreeView($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaSeleccionarTreeView ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function EmergenciaUbicacionLesionadoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaUbicacionLesionadoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function NotaCreditoDebitoModificar($IdNota, $IdComprobantePago, $IdTipoNota, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $Total, $IdUsuarioAutoriza, $FechaAprueba, $TipoCambio, $Observaciones, $IdEstadoNota, $FechaPagado, $IdGestionCaja, $IdPaciente, $IdCajero, $idTurno, $idCaja, $idFarmacia, $idMotivo, $Direccion, $TipoAnulacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdNota, $IdComprobantePago, $IdTipoNota, $NroSerie, $NroDocumento, $RazonSocial, $RUC, $SubTotal, $IGV, $Total, $IdUsuarioAutoriza, $FechaAprueba, $TipoCambio, $Observaciones, $IdEstadoNota, $FechaPagado, $IdGestionCaja, $IdPaciente, $IdCajero, $idTurno, $idCaja, $idFarmacia, $idMotivo, $Direccion, $TipoAnulacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalCatalogoDeProcedimientosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC PerinatalCatalogoDeProcedimientosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CentrosCostoEliminar($IdCentroCosto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CentrosCostoEliminar ?,?", [$IdCentroCosto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoModificar($IdMovimiento, $MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdImagEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoModificar ?,?,?,?,?,?,?,?", [$IdMovimiento, $MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdImagEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasPagoCitaDescripcionTarifa($IdAtencion, $Motivo) { 
		$data = self::DB()->select("EXEC HistoriasPagoCitaDescripcionTarifa ?,?", [$IdAtencion, $Motivo]); 
		return $data; 
	}

	public static function AtencionesConvenioAgregar($idPaciente, $idProducto, $nroOficio, $fechaSesion, $importeSesion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesConvenioAgregar ?,?,?,?,?,?", [$idPaciente, $idProducto, $nroOficio, $fechaSesion, $importeSesion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProProcedimientosSeleccionarPorIdControl($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProProcedimientosSeleccionarPorIdControl ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function FarmSaldoMensualDetalladoSeleccionarPorFiltro($Where) { 
		$data = self::DB()->select("EXEC FarmSaldoMensualDetalladoSeleccionarPorFiltro ?", [$Where]); 
		return $data; 
	}

	public static function CQxChequeoCirujanoCabModificar($IdChequeoCirujanoCab, $IdOrdenOperatoriaMQ, $IdMedico, $Edad, $Fecha, $IdDiagnostico, $NroChequeoCirujano, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxChequeoCirujanoCabModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdChequeoCirujanoCab, $IdOrdenOperatoriaMQ, $IdMedico, $Edad, $Fecha, $IdDiagnostico, $NroChequeoCirujano, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesProcedimientosSeleccionarPorCuentaAtencionSinInterconsulta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesProcedimientosSeleccionarPorCuentaAtencionSinInterconsulta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FacturacionReembolsosXcuenta($idCuenta) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosXcuenta ?", [$idCuenta]); 
		return $data; 
	}

	public static function TiposProgramacionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposProgramacionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesAgregarPorHistoriaClinica($NroHistoriaClinica, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $IdTipoSexo, $FechaNacimiento, $IdTipoNumeracion, $Autogenerado, $IdDistritoDomicilio, $DireccionDomicilio, $NroDocumento, $IdDocIdentidad, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $IdPaisProcedencia, $IdPaisNacimiento, $FichaFamiliar) { 
		$data = self::DB()->select("EXEC PacientesAgregarPorHistoriaClinica ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$NroHistoriaClinica, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $IdTipoSexo, $FechaNacimiento, $IdTipoNumeracion, $Autogenerado, $IdDistritoDomicilio, $DireccionDomicilio, $NroDocumento, $IdDocIdentidad, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $IdPaisProcedencia, $IdPaisNacimiento, $FichaFamiliar]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionPorPartosAgregar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecParto, $SemanaGestacion, $TipoParto, $DiagAtencion, $EstadoRecienNacido, $HoraNacieminto, $PesoNeonato, $ApgarPrimerMinuto, $ApgarCincoMinutos, $FechaCirugia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionPorPartosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecParto, $SemanaGestacion, $TipoParto, $DiagAtencion, $EstadoRecienNacido, $HoraNacieminto, $PesoNeonato, $ApgarPrimerMinuto, $ApgarCincoMinutos, $FechaCirugia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxRegistroDeAnestesiologiaListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC CQxRegistroDeAnestesiologiaListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarPorDepartamento($IdDepartamento) { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarPorDepartamento ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorIdAtencionTipoServicio($idAtencion, $idTipoServicio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorIdAtencionTipoServicio ?,?", [$idAtencion, $idTipoServicio]); 
		return $data; 
	}

	public static function HIS_FACTCATALOGOSERVICIOSModificar($IdDiagCpt, $CodigoDiagCpt, $DescripcionDiagCpt, $EsCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_FACTCATALOGOSERVICIOSModificar ?,?,?,?,?", [$IdDiagCpt, $CodigoDiagCpt, $DescripcionDiagCpt, $EsCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicosEspecialidadModificar($IdMedicoEspecialidad, $IdMedico, $IdEspecialidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MedicosEspecialidadModificar ?,?,?,?", [$IdMedicoEspecialidad, $IdMedico, $IdEspecialidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesNacimientosSeleccionarPorId($IdNacimiento) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosSeleccionarPorId ?", [$IdNacimiento]); 
		return $data; 
	}

	public static function TiposFormatosCQxSelConRoles($IdEmpleado) { 
		$data = self::DB()->select("EXEC TiposFormatosCQxSelConRoles ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function LabFactCatalogoServiciosHospFiltraPorPuntoCarga($idPuntoCarga, $Filtro) { 
		$data = self::DB()->select("EXEC LabFactCatalogoServiciosHospFiltraPorPuntoCarga ?,?", [$idPuntoCarga, $Filtro]); 
		return $data; 
	}

	public static function AtenInteValorTallaPorSexoYDesviacion($InIdTipoSexo, $NroDesviacion) { 
		$data = self::DB()->select("EXEC AtenInteValorTallaPorSexoYDesviacion ?,?", [$InIdTipoSexo, $NroDesviacion]); 
		return $data; 
	}

	public static function CentrosPobladosModificar($IdDistrito, $Nombre, $IdCentroPoblado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CentrosPobladosModificar ?,?,?,?", [$IdDistrito, $Nombre, $IdCentroPoblado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGenerarPlanSuplemento($IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGenerarPlanSuplemento ?,?,?,?,?", [$IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmergenciaTipoVehiculoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaTipoVehiculoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarPorNroSerieNroDocumento($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarPorNroSerieNroDocumento ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function PerinatalCatalogoCptXidModulo($idModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCptXidModulo ?", [$idModulo]); 
		return $data; 
	}

	public static function CentrosCostoAgregar($Codigo, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CentrosCostoAgregar ?,?,?", [$Codigo, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AuditoriaAgregarV($IdEmpleado, $Accion, $IdRegistro, $Tabla, $idListItem, $nombrePC, $observaciones) { 
		$data = self::DB()->select("EXEC AuditoriaAgregarV ?,?,?,?,?,?,?", [$IdEmpleado, $Accion, $IdRegistro, $Tabla, $idListItem, $nombrePC, $observaciones]); 
		return $data; 
	}

	public static function RecetaCabeceraDetalleSeleccionaPorNroReceta($IdReceta) { 
		$data = self::DB()->select("EXEC RecetaCabeceraDetalleSeleccionaPorNroReceta ?", [$IdReceta]); 
		return $data; 
	}

	public static function CajaTurnoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CajaTurnoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ProControlesEliminar($IdPrograma, $IdProCabecera, $IdControl, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProControlesEliminar ?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosDeImagen($Filtro) { 
		$data = self::DB()->select("EXEC EmpleadosDeImagen ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxChequeoCirujanoCabEliminar($IdChequeoCirujanoCab, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxChequeoCirujanoCabEliminar ?,?", [$IdChequeoCirujanoCab, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesProcedimientosSeleccionarPorCuentaAtencionEInterconsulta($IdCuentaAtencion, $IdInterconsulta) { 
		$data = self::DB()->select("EXEC AtencionesProcedimientosSeleccionarPorCuentaAtencionEInterconsulta ?,?", [$IdCuentaAtencion, $IdInterconsulta]); 
		return $data; 
	}

	public static function FarmMovimientoVentasSeleccionarXIdServicioPacienteNull() { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasSeleccionarXIdServicioPacienteNull ", []); 
		return $data; 
	}

	public static function TiposProgramacionSeleccionarPorId($IdTipoProgramacion) { 
		$data = self::DB()->select("EXEC TiposProgramacionSeleccionarPorId ?", [$IdTipoProgramacion]); 
		return $data; 
	}

	public static function PacientesAgregar_x($IdPaisNacimiento, $ApellidoMaterno, $DireccionDomicilio, $Observacion, $IdTipoNumeracion, $IdPaisProcedencia, $ApellidoPaterno, $PrimerNombre, $SegundoNombre, $TercerNombre, $FechaNacimiento, $NroDocumento, $Telefono, $Autogenerado, $IdTipoSexo, $IdProcedencia, $IdGradoInstruccion, $IdEstadoCivil, $IdDocIdentidad, $IdTipoOcupacion, $IdCentroPobladoDomicilio, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $NroHistoriaClinica, $IdCentroPobladoNacimiento, $IdCentroPobladoProcedencia, $IdDistritoProcedencia, $IdDistritoDomicilio, $IdDistritoNacimiento, $FichaFamiliar, $IdEtnia, $GrupoSanguineo, $FactorRh, $UsoWebReniec, $IdIdioma, $Email, $madreDocumento, $madreApellidoPaterno, $madreApellidoMaterno, $madrePrimerNombre, $madreSegundoNombre, $NroOrdenHijo, $madreTipoDocumento, $sector, $sectorista, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesAgregar_x ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdPaisNacimiento, $ApellidoMaterno, $DireccionDomicilio, $Observacion, $IdTipoNumeracion, $IdPaisProcedencia, $ApellidoPaterno, $PrimerNombre, $SegundoNombre, $TercerNombre, $FechaNacimiento, $NroDocumento, $Telefono, $Autogenerado, $IdTipoSexo, $IdProcedencia, $IdGradoInstruccion, $IdEstadoCivil, $IdDocIdentidad, $IdTipoOcupacion, $IdCentroPobladoDomicilio, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $NroHistoriaClinica, $IdCentroPobladoNacimiento, $IdCentroPobladoProcedencia, $IdDistritoProcedencia, $IdDistritoDomicilio, $IdDistritoNacimiento, $FichaFamiliar, $IdEtnia, $GrupoSanguineo, $FactorRh, $UsoWebReniec, $IdIdioma, $Email, $madreDocumento, $madreApellidoPaterno, $madreApellidoMaterno, $madrePrimerNombre, $madreSegundoNombre, $NroOrdenHijo, $madreTipoDocumento, $sector, $sectorista, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionSeleccionarPorId($PeriodoReporte) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionSeleccionarPorId ?", [$PeriodoReporte]); 
		return $data; 
	}

	public static function pa_UsuarioRegURPA($IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_UsuarioRegURPA ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarAsistenciales() { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarAsistenciales ", []); 
		return $data; 
	}

	public static function AtencionesSisPorFechas($lcFechaInicio, $lcFechaFinal) { 
		$data = self::DB()->select("EXEC AtencionesSisPorFechas ?,?", [$lcFechaInicio, $lcFechaFinal]); 
		return $data; 
	}

	public static function HIS_FACTCATALOGOSERVICIOSEliminar($IdDiagCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_FACTCATALOGOSERVICIOSEliminar ?,?", [$IdDiagCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicosEspecialidadEliminarPorMedico($IdMedico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MedicosEspecialidadEliminarPorMedico ?,?", [$IdMedico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesNacimientosSeleccionarPorAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosSeleccionarPorAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TriajeEmergenciaVariableModificar($IdTriajeEmergenciaVariable, $IdTriajeEmergencia, $IdSignosVitales, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaVariableModificar ?,?,?,?,?,?,?,?,?", [$IdTriajeEmergenciaVariable, $IdTriajeEmergencia, $IdSignosVitales, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionConsultarXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionConsultarXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function AtenInteValorTallaModificar($IdValorTalla, $IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorTalla, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteValorTallaModificar ?,?,?,?,?,?", [$IdValorTalla, $IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorTalla, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CentrosPobladosEliminar($IdCentroPoblado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CentrosPobladosEliminar ?,?", [$IdCentroPoblado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGenerarPlanProcedimiento($IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGenerarPlanProcedimiento ?,?,?,?,?", [$IdPlanIntegralPaciente, $IdAtenInteGrupo, $IdAtenInteItemPlan, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmergenciaTipoTransporteSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaTipoTransporteSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CajaComprobantePagoServiciosPorNroSerieNroDocumento($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoServiciosPorNroSerieNroDocumento ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function PerinatalCatalogoCptSeleccionarTodoporIDModulo($IdModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCptSeleccionarTodoporIDModulo ?", [$IdModulo]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesSeleccionarPorId($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesSeleccionarPorId ?", [$idAtencion]); 
		return $data; 
	}

	public static function ConsultaServiciosXidServicio($idServicio) { 
		$data = self::DB()->select("EXEC ConsultaServiciosXidServicio ?", [$idServicio]); 
		return $data; 
	}

	public static function HIS_CabeceraEliminar($IdHisCabecera, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_CabeceraEliminar ?,?", [$IdHisCabecera, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxCorrelativoSeleccionarPorId($IdCorrelativo) { 
		$data = self::DB()->select("EXEC CQxCorrelativoSeleccionarPorId ?", [$IdCorrelativo]); 
		return $data; 
	}

	public static function ProDiagnosticosSeleccionarPorIdControl($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProDiagnosticosSeleccionarPorIdControl ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function EmpleadosCargosSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC EmpleadosCargosSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosPorIdAtencionIdProducto($idAtencion, $idProducto) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosPorIdAtencionIdProducto ?,?", [$idAtencion, $idProducto]); 
		return $data; 
	}

	public static function FarmMovimientoActualizarIdUsuarioPorMovTipoS($IdMovimiento, $MovNumero) { 
		$data = self::DB()->select("EXEC FarmMovimientoActualizarIdUsuarioPorMovTipoS ?,?", [$IdMovimiento, $MovNumero]); 
		return $data; 
	}

	public static function farmMovimientoVentasSeleccionarPorIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasSeleccionarPorIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function RolesReportesEliminarConsultar($IdRol) { 
		$data = self::DB()->select("EXEC RolesReportesEliminarConsultar ?", [$IdRol]); 
		return $data; 
	}

	public static function PacientesAgregar($IdPaisNacimiento, $ApellidoMaterno, $DireccionDomicilio, $Observacion, $IdTipoNumeracion, $IdPaisProcedencia, $ApellidoPaterno, $PrimerNombre, $SegundoNombre, $TercerNombre, $FechaNacimiento, $NroDocumento, $Telefono, $Autogenerado, $IdTipoSexo, $IdProcedencia, $IdGradoInstruccion, $IdEstadoCivil, $IdDocIdentidad, $IdTipoOcupacion, $IdCentroPobladoDomicilio, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $NroHistoriaClinica, $IdCentroPobladoNacimiento, $IdCentroPobladoProcedencia, $IdDistritoProcedencia, $IdDistritoDomicilio, $IdDistritoNacimiento, $FichaFamiliar, $IdEtnia, $GrupoSanguineo, $FactorRh, $UsoWebReniec, $IdIdioma, $Email, $madreDocumento, $madreApellidoPaterno, $madreApellidoMaterno, $madrePrimerNombre, $madreSegundoNombre, $NroOrdenHijo, $madreTipoDocumento, $sector, $sectorista, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdPaisNacimiento, $ApellidoMaterno, $DireccionDomicilio, $Observacion, $IdTipoNumeracion, $IdPaisProcedencia, $ApellidoPaterno, $PrimerNombre, $SegundoNombre, $TercerNombre, $FechaNacimiento, $NroDocumento, $Telefono, $Autogenerado, $IdTipoSexo, $IdProcedencia, $IdGradoInstruccion, $IdEstadoCivil, $IdDocIdentidad, $IdTipoOcupacion, $IdCentroPobladoDomicilio, $NombrePadre, $NombreMadre, $IdPaisDomicilio, $NroHistoriaClinica, $IdCentroPobladoNacimiento, $IdCentroPobladoProcedencia, $IdDistritoProcedencia, $IdDistritoDomicilio, $IdDistritoNacimiento, $FichaFamiliar, $IdEtnia, $GrupoSanguineo, $FactorRh, $UsoWebReniec, $IdIdioma, $Email, $madreDocumento, $madreApellidoPaterno, $madreApellidoMaterno, $madrePrimerNombre, $madreSegundoNombre, $NroOrdenHijo, $madreTipoDocumento, $sector, $sectorista, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionModificar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecHospitalizacion, $AreaProcedencia, $NumColMedSolicitoIngHospitalizacion, $PrimerdiagIngresoHospitalizacion, $SegundoDiagIngresoHospitalizacion, $TercerDiagIngresoHospitalizacion, $TipPerRespAtencionAltaOParto, $NumColeProfResponsable, $PrimerdiagEgresoHospitalizacion, $SegundoDiagEgresoHospitalizacion, $TercerDiagEgresoHospitalizacion, $MotivoAltaEstablecimiento, $FecAlta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecHospitalizacion, $AreaProcedencia, $NumColMedSolicitoIngHospitalizacion, $PrimerdiagIngresoHospitalizacion, $SegundoDiagIngresoHospitalizacion, $TercerDiagIngresoHospitalizacion, $TipPerRespAtencionAltaOParto, $NumColeProfResponsable, $PrimerdiagEgresoHospitalizacion, $SegundoDiagEgresoHospitalizacion, $TercerDiagEgresoHospitalizacion, $MotivoAltaEstablecimiento, $FecAlta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ListarProcdimientosRegistrodeAnestesiologia($idPs) { 
		$data = self::DB()->select("EXEC ListarProcdimientosRegistrodeAnestesiologia ?", [$idPs]); 
		return $data; 
	}

	public static function EspecialidadesModificar($IdEspecialidad, $Nombre, $IdDepartamento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EspecialidadesModificar ?,?,?,?", [$IdEspecialidad, $Nombre, $IdDepartamento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HGJ_SP_REPORTE_CONSUMO_PACIENTE($IdPaciente, $FechaInicio, $HoraInicio, $FechaFin, $HoraFin, $IdCuenta, $tipo) { 
		$data = self::DB()->select("EXEC HGJ_SP_REPORTE_CONSUMO_PACIENTE ?,?,?,?,?,?,?", [$IdPaciente, $FechaInicio, $HoraInicio, $FechaFin, $HoraFin, $IdCuenta, $tipo]); 
		return $data; 
	}

	public static function AtencionesSinAdmHospitalizacion($ProvieneDeEmergencia) { 
		$data = self::DB()->select("EXEC AtencionesSinAdmHospitalizacion ?", [$ProvieneDeEmergencia]); 
		return $data; 
	}

	public static function HIS_FACTCATALOGOSERVICIOSAgregar($IdDiagCpt, $CodigoDiagCpt, $DescripcionDiagCpt, $EsCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_FACTCATALOGOSERVICIOSAgregar ?,?,?,?,?", [$IdDiagCpt, $CodigoDiagCpt, $DescripcionDiagCpt, $EsCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicosEspecialidadEliminarPorIdMedico($IdMedico) { 
		$data = self::DB()->select("EXEC MedicosEspecialidadEliminarPorIdMedico ?", [$IdMedico]); 
		return $data; 
	}

	public static function AtencionesNacimientosModificar($IdAtencion, $IdCondicionRN, $IdTipoSexo, $Peso, $Talla, $EdadSemanas, $FechaNacimiento, $IdNacimiento, $apgar_1, $apgar_5, $ClamplajeFecha, $NroOrdenHijoEnParto, $NroOrdenHijo, $idPacienteNacido, $docIdentidad, $IdDocIdentidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdAtencion, $IdCondicionRN, $IdTipoSexo, $Peso, $Talla, $EdadSemanas, $FechaNacimiento, $IdNacimiento, $apgar_1, $apgar_5, $ClamplajeFecha, $NroOrdenHijoEnParto, $NroOrdenHijo, $idPacienteNacido, $docIdentidad, $IdDocIdentidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TriajeEmergenciaVariableEliminar($IdTriajeEmergenciaVariable, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaVariableEliminar ?,?", [$IdTriajeEmergenciaVariable, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionEliminar($IdCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionEliminar ?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteValorTallaEliminar($IdValorTalla, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteValorTallaEliminar ?,?", [$IdValorTalla, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado($IdCentroPoblado) { 
		$data = self::DB()->select("EXEC CentrosPobladosDevuelveDptoProvDistritoSegunIdCentroPoblado ?", [$IdCentroPoblado]); 
		return $data; 
	}

	public static function AtenIntePlanProcedimientoPacienteSeleccionarPorId($IdPlanProcedimientoPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanProcedimientoPacienteSeleccionarPorId ?", [$IdPlanProcedimientoPaciente]); 
		return $data; 
	}

	public static function EmergenciaTipoEventoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaTipoEventoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CajaComprobantePagoFiltroPorNroSerieDocumentoOporRangoFechas($NroSerie, $NroDocumento, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoFiltroPorNroSerieDocumentoOporRangoFechas ?,?,?,?", [$NroSerie, $NroDocumento, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function PerinatalCatalogoCptSeleccionarPorIdModulo($IdModulo) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCptSeleccionarPorIdModulo ?", [$IdModulo]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesSeleccionar1eraFila($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesSeleccionar1eraFila ?", [$idAtencion]); 
		return $data; 
	}

	public static function ConsultaRecetaDetalleXIdReceta($IdReceta) { 
		$data = self::DB()->select("EXEC ConsultaRecetaDetalleXIdReceta ?", [$IdReceta]); 
		return $data; 
	}

	public static function HIS_CabeceraAgregar($IdHisLote, $NroHojaHis, $NroFormato, $IdTurno, $IdUsuario, $IdEstadoHis, $IdMedico, $IdEstablecimiento, $IdServicio, $FechaCreacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_CabeceraAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdHisLote, $NroHojaHis, $NroFormato, $IdTurno, $IdUsuario, $IdEstadoHis, $IdMedico, $IdEstablecimiento, $IdServicio, $FechaCreacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxCorrelativoModificar($IdCorrelativo, $Descripcion, $IdS, $Id, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxCorrelativoModificar ?,?,?,?,?,?,?,?,?,?", [$IdCorrelativo, $Descripcion, $IdS, $Id, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmUnidosisSeleccionarTodos() { 
		$data = self::DB()->select("EXEC farmUnidosisSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ProDiagnosticosSeleccionarPorId($IdPrograma) { 
		$data = self::DB()->select("EXEC ProDiagnosticosSeleccionarPorId ?", [$IdPrograma]); 
		return $data; 
	}

	public static function FacturacionPaquetesSeleccionarPorFiltro1($lcFiltro) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesSeleccionarPorFiltro1 ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxChequeoCirujanoDetEliminar($IdChequeoCirujanoDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxChequeoCirujanoDetEliminar ?,?", [$IdChequeoCirujanoDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosDeLab($IdFiltro) { 
		$data = self::DB()->select("EXEC EmpleadosDeLab ?", [$IdFiltro]); 
		return $data; 
	}

	public static function farmPreVentaDetalleSeleccionarPorId($idPreventa) { 
		$data = self::DB()->select("EXEC farmPreVentaDetalleSeleccionarPorId ?", [$idPreventa]); 
		return $data; 
	}

	public static function RolesReportesConsultar() { 
		$data = self::DB()->select("EXEC RolesReportesConsultar ", []); 
		return $data; 
	}

	public static function PacientesAdicionaAutogeneradoHoraNacimiento() { 
		$data = self::DB()->select("EXEC PacientesAdicionaAutogeneradoHoraNacimiento ", []); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionEliminar($PeriodoReporte, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionEliminar ?,?", [$PeriodoReporte, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQRecuperacionPostAnestesicaCabListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQRecuperacionPostAnestesicaCabListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function HistoriasClinicasGenerarNroHistoria($p2, $IdTipoNumeracion) { 

		$query = "SET NOCOUNT ON;
        declare @p2 int;
        set @p2=?;
        exec HistoriasClinicasGenerarNroHistoria ?,@p2 output;
        select @p2 as p2";
		$data = self::DB()->select($query, [$p2, $IdTipoNumeracion]); 

		// $data = self::DB()->select("EXEC HistoriasClinicasGenerarNroHistoria ?", [$IdTipoNumeracion]); 
		return $data; 
	}

	public static function AtencionesSelecionarPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSelecionarPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function HIS_EstadosLoteSeleccionarTodos() { 
		$data = self::DB()->select("EXEC HIS_EstadosLoteSeleccionarTodos ", []); 
		return $data; 
	}

	public static function MedicosEspecialidadEliminar($IdMedicoEspecialidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MedicosEspecialidadEliminar ?,?", [$IdMedicoEspecialidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesNacimientosEliminarXIdAtencion($lIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosEliminarXIdAtencion ?", [$lIdAtencion]); 
		return $data; 
	}

	public static function TriajeEmergenciaVariableAgregar($IdTriajeEmergencia, $IdSignosVitales, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaVariableAgregar ?,?,?,?,?,?,?,?", [$IdTriajeEmergencia, $IdSignosVitales, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_LotesXIdEstablecimiento($ml_IdEstablecimientoActual) { 
		$data = self::DB()->select("EXEC HIS_LotesXIdEstablecimiento ?", [$ml_IdEstablecimientoActual]); 
		return $data; 
	}

	public static function AtenInteValorTallaAgregar($IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorTalla, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteValorTallaAgregar ?,?,?,?,?", [$IdTipoSexo, $EdadMeses, $NroDesviacion, $ValorTalla, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProgramacionMedicaAgregar($IdEspecialidad, $IdTurno, $Color, $IdServicio, $IdMedico, $IdDepartamento, $IdTipoServicio, $Fecha, $HoraInicio, $HoraFin, $Descripcion, $IdTipoProgramacion, $FechaReg, $TiempoPromedioAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdEspecialidad, $IdTurno, $Color, $IdServicio, $IdMedico, $IdDepartamento, $IdTipoServicio, $Fecha, $HoraInicio, $HoraFin, $Descripcion, $IdTipoProgramacion, $FechaReg, $TiempoPromedioAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanProcedimientoPacienteModificar($IdPlanProcedimientoPaciente, $IdPlanIntegralPaciente, $IdProducto, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $CodigoHIS, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanProcedimientoPacienteModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdPlanProcedimientoPaciente, $IdPlanIntegralPaciente, $IdProducto, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $CodigoHIS, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PeriodoTiempoSeleccionarPorId($IdPeriodoTiempo) { 
		$data = self::DB()->select("EXEC PeriodoTiempoSeleccionarPorId ?", [$IdPeriodoTiempo]); 
		return $data; 
	}

	public static function CajaComprobantePagoServiciosPorIdComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoServiciosPorIdComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function PerinatalCatalogoCptModificarCodigoHIS($IdModulo, $IdLista, $IdProducto, $CodigoHIS) { 
		$data = self::DB()->select("EXEC PerinatalCatalogoCptModificarCodigoHIS ?,?,?,?", [$IdModulo, $IdLista, $IdProducto, $CodigoHIS]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesModificarImprimioFicha($idAtencion, $SeImprimioFicha) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesModificarImprimioFicha ?,?", [$idAtencion, $SeImprimioFicha]); 
		return $data; 
	}

	public static function ConsultaRecetaDetallePorID($IdReceta) { 
		$data = self::DB()->select("EXEC ConsultaRecetaDetallePorID ?", [$IdReceta]); 
		return $data; 
	}

	public static function HIS_Detalle_VerificaEliminar($IdHisLote, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_Detalle_VerificaEliminar ?,?", [$IdHisLote, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxCorrelativoEliminar($IdCorrelativo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxCorrelativoEliminar ?,?", [$IdCorrelativo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProDiagnosticosEliminarTodos($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProDiagnosticosEliminarTodos ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function AtencionesProcedimientosSeleccionarPorCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesProcedimientosSeleccionarPorCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function CQxAnestesiaRegionalListar($idordenoperatoriamq) { 
		$data = self::DB()->select("EXEC CQxAnestesiaRegionalListar ?", [$idordenoperatoriamq]); 
		return $data; 
	}

	public static function DepartamentosHospitalSeleccionaPorTipoServicio($IdTipoServicio) { 
		$data = self::DB()->select("EXEC DepartamentosHospitalSeleccionaPorTipoServicio ?", [$IdTipoServicio]); 
		return $data; 
	}

	public static function farmPreVentaDetalleModificar($idPreventa, $idProducto, $item, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmPreVentaDetalleModificar ?,?,?,?,?,?,?", [$idPreventa, $idProducto, $item, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesReportesAgregar($idRol, $idReporte, $tieneAcceso) { 
		$data = self::DB()->select("EXEC RolesReportesAgregar ?,?,?", [$idRol, $idReporte, $tieneAcceso]); 
		return $data; 
	}

	public static function PacientesActualizarNroHistoriaYTipoNumeracion($NroHistoriaClinica, $IdTipoNumeracion, $IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesActualizarNroHistoriaYTipoNumeracion ?,?,?", [$NroHistoriaClinica, $IdTipoNumeracion, $IdPaciente]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_HospitalizacionAgregar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecHospitalizacion, $AreaProcedencia, $NumColMedSolicitoIngHospitalizacion, $PrimerdiagIngresoHospitalizacion, $SegundoDiagIngresoHospitalizacion, $TercerDiagIngresoHospitalizacion, $TipPerRespAtencionAltaOParto, $NumColeProfResponsable, $PrimerdiagEgresoHospitalizacion, $SegundoDiagEgresoHospitalizacion, $TercerDiagEgresoHospitalizacion, $MotivoAltaEstablecimiento, $FecAlta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_HospitalizacionAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecHospitalizacion, $AreaProcedencia, $NumColMedSolicitoIngHospitalizacion, $PrimerdiagIngresoHospitalizacion, $SegundoDiagIngresoHospitalizacion, $TercerDiagIngresoHospitalizacion, $TipPerRespAtencionAltaOParto, $NumColeProfResponsable, $PrimerdiagEgresoHospitalizacion, $SegundoDiagEgresoHospitalizacion, $TercerDiagEgresoHospitalizacion, $MotivoAltaEstablecimiento, $FecAlta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxProgramacionSalaSelEpicrisis($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaSelEpicrisis ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function TiposOrigenAtencionSeleccionarViasDeHospitalizacion($TipoServicioHosp) { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionSeleccionarViasDeHospitalizacion ?", [$TipoServicioHosp]); 
		return $data; 
	}

	public static function AtencionesSeleccionaSoloSISxFechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionaSoloSISxFechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FacturacionBienesInsumosModificar($IdUsuarioAutorizaPendiente, $IdProducto, $PrecioUnitario, $Cantidad, $IdEstadoFacturacion, $IdPartidaPresupuestal, $IdCentroCosto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $TotalPorPagar, $IdReceta, $IdComprobantePago, $IdFacturacionBienes, $IdUsuarioAutorizaSeguro, $IdOrden, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $IdPuntoCarga, $FechaCreacion, $FechaModificacion, $IdUsuarioCrea, $IdusuarioModifica, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionBienesInsumosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdUsuarioAutorizaPendiente, $IdProducto, $PrecioUnitario, $Cantidad, $IdEstadoFacturacion, $IdPartidaPresupuestal, $IdCentroCosto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $TotalPorPagar, $IdReceta, $IdComprobantePago, $IdFacturacionBienes, $IdUsuarioAutorizaSeguro, $IdOrden, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $IdPuntoCarga, $FechaCreacion, $FechaModificacion, $IdUsuarioCrea, $IdusuarioModifica, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function MedicosEspecialidadAgregar($IdMedico, $IdEspecialidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MedicosEspecialidadAgregar ?,?,?", [$IdMedico, $IdEspecialidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesNacimientosEliminar($IdNacimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosEliminar ?,?", [$IdNacimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TriajeEmergenciaPAModificar($IdTriajeEmergencia, $valor) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaPAModificar ?,?", [$IdTriajeEmergencia, $valor]); 
		return $data; 
	}

	public static function HIS_LotesValidarLoteHIS_UltimoLoteNoCerrado($IdEstablecimiento, $Anio, $Mes) { 
		$data = self::DB()->select("EXEC HIS_LotesValidarLoteHIS_UltimoLoteNoCerrado ?,?,?", [$IdEstablecimiento, $Anio, $Mes]); 
		return $data; 
	}

	public static function AtenIntePreguntaSeleccionarPorId($IdPregunta) { 
		$data = self::DB()->select("EXEC AtenIntePreguntaSeleccionarPorId ?", [$IdPregunta]); 
		return $data; 
	}

	public static function ProgramacionMedicaActualizaTiempoPromedioAtencion($idProgramacion, $TiempoPromedioAtencion) { 
		$data = self::DB()->select("EXEC ProgramacionMedicaActualizaTiempoPromedioAtencion ?,?", [$idProgramacion, $TiempoPromedioAtencion]); 
		return $data; 
	}

	public static function AtenIntePlanProcedimientoPacienteModFechaProgramada($IdPlanProcedimientoPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanProcedimientoPacienteModFechaProgramada ?,?,?,?", [$IdPlanProcedimientoPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PeriodoTiempoModificar($IdPeriodoTiempo, $PeriodoTiempo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PeriodoTiempoModificar ?,?,?", [$IdPeriodoTiempo, $PeriodoTiempo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaTiposComprobanteSeleccionarDocSunat() { 
		$data = self::DB()->select("EXEC CajaTiposComprobanteSeleccionarDocSunat ", []); 
		return $data; 
	}

	public static function CQxProcedimientosSeleccionarPorId($IdProducto) { 
		$data = self::DB()->select("EXEC CQxProcedimientosSeleccionarPorId ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesModificar($idAtencion, $DireccionDomicilio, $NombreAcompaniante, $Observacion, $ProximaCita, $NumeroDeHijos, $IdSiaSis, $FuaCodigoPrestacion, $SisCodigo, $IdTipoReferenciaDestino, $IdTipoReferenciaOrigen, $IdEstablecimientoDestino, $IdEstablecimientoOrigen, $IdEstablecimientoNoMinsaDestino, $IdEstablecimientoNoMinsaOrigen, $HuboInfeccionIntraHospitalaria, $TieneNecropsia, $IdMedicoRespNacimiento, $RecienNacido, $NroReferenciaOrigen, $NroReferenciaDestino, $referenciaOservicio, $referenciaOidDiagnostico, $referenciaDservicio, $referenciaDfextension, $referenciaDftramite, $referenciaOdniMedico, $acompanianteDNI, $emergenciaCorrelativo, $sisAfiliacion, $idAtencionEmeg_CE, $ReferenciaMedicoOColeg, $ReferenciaMedicoOIdcolegio, $idServicioDestino, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idAtencion, $DireccionDomicilio, $NombreAcompaniante, $Observacion, $ProximaCita, $NumeroDeHijos, $IdSiaSis, $FuaCodigoPrestacion, $SisCodigo, $IdTipoReferenciaDestino, $IdTipoReferenciaOrigen, $IdEstablecimientoDestino, $IdEstablecimientoOrigen, $IdEstablecimientoNoMinsaDestino, $IdEstablecimientoNoMinsaOrigen, $HuboInfeccionIntraHospitalaria, $TieneNecropsia, $IdMedicoRespNacimiento, $RecienNacido, $NroReferenciaOrigen, $NroReferenciaDestino, $referenciaOservicio, $referenciaOidDiagnostico, $referenciaDservicio, $referenciaDfextension, $referenciaDftramite, $referenciaOdniMedico, $acompanianteDNI, $emergenciaCorrelativo, $sisAfiliacion, $idAtencionEmeg_CE, $ReferenciaMedicoOColeg, $ReferenciaMedicoOIdcolegio, $idServicioDestino, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ConsultaRecetaCabeceraXIdPuntoCarga($DocumentoDespacho) { 
		$data = self::DB()->select("EXEC ConsultaRecetaCabeceraXIdPuntoCarga ?", [$DocumentoDespacho]); 
		return $data; 
	}

	public static function CuentasYtarifasSeleccionar() { 
		$data = self::DB()->select("EXEC CuentasYtarifasSeleccionar ", []); 
		return $data; 
	}

	public static function CQxEtapasAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxEtapasAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProDiagnosticosEliminar($IdPrograma, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProDiagnosticosEliminar ?,?", [$IdPrograma, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicioMAR($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicioMAR ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxAnestesiaRegionalDetSeleccionarPorId($IdAnestesiaRegionalDet) { 
		$data = self::DB()->select("EXEC CQxAnestesiaRegionalDetSeleccionarPorId ?", [$IdAnestesiaRegionalDet]); 
		return $data; 
	}

	public static function MedicosEliminar($IdMedico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MedicosEliminar ?,?", [$IdMedico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmPreVentaDetalleEliminar($idPreventa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmPreVentaDetalleEliminar ?,?", [$idPreventa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SacarGruposLaboratorio() { 
		$data = self::DB()->select("EXEC SacarGruposLaboratorio ", []); 
		return $data; 
	}

	public static function PacientesActualizarNroHistoriaClinica($NroHistoriaNew, $NroHistoriaActual) { 
		$data = self::DB()->select("EXEC PacientesActualizarNroHistoriaClinica ?,?", [$NroHistoriaNew, $NroHistoriaActual]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_EmergenciaSeleccionarPorId($PeriodoReporte) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_EmergenciaSeleccionarPorId ?", [$PeriodoReporte]); 
		return $data; 
	}

	public static function FacturacionPaquetesXidComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesXidComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function TiposOrigenAtencionSeleccionarViasDeConsultoriosExternos() { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionSeleccionarViasDeConsultoriosExternos ", []); 
		return $data; 
	}

	public static function atencionesSeleccionarXtipoFinanciamiento($lnIdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC atencionesSeleccionarXtipoFinanciamiento ?", [$lnIdtipoFinanciamiento]); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function MedicosObtenerDepartamento($IdMedico) { 
		$data = self::DB()->select("EXEC MedicosObtenerDepartamento ?", [$IdMedico]); 
		return $data; 
	}

	public static function AtencionesNacimientosAsignaNULLidPacienteNacido($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosAsignaNULLidPacienteNacido ?", [$idPaciente]); 
		return $data; 
	}

	public static function TriajeEmergenciaEliminar($IdTriajeEmergencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaEliminar ?,?", [$IdTriajeEmergencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_LotesValidarLoteHIS_UltimoLoteCerrado($ml_IdEstablecimientoActual) { 
		$data = self::DB()->select("EXEC HIS_LotesValidarLoteHIS_UltimoLoteCerrado ?", [$ml_IdEstablecimientoActual]); 
		return $data; 
	}

	public static function AtenIntePreguntaModificar($IdPregunta, $Pregunta, $TipoRespuesta, $TipoValorRespuesta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePreguntaModificar ?,?,?,?,?", [$IdPregunta, $Pregunta, $TipoRespuesta, $TipoValorRespuesta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosSelecionarPorIdAreaTramitaSeguro($IdAreaTramitaSeguro) { 
		$data = self::DB()->select("EXEC FactReembolsosSelecionarPorIdAreaTramitaSeguro ?", [$IdAreaTramitaSeguro]); 
		return $data; 
	}

	public static function AtenIntePlanProcedimientoPacienteEliminar($IdPlanProcedimientoPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanProcedimientoPacienteEliminar ?,?", [$IdPlanProcedimientoPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PeriodoTiempoEliminar($IdPeriodoTiempo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PeriodoTiempoEliminar ?,?", [$IdPeriodoTiempo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaTiposComprobanteSeleccionarDocFarmacia() { 
		$data = self::DB()->select("EXEC CajaTiposComprobanteSeleccionarDocFarmacia ", []); 
		return $data; 
	}

	public static function CQxProcedimientosFiltrar($id, $nombre) { 
		$data = self::DB()->select("EXEC CQxProcedimientosFiltrar ?,?", [$id, $nombre]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesEliminar($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesEliminar ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoAgregar($MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdImagEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoAgregar ?,?,?,?,?,?,?", [$MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdImagEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CuentasAtencionSeleccionarIdPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC CuentasAtencionSeleccionarIdPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function HIS_situacioModificar($IdHisSituacio, $valores, $descripcio, $codigo, $est, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_situacioModificar ?,?,?,?,?,?", [$IdHisSituacio, $valores, $descripcio, $codigo, $est, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasSalasSeleccionarTodas() { 
		$data = self::DB()->select("EXEC SiCitasSalasSeleccionarTodas ", []); 
		return $data; 
	}

	public static function ProDiagnosticosAgregar($IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $Principal, $labConfHIS, $IdSubClasificacionDX, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProDiagnosticosAgregar ?,?,?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $Principal, $labConfHIS, $IdSubClasificacionDX, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicio($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarCEPorCuentaPorHistoriaPorApellidosPorServicio ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxAnestesiaRegionalDetModificar($IdAnestesiaRegionalDet, $IdRegistroAnestesiologiaCab, $IdTecnicaAnestesiaRegional, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaRegionalDetModificar ?,?,?,?,?,?,?,?,?", [$IdAnestesiaRegionalDet, $IdRegistroAnestesiologiaCab, $IdTecnicaAnestesiaRegional, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicosAgregar($IdEmpleado, $Colegiatura, $loteHis, $idColegioHIS, $rne, $egresado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MedicosAgregar ?,?,?,?,?,?,?", [$IdEmpleado, $Colegiatura, $loteHis, $idColegioHIS, $rne, $egresado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmPreVentaDetalleDevuelveTodosItems($idPreventa) { 
		$data = self::DB()->select("EXEC FarmPreVentaDetalleDevuelveTodosItems ?", [$idPreventa]); 
		return $data; 
	}

	public static function RolesSeleccionarXidentificador($lIdRol) { 
		$data = self::DB()->select("EXEC RolesSeleccionarXidentificador ?", [$lIdRol]); 
		return $data; 
	}

	public static function PacientesActualizarGrupoSanYfactorRH($lnIdPaciente, $lcGrupoSanguineo, $lcFactorRh) { 
		$data = self::DB()->select("EXEC PacientesActualizarGrupoSanYfactorRH ?,?,?", [$lnIdPaciente, $lcGrupoSanguineo, $lcFactorRh]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_EmergenciaModificar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecIngrEmergencia, $HorIngrEmergencia, $DiagnosticoEmergencia, $TipoDiagnostico, $FecAltaEmergencia, $HorAltaEmergencia, $CondicionAlta, $ResultadoAtencionEmergencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_EmergenciaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecIngrEmergencia, $HorIngrEmergencia, $DiagnosticoEmergencia, $TipoDiagnostico, $FecAltaEmergencia, $HorAltaEmergencia, $CondicionAlta, $ResultadoAtencionEmergencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionPaquetesSeleccionaXIdPuntoCArga($IdPuntoCArga) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesSeleccionaXIdPuntoCArga ?", [$IdPuntoCArga]); 
		return $data; 
	}

	public static function TiposOrigenAtencionSeleccionarViasDeConsultoriosEmergencia() { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionSeleccionarViasDeConsultoriosEmergencia ", []); 
		return $data; 
	}

	public static function AtencionesSeleccionarXidentificador($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarXidentificador ?", [$IdAtencion]); 
		return $data; 
	}

	public static function FacturacionBienesInsumosAgregar($IdUsuarioAutorizaPendiente, $IdProducto, $PrecioUnitario, $Cantidad, $IdEstadoFacturacion, $IdPartidaPresupuestal, $IdCentroCosto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $TotalPorPagar, $IdReceta, $IdComprobantePago, $IdUsuarioAutorizaSeguro, $IdOrden, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $IdPuntoCarga, $FechaCreacion, $FechaModificacion, $IdUsuarioCrea, $IdusuarioModifica, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionBienesInsumosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdUsuarioAutorizaPendiente, $IdProducto, $PrecioUnitario, $Cantidad, $IdEstadoFacturacion, $IdPartidaPresupuestal, $IdCentroCosto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $TotalPorPagar, $IdReceta, $IdComprobantePago, $IdUsuarioAutorizaSeguro, $IdOrden, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdComprobantePagoDevolucion, $IdPuntoCarga, $FechaCreacion, $FechaModificacion, $IdUsuarioCrea, $IdusuarioModifica, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospXidTipoFinanciamiento($idProducto, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospXidTipoFinanciamiento ?,?", [$idProducto, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function AtencionesNacimientosAgregar($IdAtencion, $IdCondicionRN, $IdTipoSexo, $Peso, $Talla, $EdadSemanas, $FechaNacimiento, $apgar_1, $apgar_5, $ClamplajeFecha, $NroOrdenHijoEnParto, $NroOrdenHijo, $idPacienteNacido, $docIdentidad, $IdDocIdentidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdAtencion, $IdCondicionRN, $IdTipoSexo, $Peso, $Talla, $EdadSemanas, $FechaNacimiento, $apgar_1, $apgar_5, $ClamplajeFecha, $NroOrdenHijoEnParto, $NroOrdenHijo, $idPacienteNacido, $docIdentidad, $IdDocIdentidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposTarifaSinDetalle() { 
		$data = self::DB()->select("EXEC TiposTarifaSinDetalle ", []); 
		return $data; 
	}

	public static function HIS_LotesValidarLoteHIS_LoteExiste($IdEstablecimiento, $Lote, $NroHojas, $Mes, $Anio) { 
		$data = self::DB()->select("EXEC HIS_LotesValidarLoteHIS_LoteExiste ?,?,?,?,?", [$IdEstablecimiento, $Lote, $NroHojas, $Mes, $Anio]); 
		return $data; 
	}

	public static function AtenIntePreguntaEliminar($IdPregunta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePreguntaEliminar ?,?", [$IdPregunta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosSelecionarPorAreaTramitaSeguroYCuentaAtencion($IdAreaTramitaSeguro, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactReembolsosSelecionarPorAreaTramitaSeguroYCuentaAtencion ?,?", [$IdAreaTramitaSeguro, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function AtenIntePlanProcedimientoPacienteAgregar($IdPlanIntegralPaciente, $IdProducto, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $CodigoHIS, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanProcedimientoPacienteAgregar ?,?,?,?,?,?,?,?,?,?,?", [$IdPlanIntegralPaciente, $IdProducto, $IdPlanAtencion, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $CodigoHIS, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PeriodoTiempoAgregar($PeriodoTiempo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PeriodoTiempoAgregar ?,?", [$PeriodoTiempo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoVentasDetalleSeleccionarPorNBoleta($DocumentoNumero) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasDetalleSeleccionarPorNBoleta ?", [$DocumentoNumero]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaValidarUsuario($idordenoperatoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaValidarUsuario ?", [$idordenoperatoria]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesAgregar($idAtencion, $DireccionDomicilio, $NombreAcompaniante, $Observacion, $ProximaCita, $NumeroDeHijos, $IdSiaSis, $FuaCodigoPrestacion, $SisCodigo, $IdTipoReferenciaDestino, $IdTipoReferenciaOrigen, $IdEstablecimientoDestino, $IdEstablecimientoOrigen, $IdEstablecimientoNoMinsaDestino, $IdEstablecimientoNoMinsaOrigen, $HuboInfeccionIntraHospitalaria, $TieneNecropsia, $IdMedicoRespNacimiento, $RecienNacido, $NroReferenciaOrigen, $NroReferenciaDestino, $referenciaOservicio, $referenciaOidDiagnostico, $referenciaDservicio, $referenciaDfextension, $referenciaDftramite, $referenciaOdniMedico, $acompanianteDNI, $emergenciaCorrelativo, $sisAfiliacion, $idAtencionEmeg_CE, $ReferenciaMedicoOColeg, $ReferenciaMedicoOIdcolegio, $idServicioDestino, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idAtencion, $DireccionDomicilio, $NombreAcompaniante, $Observacion, $ProximaCita, $NumeroDeHijos, $IdSiaSis, $FuaCodigoPrestacion, $SisCodigo, $IdTipoReferenciaDestino, $IdTipoReferenciaOrigen, $IdEstablecimientoDestino, $IdEstablecimientoOrigen, $IdEstablecimientoNoMinsaDestino, $IdEstablecimientoNoMinsaOrigen, $HuboInfeccionIntraHospitalaria, $TieneNecropsia, $IdMedicoRespNacimiento, $RecienNacido, $NroReferenciaOrigen, $NroReferenciaDestino, $referenciaOservicio, $referenciaOidDiagnostico, $referenciaDservicio, $referenciaDfextension, $referenciaDftramite, $referenciaOdniMedico, $acompanianteDNI, $emergenciaCorrelativo, $sisAfiliacion, $idAtencionEmeg_CE, $ReferenciaMedicoOColeg, $ReferenciaMedicoOIdcolegio, $idServicioDestino, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosSelecionarPorAnioYAreatsYPlan($Anio, $idFuenteFinanciamiento, $idAreaTramitaSeguro) { 
		$data = self::DB()->select("EXEC FactReembolsosSelecionarPorAnioYAreatsYPlan ?,?,?", [$Anio, $idFuenteFinanciamiento, $idAreaTramitaSeguro]); 
		return $data; 
	}

	public static function CitasMuestraAteriores($IdPaciente) { 
		$data = self::DB()->select("EXEC CitasMuestraAteriores ?", [$IdPaciente]); 
		return $data; 
	}

	public static function HIS_situacioEliminar($IdHisSituacio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_situacioEliminar ?,?", [$IdHisSituacio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MovimientosFormatosSeleccionarPorIdentificador($IdMovimientoF) { 
		$data = self::DB()->select("EXEC MovimientosFormatosSeleccionarPorIdentificador ?", [$IdMovimientoF]); 
		return $data; 
	}

	public static function ArchiveroServicioFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC ArchiveroServicioFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxAnestesiaRegionalDetEliminar($IdAnestesiaRegionalDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaRegionalDetEliminar ?,?", [$IdAnestesiaRegionalDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosAgregar($IdCentroCosto, $IdPartida, $IdSubGrupoFarmacologico, $IdGrupoFarmacologico, $NombreComercial, $Nombre, $Codigo, $IdUsuarioAuditoria, $PrecioCompra, $PrecioDistribucion, $PrecioDonacion, $PrecioUltCompra, $idTipoSalidaBienInsumo, $StockMinimo, $TipoProducto, $Denominacion, $Concentracion, $Presentacion, $FormaFarmaceutica, $MaterialEnvase, $PresentacionEnvase, $Fabricante, $IdPaisOrigen, $Petitorio, $TipoProductoSismed) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdCentroCosto, $IdPartida, $IdSubGrupoFarmacologico, $IdGrupoFarmacologico, $NombreComercial, $Nombre, $Codigo, $IdUsuarioAuditoria, $PrecioCompra, $PrecioDistribucion, $PrecioDonacion, $PrecioUltCompra, $idTipoSalidaBienInsumo, $StockMinimo, $TipoProducto, $Denominacion, $Concentracion, $Presentacion, $FormaFarmaceutica, $MaterialEnvase, $PresentacionEnvase, $Fabricante, $IdPaisOrigen, $Petitorio, $TipoProductoSismed]); 
		return $data; 
	}

	public static function farmPreVentaDetalleAgregar($idPreventa, $idProducto, $item, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmPreVentaDetalleAgregar ?,?,?,?,?,?,?", [$idPreventa, $idProducto, $item, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC RolesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesActualizarAtencionPacienteSSES($IdPaciente, $FechaIngreso, $Edad, $IdTipoEdad) { 
		$data = self::DB()->select("EXEC PacientesActualizarAtencionPacienteSSES ?,?,?,?", [$IdPaciente, $FechaIngreso, $Edad, $IdTipoEdad]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_EmergenciaEliminar() { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_EmergenciaEliminar ", []); 
		return $data; 
	}

	public static function FacturacionPaquetesSeleccionarPorId($idComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesSeleccionarPorId ?", [$idComprobantePago]); 
		return $data; 
	}

	public static function TiposOrigenAtencionSeleccionarPorId($IdOrigenAtencion) { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionSeleccionarPorId ?", [$IdOrigenAtencion]); 
		return $data; 
	}

	public static function AtencionesSeleccionarXfechaEgresoMedico($FechaEgresoIni, $FechaEgresoFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarXfechaEgresoMedico ?,?,?", [$FechaEgresoIni, $FechaEgresoFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionPtosSeleccionarTodo() { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionPtosSeleccionarTodo ", []); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosEliminar($IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosEliminar ?,?", [$IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaSeleccionarPorIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaSeleccionarPorIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function Enfermeria_CatalogoVariablesSeleccionar() { 
		$data = self::DB()->select("EXEC Enfermeria_CatalogoVariablesSeleccionar ", []); 
		return $data; 
	}

	public static function HIS_LotesSeleccionarPorId($IdHisLote) { 
		$data = self::DB()->select("EXEC HIS_LotesSeleccionarPorId ?", [$IdHisLote]); 
		return $data; 
	}

	public static function AtenIntePreguntaAgregar($Pregunta, $TipoRespuesta, $TipoValorRespuesta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePreguntaAgregar ?,?,?,?", [$Pregunta, $TipoRespuesta, $TipoValorRespuesta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosSelecionarPorAreaTramitaSeguros($idAreaTramitaSeguro, $idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactReembolsosSelecionarPorAreaTramitaSeguros ?,?", [$idAreaTramitaSeguro, $idCuentaAtencion]); 
		return $data; 
	}

	public static function AtenInteListarSuplementoPacientePendientes($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteListarSuplementoPacientePendientes ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function PermisosSoloFarmacia() { 
		$data = self::DB()->select("EXEC PermisosSoloFarmacia ", []); 
		return $data; 
	}

	public static function CajaComprobantePagoProductosPorIdComprobante($IdComprobantePago) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoProductosPorIdComprobante ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaSeleccionarPorId($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaSeleccionarPorId ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function AtencionesDatosAdicionalesActualizaRN($idAtencion, $RecienNacido) { 
		$data = self::DB()->select("EXEC AtencionesDatosAdicionalesActualizaRN ?,?", [$idAtencion, $RecienNacido]); 
		return $data; 
	}

	public static function FactReembolsosSeleccionarXidentificador($IdFactReembolso) { 
		$data = self::DB()->select("EXEC FactReembolsosSeleccionarXidentificador ?", [$IdFactReembolso]); 
		return $data; 
	}

	public static function FarmMovimientoVentasDetalleSeleccionarPorMovNumero($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasDetalleSeleccionarPorMovNumero ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function HIS_situacioAgregar($valores, $descripcio, $codigo, $est, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_situacioAgregar ?,?,?,?,?", [$valores, $descripcio, $codigo, $est, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorFechasSoloExternosConBoletas($FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorFechasSoloExternosConBoletas ?,?", [$FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function AreaTramitaSegurosDevuelveTodosSegunFiltro($Filtro) { 
		$data = self::DB()->select("EXEC AreaTramitaSegurosDevuelveTodosSegunFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxAnestesiaRegionalDetAgregar($IdRegistroAnestesiologiaCab, $IdTecnicaAnestesiaRegional, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAnestesiaRegionalDetAgregar ?,?,?,?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $IdTecnicaAnestesiaRegional, $Valor, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function MedicosModificar($IdEmpleado, $Colegiatura, $IdMedico, $loteHis, $idColegioHIS, $rne, $egresado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC MedicosModificar ?,?,?,?,?,?,?,?", [$IdEmpleado, $Colegiatura, $IdMedico, $loteHis, $idColegioHIS, $rne, $egresado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioProcedimientos($IdAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioProcedimientos ?", [$IdAtencion]); 
		return $data; 
	}

	public static function RolesSeleccionarPorId($IdRol) { 
		$data = self::DB()->select("EXEC RolesSeleccionarPorId ?", [$IdRol]); 
		return $data; 
	}

	public static function FactCatalogoServiciosEliminar($IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosEliminar ?,?", [$IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_EmergenciaAgregar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecIngrEmergencia, $HorIngrEmergencia, $DiagnosticoEmergencia, $TipoDiagnostico, $FecAltaEmergencia, $HorAltaEmergencia, $CondicionAlta, $ResultadoAtencionEmergencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_EmergenciaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecIngrEmergencia, $HorIngrEmergencia, $DiagnosticoEmergencia, $TipoDiagnostico, $FecAltaEmergencia, $HorAltaEmergencia, $CondicionAlta, $ResultadoAtencionEmergencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionPreventaSeleccionarPorId($idFactPreventa) { 
		$data = self::DB()->select("EXEC FacturacionPreventaSeleccionarPorId ?", [$idFactPreventa]); 
		return $data; 
	}

	public static function TiposOrigenAtencionModificar($IdTipoServicio, $Descripcion, $Codigo, $IdOrigenAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionModificar ?,?,?,?,?", [$IdTipoServicio, $Descripcion, $Codigo, $IdOrigenAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarXanioIngreso($anio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarXanioIngreso ?", [$anio]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionPtosXIdCuenta($idCuenta) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionPtosXIdCuenta ?", [$idCuenta]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospSeleccionarPorId($IdPlanCatalogo) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospSeleccionarPorId ?", [$IdPlanCatalogo]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaSeleccionarPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaSeleccionarPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaEliminar($IdEstablecimientoNoMinsa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaEliminar ?,?", [$IdEstablecimientoNoMinsa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarPorDepartamentoV2($IdDepartamento) { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarPorDepartamentoV2 ?", [$IdDepartamento]); 
		return $data; 
	}

	public static function SP_CQx_ListarTipoPrioridad() { 
		$data = self::DB()->select("EXEC SP_CQx_ListarTipoPrioridad ", []); 
		return $data; 
	}

	public static function FactReembolsosSelecionarPorAreaTramitaSeguro($IdAreaTramitaSeguro) { 
		$data = self::DB()->select("EXEC FactReembolsosSelecionarPorAreaTramitaSeguro ?", [$IdAreaTramitaSeguro]); 
		return $data; 
	}

	public static function BuscaAtencionesCE($lcFechaAtencionInicial, $lcFechaAtencionFinal) { 
		$data = self::DB()->select("EXEC BuscaAtencionesCE ?,?", [$lcFechaAtencionInicial, $lcFechaAtencionFinal]); 
		return $data; 
	}

	public static function PermisosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC PermisosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CajaComprobantePagoProductosPorNroSerieNroDocumentoConexion($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoProductosPorNroSerieNroDocumentoConexion ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function CQx_ListarProcedimietnosFavoritos() { 
		$data = self::DB()->select("EXEC CQx_ListarProcedimietnosFavoritos ", []); 
		return $data; 
	}

	public static function PacientesMovimientosAgregar($IdCuentaAtencion, $Peso, $Talla, $idDiagnostico, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $ZetaPT, $ZetaTE, $ZetaPE, $Hemoglobina, $Parasitosis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesMovimientosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdCuentaAtencion, $Peso, $Talla, $idDiagnostico, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $ZetaPT, $ZetaTE, $ZetaPE, $Hemoglobina, $Parasitosis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosSeleccionarPorPlanAreats($idFuenteFinanciamiento, $idAreaTramitaSeguro) { 
		$data = self::DB()->select("EXEC FactReembolsosSeleccionarPorPlanAreats ?,?", [$idFuenteFinanciamiento, $idAreaTramitaSeguro]); 
		return $data; 
	}

	public static function farmMovimientoVentasDetalleSeleccionarPorId($MovNumero, $movTipo) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasDetalleSeleccionarPorId ?,?", [$MovNumero, $movTipo]); 
		return $data; 
	}

	public static function HIS_ESTABseleccionarXcodigo($CodigoEstablecimiento) { 
		$data = self::DB()->select("EXEC HIS_ESTABseleccionarXcodigo ?", [$CodigoEstablecimiento]); 
		return $data; 
	}

	public static function pa_CQxDiagnosticoCIEMQListar($IdOrdenOperartoriaMQ) { 
		$data = self::DB()->select("EXEC pa_CQxDiagnosticoCIEMQListar ?", [$IdOrdenOperartoriaMQ]); 
		return $data; 
	}

	public static function AtencionesProcedimientosSeleccionarPorId($IdAtencionProcedimiento) { 
		$data = self::DB()->select("EXEC AtencionesProcedimientosSeleccionarPorId ?", [$IdAtencionProcedimiento]); 
		return $data; 
	}

	public static function CQxAnestesiaGeneralDetSeleccionarPorId($IdAnestesiaGeneralDet) { 
		$data = self::DB()->select("EXEC CQxAnestesiaGeneralDetSeleccionarPorId ?", [$IdAnestesiaGeneralDet]); 
		return $data; 
	}

	public static function MedicosSeleccionarPorDNI($Dni) { 
		$data = self::DB()->select("EXEC MedicosSeleccionarPorDNI ?", [$Dni]); 
		return $data; 
	}

	public static function FacturacionReembolsosSeleccionarHospEmergPorIdFactReembolso($idFactReembolso) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosSeleccionarHospEmergPorIdFactReembolso ?", [$idFactReembolso]); 
		return $data; 
	}

	public static function RolesReportesSeleccionarXrol($lnIdRol) { 
		$data = self::DB()->select("EXEC RolesReportesSeleccionarXrol ?", [$lnIdRol]); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarXidentificador($IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarXidentificador ?", [$IdProducto]); 
		return $data; 
	}

	public static function HistoriasSolicitadasFiltrarXmedico($lcFiltro, $lIdResponsable, $lIdTipoServicio, $lcBuscaParametro231) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasFiltrarXmedico ?,?,?,?", [$lcFiltro, $lIdResponsable, $lIdTipoServicio, $lcBuscaParametro231]); 
		return $data; 
	}

	public static function FacturacionPreventaModificar($idFactPreventa, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPreventaModificar ?,?,?,?,?,?", [$idFactPreventa, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposOrigenAtencionEliminar($IdOrigenAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionEliminar ?,?", [$IdOrigenAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarXanio($lnAnio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarXanio ?", [$lnAnio]); 
		return $data; 
	}

	public static function FactOrdenServicioXidOrden($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioXidOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospModificar($IdPlanCatalogo, $PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospModificar ?,?,?,?,?,?", [$IdPlanCatalogo, $PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaSeleccionarPorId($IdEstanciaHospitalaria) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaSeleccionarPorId ?", [$IdEstanciaHospitalaria]); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaAgregar($Nombre, $IdTipoSubsector, $IdDistrito, $codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaAgregar ?,?,?,?,?", [$Nombre, $IdTipoSubsector, $IdDistrito, $codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EspecialidadesEstablecimientosExternos() { 
		$data = self::DB()->select("EXEC EspecialidadesEstablecimientosExternos ", []); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarPorId($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarPorId ?", [$IdOrden]); 
		return $data; 
	}

	public static function FactReembolsosDocumentosXIdComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FactReembolsosDocumentosXIdComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function BuscaDx($FechaAtencionInicial, $FechaAtencionFinal, $lnIdEspecialidad) { 
		$data = self::DB()->select("EXEC BuscaDx ?,?,?", [$FechaAtencionInicial, $FechaAtencionFinal, $lnIdEspecialidad]); 
		return $data; 
	}

	public static function PermisosSeleccionarPorId($IdPermiso) { 
		$data = self::DB()->select("EXEC PermisosSeleccionarPorId ?", [$IdPermiso]); 
		return $data; 
	}

	public static function CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function CQx_ListarProcedimientosComunes() { 
		$data = self::DB()->select("EXEC CQx_ListarProcedimientosComunes ", []); 
		return $data; 
	}

	public static function PacientesMovimientosSeleccionarPorId($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC PacientesMovimientosSeleccionarPorId ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FactReembolsosSeleccionarPorId($idFactReembolso) { 
		$data = self::DB()->select("EXEC FactReembolsosSeleccionarPorId ?", [$idFactReembolso]); 
		return $data; 
	}

	public static function FarmMovimientoVentasDetalleSeleccionarPorFechas($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasDetalleSeleccionarPorFechas ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FarmDevuelveYactualizaCorrelativosDeDocumentosES($IdTipoDocumento) { 
		$data = self::DB()->select("EXEC FarmDevuelveYactualizaCorrelativosDeDocumentosES ?", [$IdTipoDocumento]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorIdMovimiento($idMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorIdMovimiento ?", [$idMovimiento]); 
		return $data; 
	}

	public static function pa_CQxAdmisionMQPacientes($liAdmitido, $lcFiltro) { 
		$data = self::DB()->select("EXEC pa_CQxAdmisionMQPacientes ?,?", [$liAdmitido, $lcFiltro]); 
		return $data; 
	}

	public static function CQxInduccionAnestesiaDetSeleccionarPorId($IdInduccionAnestesiaDet) { 
		$data = self::DB()->select("EXEC CQxInduccionAnestesiaDetSeleccionarPorId ?", [$IdInduccionAnestesiaDet]); 
		return $data; 
	}

	public static function MedicosSeleccionarPorColegiatura($Colegiatura) { 
		$data = self::DB()->select("EXEC MedicosSeleccionarPorColegiatura ?", [$Colegiatura]); 
		return $data; 
	}

	public static function FacturacionReembolsosSeleccionarCEPorIdFactReembolso($idFactReembolso) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosSeleccionarCEPorIdFactReembolso ?", [$idFactReembolso]); 
		return $data; 
	}

	public static function TiposCargoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCargoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarTodosOrdenadoXnombre() { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarTodosOrdenadoXnombre ", []); 
		return $data; 
	}

	public static function HistoriasSolicitadasFiltrar($lcFiltro, $lIdResponsable, $lIdTipoServicio, $lcBuscaParametro231) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasFiltrar ?,?,?,?", [$lcFiltro, $lIdResponsable, $lIdTipoServicio, $lcBuscaParametro231]); 
		return $data; 
	}

	public static function FacturacionPreventaEliminar($idFactPreventa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPreventaEliminar ?,?", [$idFactPreventa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposOrigenAtencionAgregar($IdTipoServicio, $Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposOrigenAtencionAgregar ?,?,?,?", [$IdTipoServicio, $Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ActualizarAtencionesIdEstadoAtencion0($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC ActualizarAtencionesIdEstadoAtencion0 ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FactOrdenServicioXidCuentaAtencion($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioXidCuentaAtencion ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospEliminar($IdPlanCatalogo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospEliminar ?,?", [$IdPlanCatalogo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaSeleccionarHospitalizados() { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaSeleccionarHospitalizados ", []); 
		return $data; 
	}

	public static function DiagnosticosGruposSeleccionarPorId($IdGrupo) { 
		$data = self::DB()->select("EXEC DiagnosticosGruposSeleccionarPorId ?", [$IdGrupo]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionObtenerUltimaCuentaAtencionPorIdPaciente($lIdPaciente) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionObtenerUltimaCuentaAtencionPorIdPaciente ?", [$lIdPaciente]); 
		return $data; 
	}

	public static function SisafilicianesObtenerNombreApellidosPorNroDocumentoYtipo($DocumentoNumero, $DocumentoTipo) { 
		$data = self::DB()->select("EXEC SisafilicianesObtenerNombreApellidosPorNroDocumentoYtipo ?,?", [$DocumentoNumero, $DocumentoTipo]); 
		return $data; 
	}

	public static function FactReembolsosDocumentosSeleccionarPorId($idFactReembolso) { 
		$data = self::DB()->select("EXEC FactReembolsosDocumentosSeleccionarPorId ?", [$idFactReembolso]); 
		return $data; 
	}

	public static function BuscaCEAtencionesDx($idAtencion) { 
		$data = self::DB()->select("EXEC BuscaCEAtencionesDx ?", [$idAtencion]); 
		return $data; 
	}

	public static function PermisosModificar($Modulo, $Descripcion, $IdPermiso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PermisosModificar ?,?,?,?", [$Modulo, $Descripcion, $IdPermiso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesAgregar($idPuntoCarga, $IdPaciente, $idCuentaAtencion, $idComprobantePago, $MovNumero, $MovTipo, $idPreventa, $FechaCreacion, $idUsuario, $idEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria, $Descripcion, $Paquete, $Dni, $NombPaciente) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idPuntoCarga, $IdPaciente, $idCuentaAtencion, $idComprobantePago, $MovNumero, $MovTipo, $idPreventa, $FechaCreacion, $idUsuario, $idEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria, $Descripcion, $Paquete, $Dni, $NombPaciente]); 
		return $data; 
	}

	public static function EspecialidadCEModificar($IdProductoInterconsulta, $IdProductoConsulta, $TiempoPromedioAtencion, $IdEspecialidad, $IdEspecialidadCE, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EspecialidadCEModificar ?,?,?,?,?,?", [$IdProductoInterconsulta, $IdProductoConsulta, $TiempoPromedioAtencion, $IdEspecialidad, $IdEspecialidadCE, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesMovimientosModificar($IdCuentaAtencion, $Peso, $Talla, $idDiagnostico, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $ZetaPT, $ZetaTE, $ZetaPE, $Hemoglobina, $Parasitosis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PacientesMovimientosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdCuentaAtencion, $Peso, $Talla, $idDiagnostico, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $ZetaPT, $ZetaTE, $ZetaPE, $Hemoglobina, $Parasitosis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosSeleccionarPorAnioMes($Anio, $mes) { 
		$data = self::DB()->select("EXEC FactReembolsosSeleccionarPorAnioMes ?,?", [$Anio, $mes]); 
		return $data; 
	}

	public static function FarmMovimientoVentasDetalleSeleccionarPorCuentaXMes($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasDetalleSeleccionarPorCuentaXMes ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FactCatalogoServiciosGrupoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosGrupoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SiCitasAgregar($idPuntoCarga, $Fecha, $horaInicio, $HoraFinal, $idCuentaAtencion, $idComprobantePago, $Paciente, $idTipoSexo, $FechaNacimiento, $idPaciente, $idMedico, $idMovimiento, $idUsuario, $FechaCreacion, $idEstado, $idReceta, $idSala, $llaveTicket, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SiCitasAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idPuntoCarga, $Fecha, $horaInicio, $HoraFinal, $idCuentaAtencion, $idComprobantePago, $Paciente, $idTipoSexo, $FechaNacimiento, $idPaciente, $idMedico, $idMovimiento, $idUsuario, $FechaCreacion, $idEstado, $idReceta, $idSala, $llaveTicket, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesSeleccionarPorIdMovimiento($idMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesSeleccionarPorIdMovimiento ?", [$idMovimiento]); 
		return $data; 
	}

	public static function FacturacionBienesInsumosSeleccionarPorIdAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC FacturacionBienesInsumosSeleccionarPorIdAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function CQxInduccionAnestesiaDetModificar($IdInduccionAnestesiaDet, $IdRegistroAnestesiologiaCab, $IdInduccionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxInduccionAnestesiaDetModificar ?,?,?,?,?,?,?,?", [$IdInduccionAnestesiaDet, $IdRegistroAnestesiologiaCab, $IdInduccionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmHistPrecioSeleccionarPorCodigo($codigo, $nombre) { 
		$data = self::DB()->select("EXEC FarmHistPrecioSeleccionarPorCodigo ?,?", [$codigo, $nombre]); 
		return $data; 
	}

	public static function FacturacionReembolsosConsultarXIdCuenta($IdCuenta) { 
		$data = self::DB()->select("EXEC FacturacionReembolsosConsultarXIdCuenta ?", [$IdCuenta]); 
		return $data; 
	}

	public static function TiposCamaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCamaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CatalogoServiciosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CatalogoServiciosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function HistoriasSolicitadasSeleccionarXmotivosYfechas($WhereIdTipoServicio, $WhereFechaIngreso, $WhereNroHistoriaClinica, $WhereIdServicioIngreso) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSeleccionarXmotivosYfechas ?,?,?,?", [$WhereIdTipoServicio, $WhereFechaIngreso, $WhereNroHistoriaClinica, $WhereIdServicioIngreso]); 
		return $data; 
	}

	public static function FacturacionPreventaAgregar($idFactPreventa, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPreventaAgregar ?,?,?,?,?,?", [$idFactPreventa, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TriajeEmergenciaVariableSeleccionarPorId($IdTriajeEmergenciaVariable) { 
		$data = self::DB()->select("EXEC TriajeEmergenciaVariableSeleccionarPorId ?", [$IdTriajeEmergenciaVariable]); 
		return $data; 
	}

	public static function ActualizaDatosPacienteBoleta($IdComprobantePago, $IdPaciente, $RazonSocial) { 
		$data = self::DB()->select("EXEC ActualizaDatosPacienteBoleta ?,?,?", [$IdComprobantePago, $IdPaciente, $RazonSocial]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesXMesEliminar($fecha) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesXMesEliminar ?", [$fecha]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosHospAgregar($PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosHospAgregar ?,?,?,?,?", [$PrecioUnitario, $IdProducto, $IdTipoFinanciamiento, $Activo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaPorIdCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaPorIdCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function DiagnosticosGruposSeleccionarPorCapitulo($IdCapitulo) { 
		$data = self::DB()->select("EXEC DiagnosticosGruposSeleccionarPorCapitulo ?", [$IdCapitulo]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionObtenerCuentasAtencionPorHistoriaClinica($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionObtenerCuentasAtencionPorHistoriaClinica ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function DevuelveSubAreaDondeLaboraElUsuarioDelSistema($idLaboraArea, $idEmpleado) { 
		$data = self::DB()->select("EXEC DevuelveSubAreaDondeLaboraElUsuarioDelSistema ?,?", [$idLaboraArea, $idEmpleado]); 
		return $data; 
	}

	public static function FactReembolsosDocumentosModificar($idFactReembolso, $idComprobantePago, $NroSerie, $NroDocumento, $MotivoAnulacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactReembolsosDocumentosModificar ?,?,?,?,?,?", [$idFactReembolso, $idComprobantePago, $NroSerie, $NroDocumento, $MotivoAnulacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function BuscaAtencionesDxCEparaFormatoHIS($IdAtencion) { 
		$data = self::DB()->select("EXEC BuscaAtencionesDxCEparaFormatoHIS ?", [$IdAtencion]); 
		return $data; 
	}

	public static function PermisosEliminar($IdPermiso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PermisosEliminar ?,?", [$IdPermiso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesBienesModificar($idOrden, $idPuntoCarga, $IdPaciente, $idCuentaAtencion, $idComprobantePago, $MovNumero, $MovTipo, $idPreventa, $FechaCreacion, $idUsuario, $idEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria, $Descripcion, $Paquete, $Dni, $NombPaciente) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idOrden, $idPuntoCarga, $IdPaciente, $idCuentaAtencion, $idComprobantePago, $MovNumero, $MovTipo, $idPreventa, $FechaCreacion, $idUsuario, $idEstadoFacturacion, $ImporteExonerado, $idUsuarioExonera, $IdUsuarioAuditoria, $Descripcion, $Paquete, $Dni, $NombPaciente]); 
		return $data; 
	}

	public static function EspecialidadCEEliminar($IdEspecialidadCE, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EspecialidadCEEliminar ?,?", [$IdEspecialidadCE, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosModificar($idFactReembolso, $Anio, $Mes, $idAreaTramitaSeguro, $idFuenteFinanciamiento, $Descripcion, $SaldoInicial, $ConsumoPorReembolsar, $ReembolsoPagado, $ReembolsoPorPagar, $SaldoFinal, $Documentos, $idEstadoReembolso, $idTipoConsumo, $idTipoComprobante, $GrabaDefinitivamente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactReembolsosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idFactReembolso, $Anio, $Mes, $idAreaTramitaSeguro, $idFuenteFinanciamiento, $Descripcion, $SaldoInicial, $ConsumoPorReembolsar, $ReembolsoPagado, $ReembolsoPorPagar, $SaldoFinal, $Documentos, $idEstadoReembolso, $idTipoConsumo, $idTipoComprobante, $GrabaDefinitivamente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoVentasDetalleSeleccionarPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasDetalleSeleccionarPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function DepartamentosAgregar($IdDepartamento, $Nombre) { 
		$data = self::DB()->select("EXEC DepartamentosAgregar ?,?", [$IdDepartamento, $Nombre]); 
		return $data; 
	}

	public static function SiCitasEliminar($idCitaSI, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SiCitasEliminar ?,?", [$idCitaSI, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoDetalleSeleccionarPorId($idMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoDetalleSeleccionarPorId ?", [$idMovimiento]); 
		return $data; 
	}

	public static function FacturacionBienesInsumosSeleccionarPorId($IdFacturacionBienes) { 
		$data = self::DB()->select("EXEC FacturacionBienesInsumosSeleccionarPorId ?", [$IdFacturacionBienes]); 
		return $data; 
	}

	public static function CQxInduccionAnestesiaDetEliminar($IdInduccionAnestesiaDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxInduccionAnestesiaDetEliminar ?,?", [$IdInduccionAnestesiaDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoSeleccionarPorTipoYnumeroDocumento($documentoNumero, $documentoIdTipo) { 
		$data = self::DB()->select("EXEC farmMovimientoSeleccionarPorTipoYnumeroDocumento ?,?", [$documentoNumero, $documentoIdTipo]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionXnroCuentaConexion($lnIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionXnroCuentaConexion ?", [$lnIdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposCamaSeleccionarPorId($IdTipoCama) { 
		$data = self::DB()->select("EXEC TiposCamaSeleccionarPorId ?", [$IdTipoCama]); 
		return $data; 
	}

	public static function PerinatalAtencionIndicadoresTotalPacientes($FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses) { 
		$data = self::DB()->select("EXEC PerinatalAtencionIndicadoresTotalPacientes ?,?,?,?,?,?", [$FechaReporte, $IdDepartamento, $IdProvincia, $IdDistritoDomicilio, $EdadInicialEnMeses, $EdadFinalEnMeses]); 
		return $data; 
	}

	public static function HistoriasSolicitadasSegunFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasSegunFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function AtenIntePlanCrecPacienteDetEliminar($IdPlanCrecimientoPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecPacienteDetEliminar ?,?", [$IdPlanCrecimientoPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagSalaAgregar($IdTipoModalidadSala, $Sala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagSalaAgregar ?,?,?,?,?,?,?", [$IdTipoModalidadSala, $Sala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesModificar($HoraIngreso, $FechaIngreso, $IdTipoServicio, $IdPaciente, $IdAtencion, $IdTipoCondicionALEstab, $FechaEgresoAdministrativo, $IdCamaEgreso, $IdCamaIngreso, $IdServicioEgreso, $IdTipoAlta, $IdCondicionAlta, $IdTipoEdad, $IdOrigenAtencion, $IdDestinoAtencion, $HoraEgresoAdministrativo, $IdTipoCondicionAlServicio, $HoraEgreso, $FechaEgreso, $IdMedicoEgreso, $Edad, $IdEspecialidadMedico, $IdMedicoIngreso, $IdServicioIngreso, $IdTipoGravedad, $IdCuentaAtencion, $idFormaPago, $IdUsuarioAuditoria, $idFuenteFinanciamiento, $idEstadoAtencion, $EsPacienteExterno, $idSunasaPacienteHistorico, $HoraInicioAtencion, $EpsPorcentaje) { 
		$data = self::DB()->select("EXEC AtencionesModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$HoraIngreso, $FechaIngreso, $IdTipoServicio, $IdPaciente, $IdAtencion, $IdTipoCondicionALEstab, $FechaEgresoAdministrativo, $IdCamaEgreso, $IdCamaIngreso, $IdServicioEgreso, $IdTipoAlta, $IdCondicionAlta, $IdTipoEdad, $IdOrigenAtencion, $IdDestinoAtencion, $HoraEgresoAdministrativo, $IdTipoCondicionAlServicio, $HoraEgreso, $FechaEgreso, $IdMedicoEgreso, $Edad, $IdEspecialidadMedico, $IdMedicoIngreso, $IdServicioIngreso, $IdTipoGravedad, $IdCuentaAtencion, $idFormaPago, $IdUsuarioAuditoria, $idFuenteFinanciamiento, $idEstadoAtencion, $EsPacienteExterno, $idSunasaPacienteHistorico, $HoraInicioAtencion, $EpsPorcentaje]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesXMesAgregar($Fecha, $idPartida, $IdProducto, $ImpAnulado, $impExonerado, $ImpNormal, $ImpCancelado) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesXMesAgregar ?,?,?,?,?,?,?", [$Fecha, $idPartida, $IdProducto, $ImpAnulado, $impExonerado, $ImpNormal, $ImpCancelado]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaFuaSoloDx($idCorrelativo, $conDistinct) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaFuaSoloDx ?,?", [$idCorrelativo, $conDistinct]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaModificar($DiasEstancia, $IdAtencion, $IdFacturacionServicio, $IdMedicoOrdena, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $IdEstanciaHospitalaria, $LlegoAlServicio, $idProducto, $IdMedicoOrdenaOrigen, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$DiasEstancia, $IdAtencion, $IdFacturacionServicio, $IdMedicoOrdena, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $IdEstanciaHospitalaria, $LlegoAlServicio, $idProducto, $IdMedicoOrdenaOrigen, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosGruposModificar($IdCapitulo, $Descripcion, $IdGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosGruposModificar ?,?,?,?", [$IdCapitulo, $Descripcion, $IdGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionModificar($TotalPorPagar, $IdEstado, $TotalPagado, $TotalAsegurado, $TotalExonerado, $HoraCierre, $FechaCierre, $HoraApertura, $FechaApertura, $IdPaciente, $IdCuentaAtencion, $FechaCreacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$TotalPorPagar, $IdEstado, $TotalPagado, $TotalAsegurado, $TotalExonerado, $HoraCierre, $FechaCierre, $HoraApertura, $FechaApertura, $IdPaciente, $IdCuentaAtencion, $FechaCreacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SP_CQx_Antecedentes_ListarOtros($IdPaciente) { 
		$data = self::DB()->select("EXEC SP_CQx_Antecedentes_ListarOtros ?", [$IdPaciente]); 
		return $data; 
	}

	public static function FactReembolsosDocumentosEliminar($idFactReembolso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactReembolsosDocumentosEliminar ?,?", [$idFactReembolso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PermisosAgregar($Modulo, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PermisosAgregar ?,?,?", [$Modulo, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoDetalleAgregar($MovNumero, $MovTipo, $idProducto, $Lote, $FechaVencimiento, $Item, $Cantidad, $Precio, $Total, $RegistroSanitario, $idTipoSalidaBienInsumo, $DocumentoNumero, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoDetalleAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $Lote, $FechaVencimiento, $Item, $Cantidad, $Precio, $Total, $RegistroSanitario, $idTipoSalidaBienInsumo, $DocumentoNumero, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EspecialidadCEAgregar($IdProductoInterconsulta, $IdProductoConsulta, $TiempoPromedioAtencion, $IdEspecialidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EspecialidadCEAgregar ?,?,?,?,?", [$IdProductoInterconsulta, $IdProductoConsulta, $TiempoPromedioAtencion, $IdEspecialidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RepPreparaEliminaTablasReportes() { 
		$data = self::DB()->select("EXEC RepPreparaEliminaTablasReportes ", []); 
		return $data; 
	}

	public static function FactReembolsosEliminar($idFactReembolso, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactReembolsosEliminar ?,?", [$idFactReembolso, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoVentasDetalleSeleccionarPorAlmacenFechas($FechaInicio, $FechaFin, $idAlmacenOrigen, $IdPagan) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasDetalleSeleccionarPorAlmacenFechas ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacenOrigen, $IdPagan]); 
		return $data; 
	}

	public static function HIS_Detalle_VerificaSeleccionarPorId($IdHisDetalle) { 
		$data = self::DB()->select("EXEC HIS_Detalle_VerificaSeleccionarPorId ?", [$IdHisDetalle]); 
		return $data; 
	}

	public static function SiCitasModificar($idCitaSI, $idPuntoCarga, $Fecha, $horaInicio, $HoraFinal, $idCuentaAtencion, $idComprobantePago, $Paciente, $idTipoSexo, $FechaNacimiento, $idPaciente, $idMedico, $idMovimiento, $idUsuario, $FechaCreacion, $idEstado, $idReceta, $idSala, $llaveTicket, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SiCitasModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idCitaSI, $idPuntoCarga, $Fecha, $horaInicio, $HoraFinal, $idCuentaAtencion, $idComprobantePago, $Paciente, $idTipoSexo, $FechaNacimiento, $idPaciente, $idMedico, $idMovimiento, $idUsuario, $FechaCreacion, $idEstado, $idReceta, $idSala, $llaveTicket, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoSeleccionarPorFechasPuntoCarga($FechaInicio, $FechaFin, $idPuntoCarga, $Paciente, $lnUsandoFmovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoSeleccionarPorFechasPuntoCarga ?,?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $Paciente, $lnUsandoFmovimiento]); 
		return $data; 
	}

	public static function FactClasificacionServiciosSeleccionarPorId($IdClasificacionServicio) { 
		$data = self::DB()->select("EXEC FactClasificacionServiciosSeleccionarPorId ?", [$IdClasificacionServicio]); 
		return $data; 
	}

	public static function CQxInduccionAnestesiaDetAgregar($IdRegistroAnestesiologiaCab, $IdInduccionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxInduccionAnestesiaDetAgregar ?,?,?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $IdInduccionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoModificar($MovNumero, $MovTipo, $idAlmacenOrigen, $idAlmacenDestino, $idTipoConcepto, $DocumentoIdtipo, $DocumentoNumero, $Observaciones, $Total, $idMotivoAnulacion, $fechaAnulacion, $idUsuarioAnulacion, $fechaCreacion, $idUsuario, $idEstadoMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idAlmacenOrigen, $idAlmacenDestino, $idTipoConcepto, $DocumentoIdtipo, $DocumentoNumero, $Observaciones, $Total, $idMotivoAnulacion, $fechaAnulacion, $idUsuarioAnulacion, $fechaCreacion, $idUsuario, $idEstadoMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionxIdCuentaAtencion($TodasLasCuentas, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionxIdCuentaAtencion ?,?", [$TodasLasCuentas, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposCamaModificar($Descripcion, $IdTipoCama, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCamaModificar ?,?,?", [$Descripcion, $IdTipoCama, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesObtenerIdPacientePorHistoriaClinica($lNroHistoriaClinica, $lIdTipoNumeracion) { 
		$data = self::DB()->select("EXEC PacientesObtenerIdPacientePorHistoriaClinica ?,?", [$lNroHistoriaClinica, $lIdTipoNumeracion]); 
		return $data; 
	}

	public static function HistoriasSolicitadasPorFiltro($lcFiltro, $lIdEmpleado, $lnIdArchivoClinico, $lcParametro231) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasPorFiltro ?,?,?,?", [$lcFiltro, $lIdEmpleado, $lnIdArchivoClinico, $lcParametro231]); 
		return $data; 
	}

	public static function AtenIntePlanCrecPacienteDetAgregar($IdPlanIntegralPaciente, $IdTriajeVariable, $VariableValor, $OrdenItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecPacienteDetAgregar ?,?,?,?,?", [$IdPlanIntegralPaciente, $IdTriajeVariable, $VariableValor, $OrdenItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PartidasPresupuestalesAgregar($Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PartidasPresupuestalesAgregar ?,?,?", [$Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesParaMDW() { 
		$data = self::DB()->select("EXEC AtencionesParaMDW ", []); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesXMesSelecionaUltimoProceso($fecha) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesXMesSelecionaUltimoProceso ?", [$fecha]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaEliminar($IdServicio) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaEliminar ?", [$IdServicio]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaEliminaXidAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaEliminaXidAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function DiagnosticosGruposEliminar($IdGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosGruposEliminar ?,?", [$IdGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HGJ_SP_CAJA_DIARIO_CAJA($IDCAJA, $PFECHA) { 
		$data = self::DB()->select("EXEC HGJ_SP_CAJA_DIARIO_CAJA ?,?", [$IDCAJA, $PFECHA]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionFiltrarXcuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionFiltrarXcuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function HIS_ObtenerProductosHisPorCodigoyNombre($codigodiagcpt, $descripciondiagcpt) { 
		$data = self::DB()->select("EXEC HIS_ObtenerProductosHisPorCodigoyNombre ?,?", [$codigodiagcpt, $descripciondiagcpt]); 
		return $data; 
	}

	public static function FactReembolsosDocumentosAgregar($idFactReembolso, $idComprobantePago, $NroSerie, $NroDocumento, $MotivoAnulacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactReembolsosDocumentosAgregar ?,?,?,?,?,?", [$idFactReembolso, $idComprobantePago, $NroSerie, $NroDocumento, $MotivoAnulacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposCondicionTrabajoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCondicionTrabajoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CamasSeleccionarPorIdPaciente($idPaciente) { 
		$data = self::DB()->select("EXEC CamasSeleccionarPorIdPaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function DepuraPtoCarga() { 
		$data = self::DB()->select("EXEC DepuraPtoCarga ", []); 
		return $data; 
	}

	public static function RepPreparaConsultaTablasReportesDetalle() { 
		$data = self::DB()->select("EXEC RepPreparaConsultaTablasReportesDetalle ", []); 
		return $data; 
	}

	public static function RecetaCabeceraXidCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC RecetaCabeceraXidCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function farmMovimientoVentasDetalleModificar($MovNumero, $MovTipo, $idProducto, $cantidad, $precio, $total, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasDetalleModificar ?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $cantidad, $precio, $total, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_Detalle_VerificaModificar($IdHisDetalle, $IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdTipoDocumento, $NroHC_FF, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $Registrado, $Coincide, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_Detalle_VerificaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdHisDetalle, $IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdTipoDocumento, $NroHC_FF, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $Registrado, $Coincide, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasSeleccionarPorId($idCitaSI) { 
		$data = self::DB()->select("EXEC SiCitasSeleccionarPorId ?", [$idCitaSI]); 
		return $data; 
	}

	public static function ImagMovimientoSalidasSeleccionarProductosPorFechasYpuntoCarga($FechaInicio, $FechaFin, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC ImagMovimientoSalidasSeleccionarProductosPorFechasYpuntoCarga ?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga]); 
		return $data; 
	}

	public static function FactClasificacionBienesInsumosSeleccionarPorId($IdClasificacionBienInsumo) { 
		$data = self::DB()->select("EXEC FactClasificacionBienesInsumosSeleccionarPorId ?", [$IdClasificacionBienInsumo]); 
		return $data; 
	}

	public static function CQxIndicacionAltaRpt($IdIndicacionAltaCab) { 
		$data = self::DB()->select("EXEC CQxIndicacionAltaRpt ?", [$IdIndicacionAltaCab]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionSeleccionarPorIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionSeleccionarPorIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function TiposCamaEliminar($IdTipoCama, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCamaEliminar ?,?", [$IdTipoCama, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesObtenerConLaMismaHistoriaDefinitiva($NroHistoriaClinica, $IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesObtenerConLaMismaHistoriaDefinitiva ?,?", [$NroHistoriaClinica, $IdPaciente]); 
		return $data; 
	}

	public static function MovimientosFormatosHistoriaClinicaFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC MovimientosFormatosHistoriaClinicaFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function AtenIntePlanDesPacienteDetSeleccionarPorId($IdPlanDesarrolloPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesPacienteDetSeleccionarPorId ?", [$IdPlanDesarrolloPaciente]); 
		return $data; 
	}

	public static function ImagSalaModificar($IdSala, $IdTipoModalidadSala, $Sala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagSalaModificar ?,?,?,?,?,?,?,?", [$IdSala, $IdTipoModalidadSala, $Sala, $Codigo, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesParaAtencionPagantesDelMedico($ldFechaIngreso, $lnIdServicioIngreso) { 
		$data = self::DB()->select("EXEC AtencionesParaAtencionPagantesDelMedico ?,?", [$ldFechaIngreso, $lnIdServicioIngreso]); 
		return $data; 
	}

	public static function FacturacionExoneracionesModificar($IdAtencion, $IdEmpleadoExonera, $FechaExoneracion, $IdExoneracion, $TotalExonerado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionExoneracionesModificar ?,?,?,?,?,?", [$IdAtencion, $IdEmpleadoExonera, $FechaExoneracion, $IdExoneracion, $TotalExonerado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosAtenSimultaneaAgregar($IdServicio, $idServicioAtencionSimultanea) { 
		$data = self::DB()->select("EXEC ServiciosAtenSimultaneaAgregar ?,?", [$IdServicio, $idServicioAtencionSimultanea]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaEliminar($IdEstanciaHospitalaria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaEliminar ?,?", [$IdEstanciaHospitalaria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosGruposAgregar($IdCapitulo, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC DiagnosticosGruposAgregar ?,?,?", [$IdCapitulo, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HGJ_SP_CAJA_DIARIO_CAJERO($PIDGESTIONCAJA) { 
		$data = self::DB()->select("EXEC HGJ_SP_CAJA_DIARIO_CAJERO ?", [$PIDGESTIONCAJA]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaSeleccionarTodosPorCuentaAtencion($lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaSeleccionarTodosPorCuentaAtencion ?", [$lIdCuentaAtencion]); 
		return $data; 
	}

	public static function His_ObtenerIdPaisPorCodNac($Codigo) { 
		$data = self::DB()->select("EXEC His_ObtenerIdPaisPorCodNac ?", [$Codigo]); 
		return $data; 
	}

	public static function ConsultafarmSaldoXIdAlmacen($idAlmacen, $idProducto) { 
		$data = self::DB()->select("EXEC ConsultafarmSaldoXIdAlmacen ?,?", [$idAlmacen, $idProducto]); 
		return $data; 
	}

	public static function CajaDevolucionesBuscarApellido($ApellidoPaterno) { 
		$data = self::DB()->select("EXEC CajaDevolucionesBuscarApellido ?", [$ApellidoPaterno]); 
		return $data; 
	}

	public static function TiposCondicionTrabajoSeleccionarPorId($IdCondicionTrabajo) { 
		$data = self::DB()->select("EXEC TiposCondicionTrabajoSeleccionarPorId ?", [$IdCondicionTrabajo]); 
		return $data; 
	}

	public static function CajaComprobantePagoFiltroPorNroSerieDocumentoOporRangoFemision($NroSerie, $NroDocumento, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoFiltroPorNroSerieDocumentoOporRangoFemision ?,?,?,?", [$NroSerie, $NroDocumento, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function DevuelveCabeceraDeVentasOpreventa($tipoVenta, $IdAlmacen, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC DevuelveCabeceraDeVentasOpreventa ?,?,?,?", [$tipoVenta, $IdAlmacen, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function RepPreparaConsultaTablasReportesCabecera() { 
		$data = self::DB()->select("EXEC RepPreparaConsultaTablasReportesCabecera ", []); 
		return $data; 
	}

	public static function RecetaCabeceraSeleccionarPorIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC RecetaCabeceraSeleccionarPorIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function farmMovimientoVentasDetalleEliminar($MovNumero, $movTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasDetalleEliminar ?,?,?", [$MovNumero, $movTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxAntecedenteEnfermedadesAgregar($IdAntecedenteEnfermedades, $Descripcion, $Abreviatura, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAntecedenteEnfermedadesAgregar ?,?,?,?,?,?,?,?", [$IdAntecedenteEnfermedades, $Descripcion, $Abreviatura, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasSeleccionarPorIdMovimiento($idMovimiento) { 
		$data = self::DB()->select("EXEC SiCitasSeleccionarPorIdMovimiento ?", [$idMovimiento]); 
		return $data; 
	}

	public static function AtencionesConvenioSeleccionarPorFechaSesion($FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC AtencionesConvenioSeleccionarPorFechaSesion ?,?", [$FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function RecetaFiltrar($Filtro) { 
		$data = self::DB()->select("EXEC RecetaFiltrar ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasDetSeleccionarPorId($IdCausaSuspensionOperacionDet) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasDetSeleccionarPorId ?", [$IdCausaSuspensionOperacionDet]); 
		return $data; 
	}

	public static function FarmMovimientoFiltraPorMovNumeroTipo($MovTipo, $MovNumero) { 
		$data = self::DB()->select("EXEC FarmMovimientoFiltraPorMovNumeroTipo ?,?", [$MovTipo, $MovNumero]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionSeleccionarPoridEstado9() { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionSeleccionarPoridEstado9 ", []); 
		return $data; 
	}

	public static function TiposCamaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCamaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesObtenerConElMismoAutogenerado($Autogenerado, $IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesObtenerConElMismoAutogenerado ?,?", [$Autogenerado, $IdPaciente]); 
		return $data; 
	}

	public static function MARValidarUsuario($IdJustificacion) { 
		$data = self::DB()->select("EXEC MARValidarUsuario ?", [$IdJustificacion]); 
		return $data; 
	}

	public static function AtenIntePlanDesPacienteDetModificar($IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente, $IdItemDesarrollo, $OrdenItem, $EjecutaAccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesPacienteDetModificar ?,?,?,?,?,?", [$IdPlanDesarrolloPaciente, $IdPlanIntegralPaciente, $IdItemDesarrollo, $OrdenItem, $EjecutaAccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagSalaFiltrarTodos($Sala, $Codigo) { 
		$data = self::DB()->select("EXEC ImagSalaFiltrarTodos ?,?", [$Sala, $Codigo]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorIdAtencionEnAtencionesAtencionesdatosadicionalesPacientes($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorIdAtencionEnAtencionesAtencionesdatosadicionalesPacientes ?", [$idAtencion]); 
		return $data; 
	}

	public static function FacturacionExoneracionesEliminar($IdExoneracion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionExoneracionesEliminar ?,?", [$IdExoneracion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SaldoTotalDelEstablecimiento() { 
		$data = self::DB()->select("EXEC SaldoTotalDelEstablecimiento ", []); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaAgregar($DiasEstancia, $IdAtencion, $IdFacturacionServicio, $IdMedicoOrdena, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $LlegoAlServicio, $idProducto, $IdMedicoOrdenaOrigen, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$DiasEstancia, $IdAtencion, $IdFacturacionServicio, $IdMedicoOrdena, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $LlegoAlServicio, $idProducto, $IdMedicoOrdenaOrigen, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveListaDeUsuariosDelSistema() { 
		$data = self::DB()->select("EXEC DevuelveListaDeUsuariosDelSistema ", []); 
		return $data; 
	}

	public static function ActualizaFarmMovimientoVentasXmovNumero($IdServicioPaciente, $MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC ActualizaFarmMovimientoVentasXmovNumero ?,?,?", [$IdServicioPaciente, $MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function PruebaTieneResultado($IdAnalisis, $IdOrden) { 
		$data = self::DB()->select("EXEC PruebaTieneResultado ?,?", [$IdAnalisis, $IdOrden]); 
		return $data; 
	}

	public static function ConsultarFacturacionReembolsosXidFactReembolso($IdFactReembolso) { 
		$data = self::DB()->select("EXEC ConsultarFacturacionReembolsosXidFactReembolso ?", [$IdFactReembolso]); 
		return $data; 
	}

	public static function CajaDevolucionesBuscar($IdComprobante) { 
		$data = self::DB()->select("EXEC CajaDevolucionesBuscar ?", [$IdComprobante]); 
		return $data; 
	}

	public static function TiposCondicionTrabajoModificar($IdCondicionTrabajo, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionTrabajoModificar ?,?,?", [$IdCondicionTrabajo, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteGrupoHCPacienteEliminar($IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCPacienteEliminar ?,?", [$IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesEliminar($IdRol, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesEliminar ?,?", [$IdRol, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaCabeceraSeleccionarPorIdComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC RecetaCabeceraSeleccionarPorIdComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function farmMovimientoVentasDetalleAgregar($MovNumero, $MovTipo, $idProducto, $cantidad, $precio, $total, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasDetalleAgregar ?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $cantidad, $precio, $total, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_Detalle_VerificaAgregar($IdHisDetalle, $IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdTipoDocumento, $NroHC_FF, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $Registrado, $Coincide, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_Detalle_VerificaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdHisDetalle, $IdHisCabecera, $IdTipoAtencion, $DiaAtencion, $Sexo, $IdNacionalidad, $NroDocIdentidad, $NroHijo, $IdEtnia, $IdTipoDocumento, $NroHC_FF, $CodigoActividad, $IdTipoFinanciamiento, $IdDistrito, $IdTipoEdad, $Edad, $Talla, $Peso, $IdEstadoaEstablec, $IdEstadoaServicio, $NroRegistroLote, $NroRegistroHoja, $Registrado, $Coincide, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasDetalleAgregar($idCitaSI, $idProductoCpt, $cantidad, $precio, $observaciones, $llaveTicket, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SiCitasDetalleAgregar ?,?,?,?,?,?,?", [$idCitaSI, $idProductoCpt, $cantidad, $precio, $observaciones, $llaveTicket, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_EstablecPacienteHISSeleccionarPorId($IdEstablecPacienteHIS) { 
		$data = self::DB()->select("EXEC HIS_EstablecPacienteHISSeleccionarPorId ?", [$IdEstablecPacienteHIS]); 
		return $data; 
	}

	public static function LabMayor($Tabla1, $Campo) { 
		$data = self::DB()->select("EXEC LabMayor ?,?", [$Tabla1, $Campo]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasDetModificar($IdCausaSuspensionOperacionDet, $IdCausaSuspensionOperacion, $IdSuspensionOperacionCab, $Valor, $Observacion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasDetModificar ?,?,?,?,?,?,?,?,?,?", [$IdCausaSuspensionOperacionDet, $IdCausaSuspensionOperacion, $IdSuspensionOperacionCab, $Valor, $Observacion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmMovimientoFiltraPorFechasYtipoConcepto($FechaEgrIni, $FechaEgrFin, $idTipoConcepto) { 
		$data = self::DB()->select("EXEC FarmMovimientoFiltraPorFechasYtipoConcepto ?,?,?", [$FechaEgrIni, $FechaEgrFin, $idTipoConcepto]); 
		return $data; 
	}

	public static function FacAtencionesSeleccionarPorFuenteFinanciamientoFingresoSinAlta($ldFechaIni, $ldFechaFin, $IdFuenteFinanciamiento, $idEstadoCuenta) { 
		$data = self::DB()->select("EXEC FacAtencionesSeleccionarPorFuenteFinanciamientoFingresoSinAlta ?,?,?,?", [$ldFechaIni, $ldFechaFin, $IdFuenteFinanciamiento, $idEstadoCuenta]); 
		return $data; 
	}

	public static function SunasaTiposParentescoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC SunasaTiposParentescoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesModificarDatosMayusculas($IdPaciente, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $Autogenerado) { 
		$data = self::DB()->select("EXEC PacientesModificarDatosMayusculas ?,?,?,?,?", [$IdPaciente, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $Autogenerado]); 
		return $data; 
	}

	public static function LabItemsSeleccionarTodos($Filtro) { 
		$data = self::DB()->select("EXEC LabItemsSeleccionarTodos ?", [$Filtro]); 
		return $data; 
	}

	public static function AtenIntePlanDesPacienteDetEliminar($IdPlanDesarrolloPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesPacienteDetEliminar ?,?", [$IdPlanDesarrolloPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaCajeroSeleccionarTodosParaLista() { 
		$data = self::DB()->select("EXEC CajaCajeroSeleccionarTodosParaLista ", []); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function FacturacionExoneracionesAgregar($IdAtencion, $FechaExoneracion, $IdEmpleadoExonera, $TotalExonerado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionExoneracionesAgregar ?,?,?,?,?", [$IdAtencion, $FechaExoneracion, $IdEmpleadoExonera, $TotalExonerado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SaldosSegunOrden($lnOrdenadoPor) { 
		$data = self::DB()->select("EXEC SaldosSegunOrden ?", [$lnOrdenadoPor]); 
		return $data; 
	}

	public static function AtencionesEstanciaHospitalariaXidAtencionIdServicioIngreso($lnIdServicioIngreso, $lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesEstanciaHospitalariaXidAtencionIdServicioIngreso ?,?", [$lnIdServicioIngreso, $lnIdAtencion]); 
		return $data; 
	}

	public static function EmpleadosXcodigoPlanilla($CodigoPlanilla) { 
		$data = self::DB()->select("EXEC EmpleadosXcodigoPlanilla ?", [$CodigoPlanilla]); 
		return $data; 
	}

	public static function HGJ_SP_CAJA_VERIFICAR_APERTURA($IDCAJA, $PFECHA) { 
		$data = self::DB()->select("EXEC HGJ_SP_CAJA_VERIFICAR_APERTURA ?,?", [$IDCAJA, $PFECHA]); 
		return $data; 
	}

	public static function ActualizaCamasXIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC ActualizaCamasXIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function EstadosCamaSeleccionarPorId($IdEstadoCama) { 
		$data = self::DB()->select("EXEC EstadosCamaSeleccionarPorId ?", [$IdEstadoCama]); 
		return $data; 
	}

	public static function ImagMovimientoIngresosSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoIngresosSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function CajaDevolucionesAgregar($idComprobantePago, $montoDevuelto, $montoTotal, $fechaDevolucion, $idUsuario, $motivo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaDevolucionesAgregar ?,?,?,?,?,?,?", [$idComprobantePago, $montoDevuelto, $montoTotal, $fechaDevolucion, $idUsuario, $motivo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposCondicionTrabajoEliminar($IdCondicionTrabajo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCondicionTrabajoEliminar ?,?", [$IdCondicionTrabajo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DiagnosticosPrioridadesXdx($dx) { 
		$data = self::DB()->select("EXEC DiagnosticosPrioridadesXdx ?", [$dx]); 
		return $data; 
	}

	public static function AtenInteGrupoHCPacienteAgregar($IdGrupoHCPaciente, $IdAtenInteGrupo, $IdPregunta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoHCPacienteAgregar ?,?,?,?", [$IdGrupoHCPaciente, $IdAtenInteGrupo, $IdPregunta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RolesEliminaHospEmergDelADMINISTRADOR() { 
		$data = self::DB()->select("EXEC RolesEliminaHospEmergDelADMINISTRADOR ", []); 
		return $data; 
	}

	public static function RecetaCabeceraModificaIdEstadoYDocumentoDespacho($IdCuentaAtencion, $IdReceta, $IdComprobantePago) { 
		$data = self::DB()->select("EXEC RecetaCabeceraModificaIdEstadoYDocumentoDespacho ?,?,?", [$IdCuentaAtencion, $IdReceta, $IdComprobantePago]); 
		return $data; 
	}

	public static function FarmMovimientoVentasDetalleActualizaCantidadPrecioTotal($Cantidad, $Precio, $Total, $MovNumero, $IdProducto) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasDetalleActualizaCantidadPrecioTotal ?,?,?,?,?", [$Cantidad, $Precio, $Total, $MovNumero, $IdProducto]); 
		return $data; 
	}

	public static function HIS_TEMPORALAgregar($Codigo1, $LabConf1, $Diagnost1, $Codigo2, $LabConf2, $Diagnost2, $Codigo3, $LabConf3, $Diagnost3, $Codigo4, $LabConf4, $Diagnost4, $Codigo5, $LabConf5, $Diagnost5, $Codigo6, $LabConf6, $Diagnost6, $Edad, $TipoEdad, $Sexo, $Peso, $FichaFam, $Establecimiento, $Servicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TEMPORALAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Codigo1, $LabConf1, $Diagnost1, $Codigo2, $LabConf2, $Diagnost2, $Codigo3, $LabConf3, $Diagnost3, $Codigo4, $LabConf4, $Diagnost4, $Codigo5, $LabConf5, $Diagnost5, $Codigo6, $LabConf6, $Diagnost6, $Edad, $TipoEdad, $Sexo, $Peso, $FichaFam, $Establecimiento, $Servicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasDetalleEliminar($idCitaSI, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SiCitasDetalleEliminar ?,?", [$idCitaSI, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_EstablecPacienteHISModificar($IdEstablecPacienteHIS, $IdEstablecimiento, $IdHisPaciente, $NroHC_FF, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_EstablecPacienteHISModificar ?,?,?,?,?", [$IdEstablecPacienteHIS, $IdEstablecimiento, $IdHisPaciente, $NroHC_FF, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_LotesSegunFiltro($lcFiltro, $IdEstablecimiento) { 
		$data = self::DB()->select("EXEC HIS_LotesSegunFiltro ?,?", [$lcFiltro, $IdEstablecimiento]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasDetEliminar($IdCausaSuspensionOperacionDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasDetEliminar ?,?", [$IdCausaSuspensionOperacionDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoEliminar($MovNumero, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoEliminar ?,?", [$MovNumero, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CondicionPacienteAlServicio($IdPaciente, $FechaIngreso, $IdServicio, $IdAtencion) { 
		$data = self::DB()->select("EXEC CondicionPacienteAlServicio ?,?,?,?", [$IdPaciente, $FechaIngreso, $IdServicio, $IdAtencion]); 
		return $data; 
	}

	public static function SunasaTiposOperacionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC SunasaTiposOperacionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesSeleccionarPorFichaFamiliar($lcFichaFamiliar) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPorFichaFamiliar ?", [$lcFichaFamiliar]); 
		return $data; 
	}

	public static function LabItemsGruposSeleccionarTodos($Filtro) { 
		$data = self::DB()->select("EXEC LabItemsGruposSeleccionarTodos ?", [$Filtro]); 
		return $data; 
	}

	public static function AtenIntePlanDesPacienteDetAgregar($IdPlanIntegralPaciente, $IdItemDesarrollo, $OrdenItem, $EjecutaAccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanDesPacienteDetAgregar ?,?,?,?,?", [$IdPlanIntegralPaciente, $IdItemDesarrollo, $OrdenItem, $EjecutaAccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_DetalleDx_VerificaSeleccionarPorId($IdHisDetalle) { 
		$data = self::DB()->select("EXEC HIS_DetalleDx_VerificaSeleccionarPorId ?", [$IdHisDetalle]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorId($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorId ?", [$IdAtencion]); 
		return $data; 
	}

	public static function FacturacionPagosACuentaAgregar($IdAtencion, $TotalPagado, $FechaPago, $IdComprobantePago, $IdEmpleadoCajero, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionPagosACuentaAgregar ?,?,?,?,?,?", [$IdAtencion, $TotalPagado, $FechaPago, $IdComprobantePago, $IdEmpleadoCajero, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SaldosNegativos() { 
		$data = self::DB()->select("EXEC SaldosNegativos ", []); 
		return $data; 
	}

	public static function AtencionesEpisodiosDetalleSeleccionarXpaciente($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosDetalleSeleccionarXpaciente ?", [$idPaciente]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtenInteVerificaIngresaPreguntaPaciente($IdPaciente, $IdAtenInteGrupo, $IdPregunta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteVerificaIngresaPreguntaPaciente ?,?,?,?", [$IdPaciente, $IdAtenInteGrupo, $IdPregunta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EstadosCamaModificar($Descripcion, $IdEstadoCama, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosCamaModificar ?,?,?", [$Descripcion, $IdEstadoCama, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoIngresosModificar($IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoIngresosModificar ?,?,?,?", [$IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactPreventaEliminar($idFactPreventa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPreventaEliminar ?,?", [$idFactPreventa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposGravedadAtencionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposGravedadAtencionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtenInteItemPlanProcedimientoSeleccionarPorId($IdItemPlanProcedimiento) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanProcedimientoSeleccionarPorId ?", [$IdItemPlanProcedimiento]); 
		return $data; 
	}

	public static function RolesAgregar($Nombre, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RolesAgregar ?,?", [$Nombre, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaCabeceraModificaIdEstado($DocumentoDespacho, $idReceta) { 
		$data = self::DB()->select("EXEC RecetaCabeceraModificaIdEstado ?,?", [$DocumentoDespacho, $idReceta]); 
		return $data; 
	}

	public static function MovimientosFormatoHCMovimientosRetornoHCPorFechasYtipoServicio($FechaInicio, $FechaFin, $idTipoServicio) { 
		$data = self::DB()->select("EXEC MovimientosFormatoHCMovimientosRetornoHCPorFechasYtipoServicio ?,?,?", [$FechaInicio, $FechaFin, $idTipoServicio]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraVariableSelPorIdVisitaEnfermera($IdVisitaEnfermera) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraVariableSelPorIdVisitaEnfermera ?", [$IdVisitaEnfermera]); 
		return $data; 
	}

	public static function SiCitasDetalleSeleccionarPorId($idCitaSI) { 
		$data = self::DB()->select("EXEC SiCitasDetalleSeleccionarPorId ?", [$idCitaSI]); 
		return $data; 
	}

	public static function HIS_EstablecPacienteHISEliminar($IdEstablecPacienteHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_EstablecPacienteHISEliminar ?,?", [$IdEstablecPacienteHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveServiciosQueSonPuntosCarga($lcFiltro) { 
		$data = self::DB()->select("EXEC DevuelveServiciosQueSonPuntosCarga ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasDetAgregar($IdCausaSuspensionOperacion, $IdSuspensionOperacionCab, $Valor, $Observacion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasDetAgregar ?,?,?,?,?,?,?,?,?", [$IdCausaSuspensionOperacion, $IdSuspensionOperacionCab, $Valor, $Observacion, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactReembolsosAgregar($Anio, $Mes, $idAreaTramitaSeguro, $idFuenteFinanciamiento, $Descripcion, $SaldoInicial, $ConsumoPorReembolsar, $ReembolsoPagado, $ReembolsoPorPagar, $SaldoFinal, $Documentos, $idEstadoReembolso, $idTipoConsumo, $idTipoComprobante, $GrabaDefinitivamente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactReembolsosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Anio, $Mes, $idAreaTramitaSeguro, $idFuenteFinanciamiento, $Descripcion, $SaldoInicial, $ConsumoPorReembolsar, $ReembolsoPagado, $ReembolsoPorPagar, $SaldoFinal, $Documentos, $idEstadoReembolso, $idTipoConsumo, $idTipoComprobante, $GrabaDefinitivamente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CondicionPacienteAlEstablecimiento($IdPaciente, $FechaIngreso, $IdAtencion) { 
		$data = self::DB()->select("EXEC CondicionPacienteAlEstablecimiento ?,?,?", [$IdPaciente, $FechaIngreso, $IdAtencion]); 
		return $data; 
	}

	public static function SunasaTiposAfiliacionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC SunasaTiposAfiliacionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesSeleccionarPoNroHistoriaDevuelveProcedencia($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPoNroHistoriaDevuelveProcedencia ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function LabItemsCptSeleccionarXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC LabItemsCptSeleccionarXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function CajaComprobantesPagoSeleccionarPagosACuentaPorIdCuenta($idCuentaAtencion, $idProducto) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoSeleccionarPagosACuentaPorIdCuenta ?,?", [$idCuentaAtencion, $idProducto]); 
		return $data; 
	}

	public static function HIS_DetalleDx_VerificaModificar($IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleDx_VerificaModificar ?,?,?,?,?", [$IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFuenteFinanciamientoFingresoSinAlta($ldFechaIni, $ldFechaFin, $IdFuenteFinanciamiento, $idEstadoCuenta) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFuenteFinanciamientoFingresoSinAlta ?,?,?,?", [$ldFechaIni, $ldFechaFin, $IdFuenteFinanciamiento, $idEstadoCuenta]); 
		return $data; 
	}

	public static function FactOrdenesServicioModificar($FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdPuntoCarga, $IdOrden, $IdEstadoOrden, $IdComprobantePago, $IdUsuarioAuditoria, $IdFormaPago) { 
		$data = self::DB()->select("EXEC FactOrdenesServicioModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$FechaModificacion, $FechaCreacion, $IdUsuarioModifica, $IdUsuarioCrea, $IdAtencion, $FechaOrden, $IdPuntoCarga, $IdOrden, $IdEstadoOrden, $IdComprobantePago, $IdUsuarioAuditoria, $IdFormaPago]); 
		return $data; 
	}

	public static function RepDesagregaCuentasItemsXreembolso($IdComprobantePago) { 
		$data = self::DB()->select("EXEC RepDesagregaCuentasItemsXreembolso ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function AtencionesEpisodiosDetalleSeleccionarPorId($idPaciente) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosDetalleSeleccionarPorId ?", [$idPaciente]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarPorIdEmpleado($IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarPorIdEmpleado ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function HGJ_CAMBIAR_TIPO_SALIDA($IDPRODUCTO, $IDINVENTARIO, $IDALMACEN, $TIPOSALIDA) { 
		$data = self::DB()->select("EXEC HGJ_CAMBIAR_TIPO_SALIDA ?,?,?,?", [$IDPRODUCTO, $IDINVENTARIO, $IDALMACEN, $TIPOSALIDA]); 
		return $data; 
	}

	public static function AtenInteVerificaIngresaPlanIntegralPaciente($IdAtenInteGrupo, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteVerificaIngresaPlanIntegralPaciente ?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EstadosCamaEliminar($IdEstadoCama, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosCamaEliminar ?,?", [$IdEstadoCama, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoParaSip2000($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC ImagMovimientoParaSip2000 ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FactPreventaAgregar($idServicio, $idTipoFinanciamiento, $Total, $fechaCreacion, $idUsuario, $idEstadoPreventa, $idAtencion, $idOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPreventaAgregar ?,?,?,?,?,?,?,?,?", [$idServicio, $idTipoFinanciamiento, $Total, $fechaCreacion, $idUsuario, $idEstadoPreventa, $idAtencion, $idOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposGravedadAtencionSeleccionarPorId($IdTipoGravedad) { 
		$data = self::DB()->select("EXEC TiposGravedadAtencionSeleccionarPorId ?", [$IdTipoGravedad]); 
		return $data; 
	}

	public static function AtenInteItemPlanProcedimientoModificar($IdItemPlanProcedimiento, $IdPlanAtencion, $IdProducto, $NumeroDosis, $IdAtenInteItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanProcedimientoModificar ?,?,?,?,?,?", [$IdItemPlanProcedimiento, $IdPlanAtencion, $IdProducto, $NumeroDosis, $IdAtenInteItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposTarifaAgregar($codigo, $TipoTarifa, $esFarmacia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposTarifaAgregar ?,?,?,?", [$codigo, $TipoTarifa, $esFarmacia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaCabeceraFiltraXcuentaYDocumentodespacho($DocumentoDespacho, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC RecetaCabeceraFiltraXcuentaYDocumentodespacho ?,?", [$DocumentoDespacho, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCajaComprobantesPagoConsultarXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraVariableSeleccionarPorId($IdVisitaEnfermeraVariable) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraVariableSeleccionarPorId ?", [$IdVisitaEnfermeraVariable]); 
		return $data; 
	}

	public static function SiCitasFiltroPorPaciente($filtro) { 
		$data = self::DB()->select("EXEC SiCitasFiltroPorPaciente ?", [$filtro]); 
		return $data; 
	}

	public static function HIS_EstablecPacienteHISAgregar($IdEstablecimiento, $IdHisPaciente, $NroHC_FF, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_EstablecPacienteHISAgregar ?,?,?,?", [$IdEstablecimiento, $IdHisPaciente, $NroHC_FF, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveServiciosDelHospitalFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC DevuelveServiciosDelHospitalFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxVentilacionMecanicaModificar($IdProgramacionSala, $IdComponentesVentilacionMecanica, $valorIngreso, $valorAlta, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxVentilacionMecanicaModificar ?,?,?,?,?,?", [$IdProgramacionSala, $IdComponentesVentilacionMecanica, $valorIngreso, $valorAlta, $idusuario, $estacion]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function TiposDestacadosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposDestacadosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesSeleccionarPoNroHistoriaDevuelveNacimiento($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarPoNroHistoriaDevuelveNacimiento ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function pa_CQxObtenerRFechas($sfecha) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerRFechas ?", [$sfecha]); 
		return $data; 
	}

	public static function CajaComprobantesPagoParaTipoTarifaFechas($FechaIni, $fechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoParaTipoTarifaFechas ?,?", [$FechaIni, $fechaFin]); 
		return $data; 
	}

	public static function HIS_DetalleDx_VerificaEliminar($IdHisDetalle, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleDx_VerificaEliminar ?,?", [$IdHisDetalle, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function atencionesSeleccionarPorFuenteFinanciamientoFingreso($FechaInicio, $FechaFin, $idFuenteFinanciamiento, $idEstadoCuenta) { 
		$data = self::DB()->select("EXEC atencionesSeleccionarPorFuenteFinanciamientoFingreso ?,?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento, $idEstadoCuenta]); 
		return $data; 
	}

	public static function FactInsumosGrupoFarmacologicoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FactInsumosGrupoFarmacologicoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabMovimientoIngresosXidMovimiento($IdMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoIngresosXidMovimiento ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function AtencionesEpisodiosDetalleModificar($idPaciente, $idEpisodio, $idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesEpisodiosDetalleModificar ?,?,?,?", [$idPaciente, $idEpisodio, $idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarPorId($IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarPorId ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function FarmDevuelveMovimientosDeProducto($IdProducto, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FarmDevuelveMovimientosDeProducto ?,?,?", [$IdProducto, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function EstadosCamaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstadosCamaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoSalidasSeleccionarPorIdMovimiento($IdMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoSalidasSeleccionarPorIdMovimiento ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function EstanciaHospitalariaSeleccionarPorAtencion($IdAtencion, $SecuenciaMayorA) { 
		$data = self::DB()->select("EXEC EstanciaHospitalariaSeleccionarPorAtencion ?,?", [$IdAtencion, $SecuenciaMayorA]); 
		return $data; 
	}

	public static function TiposGravedadAtencionModificar($Descripcion, $IdTipoGravedad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposGravedadAtencionModificar ?,?,?", [$Descripcion, $IdTipoGravedad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemPlanProcedimientoEliminar($IdItemPlanProcedimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanProcedimientoEliminar ?,?", [$IdItemPlanProcedimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposSubsectorSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposSubsectorSeleccionarTodos ", []); 
		return $data; 
	}

	public static function RecetaCabeceraActualizaFarmacia($lnIdReceta, $DocumentoNumero) { 
		$data = self::DB()->select("EXEC RecetaCabeceraActualizaFarmacia ?,?", [$lnIdReceta, $DocumentoNumero]); 
		return $data; 
	}

	public static function CQxConsentimientoInformadoDetSeleccionarPorId($IdConsentimientoInformadoDet) { 
		$data = self::DB()->select("EXEC CQxConsentimientoInformadoDetSeleccionarPorId ?", [$IdConsentimientoInformadoDet]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraVariableModificar($IdVisitaEnfermeraVariable, $IdVisitaEnfermera, $IdSignosVitales, $VariableDato, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraVariableModificar ?,?,?,?,?,?,?,?,?", [$IdVisitaEnfermeraVariable, $IdVisitaEnfermera, $IdSignosVitales, $VariableDato, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasSeleccionarPorIdPuntoCArgaYFecha($idPuntoCarga, $fechaCita) { 
		$data = self::DB()->select("EXEC SiCitasSeleccionarPorIdPuntoCArgaYFecha ?,?", [$idPuntoCarga, $fechaCita]); 
		return $data; 
	}

	public static function His_EstablecimientosAgregar($IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC His_EstablecimientosAgregar ?,?", [$IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DevuelveServiciosDelHospital($Filtro, $FiltroTipoEstado, $FiltroEspecialidades, $Orden) { 
		$data = self::DB()->select("EXEC DevuelveServiciosDelHospital ?,?,?,?", [$Filtro, $FiltroTipoEstado, $FiltroEspecialidades, $Orden]); 
		return $data; 
	}

	public static function pa_CQxTipoAnestesiaDetListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxTipoAnestesiaDetListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesModificar($idFactPaquete, $idPuntoCarga, $idEspecialidadServicio, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesModificar ?,?,?,?,?,?,?,?", [$idFactPaquete, $idPuntoCarga, $idEspecialidadServicio, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantePagoSeleccionarXidCajaGestion($IdCajaGestion) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoSeleccionarXidCajaGestion ?", [$IdCajaGestion]); 
		return $data; 
	}

	public static function UPServiciosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC UPServiciosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabMovimientoDetalleSeleccionarPorId($idMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoDetalleSeleccionarPorId ?", [$idMovimiento]); 
		return $data; 
	}

	public static function pa_CQxObtenerDias($lcFecha) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerDias ?", [$lcFecha]); 
		return $data; 
	}

	public static function CajaComprobantesPagoParaTipoTarifa($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoParaTipoTarifa ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

	public static function HIS_DetalleDx_VerificaAgregar($IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DetalleDx_VerificaAgregar ?,?,?,?,?", [$IdHisDetalle, $IdCIE, $IdSubClasificacionDX, $CodLAB, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HGJ_SP_DESCRIPCION_PACIENTE($IdPaciente) { 
		$data = self::DB()->select("EXEC HGJ_SP_DESCRIPCION_PACIENTE ?", [$IdPaciente]); 
		return $data; 
	}

	public static function atencionesSeleccionarPorFuenteFinanciamientoFAltaMedica($FechaInicio, $FechaFin, $idFuenteFinanciamiento, $idEstadoCuenta) { 
		$data = self::DB()->select("EXEC atencionesSeleccionarPorFuenteFinanciamientoFAltaMedica ?,?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento, $idEstadoCuenta]); 
		return $data; 
	}

	public static function FactInsumosGrupoFarmacologicoSeleccionarPorId($IdGrupoFarmacologico) { 
		$data = self::DB()->select("EXEC FactInsumosGrupoFarmacologicoSeleccionarPorId ?", [$IdGrupoFarmacologico]); 
		return $data; 
	}

	public static function LabMovimientoIngresosSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoIngresosSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarTodosPorIdAtencion($lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarTodosPorIdAtencion ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarPorDNI($DNI) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarPorDNI ?", [$DNI]); 
		return $data; 
	}

	public static function FarmMovimientoVentasFiltraPorFechasAlmacen($FechaEgrIni, $FechaEgrFin, $idAlmacenOrigen, $movNumero, $movTipo) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasFiltraPorFechasAlmacen ?,?,?,?,?", [$FechaEgrIni, $FechaEgrFin, $idAlmacenOrigen, $movNumero, $movTipo]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteXtipoPaquete($tipoPaquete) { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteXtipoPaquete ?", [$tipoPaquete]); 
		return $data; 
	}

	public static function ImagMovimientoSalidasSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoSalidasSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosXcuentaYconexion($idCuenta) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosXcuentaYconexion ?", [$idCuenta]); 
		return $data; 
	}

	public static function TiposGravedadAtencionEliminar($IdTipoGravedad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposGravedadAtencionEliminar ?,?", [$IdTipoGravedad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenInteItemPlanProcedimientoAgregar($IdPlanAtencion, $IdProducto, $NumeroDosis, $IdAtenInteItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanProcedimientoAgregar ?,?,?,?,?", [$IdPlanAtencion, $IdProducto, $NumeroDosis, $IdAtenInteItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposSubsectorSeleccionarPorId($IdTipoSubsector) { 
		$data = self::DB()->select("EXEC TiposSubsectorSeleccionarPorId ?", [$IdTipoSubsector]); 
		return $data; 
	}

	public static function Enfermeria_VariablesComboSeleccionarValores($IdVariable) { 
		$data = self::DB()->select("EXEC Enfermeria_VariablesComboSeleccionarValores ?", [$IdVariable]); 
		return $data; 
	}

	public static function CQxConsentimientoInformadoDetModificar($IdConsentimientoInformadoDet, $IdConsentimientoInformadoCab, $Observacion, $IdOrdenOperatoria, $IdOrdenOperatoriaMQ, $IdMedico, $Fecha, $Hora, $NroConsentimientoInformadoDet, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxConsentimientoInformadoDetModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdConsentimientoInformadoDet, $IdConsentimientoInformadoCab, $Observacion, $IdOrdenOperatoria, $IdOrdenOperatoriaMQ, $IdMedico, $Fecha, $Hora, $NroConsentimientoInformadoDet, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraVariableEliminar($IdVisitaEnfermeraVariable, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraVariableEliminar ?,?", [$IdVisitaEnfermeraVariable, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasPorGrupoYMes($idSala, $mes, $anio) { 
		$data = self::DB()->select("EXEC SiCitasPorGrupoYMes ?,?,?", [$idSala, $mes, $anio]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosFiltraPorIdOrden($idOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosFiltraPorIdOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function Sismedv2SeleccionarPrecios($TablaDBF, $Where) { 
		$data = self::DB()->select("EXEC Sismedv2SeleccionarPrecios ?,?", [$TablaDBF, $Where]); 
		return $data; 
	}

	public static function pa_CQxTestAldretteRecuperacionPostAnestDetModificar($IdProgramacionSala, $IdComponentesTestAldrette, $valorIngreso, $valorEgreso, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxTestAldretteRecuperacionPostAnestDetModificar ?,?,?,?,?,?", [$IdProgramacionSala, $IdComponentesTestAldrette, $valorIngreso, $valorEgreso, $idusuario, $estacion]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesEliminarXidFactPaquete($IdFactPaquete) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesEliminarXidFactPaquete ?", [$IdFactPaquete]); 
		return $data; 
	}

	public static function CajaActualizaDatosDeFactura($SubTotal, $Ruc, $RazonSocial, $Igv, $Total, $FechaCobranza, $IdComprobantePagoActual) { 
		$data = self::DB()->select("EXEC CajaActualizaDatosDeFactura ?,?,?,?,?,?,?", [$SubTotal, $Ruc, $RazonSocial, $Igv, $Total, $FechaCobranza, $IdComprobantePagoActual]); 
		return $data; 
	}

	public static function EmergenciaCausaExternaMorbilidadSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EmergenciaCausaExternaMorbilidadSeleccionarTodos ", []); 
		return $data; 
	}

	public static function LabMovimientoDetalleSeleccionarPorFechasYpuntoCarga($FechaInicio, $FechaFin, $idUsuario, $idProducto) { 
		$data = self::DB()->select("EXEC LabMovimientoDetalleSeleccionarPorFechasYpuntoCarga ?,?,?,?", [$FechaInicio, $FechaFin, $idUsuario, $idProducto]); 
		return $data; 
	}

	public static function CajaComprobantesPagoChequeaSiYaPago($IdCuentaAtencion, $lnIdServicio) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoChequeaSiYaPago ?,?", [$IdCuentaAtencion, $lnIdServicio]); 
		return $data; 
	}

	public static function FactPuntosCargaAgregarDesdeServiciosIdTipoServicio2y3($IdPuntoCarga, $Descripcion, $IdUPS, $IdServicio) { 
		$data = self::DB()->select("EXEC FactPuntosCargaAgregarDesdeServiciosIdTipoServicio2y3 ?,?,?,?", [$IdPuntoCarga, $Descripcion, $IdUPS, $IdServicio]); 
		return $data; 
	}

	public static function HGJ_SP_DESCRIPCION_ATENCION($IdAtencion) { 
		$data = self::DB()->select("EXEC HGJ_SP_DESCRIPCION_ATENCION ?", [$IdAtencion]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechasDeIngresoYtipoServicioOconexion($lcMes, $lcAnio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechasDeIngresoYtipoServicioOconexion ?,?", [$lcMes, $lcAnio]); 
		return $data; 
	}

	public static function FactInsumosGrupoFarmacologicoModificar($Descripcion, $IdGrupoFarmacologico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactInsumosGrupoFarmacologicoModificar ?,?,?", [$Descripcion, $IdGrupoFarmacologico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoIngresosModificar($IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoIngresosModificar ?,?,?,?", [$IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarPorNroCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarPorNroCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarPorCodigoPlanilla($CodigoPlanilla) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarPorCodigoPlanilla ?", [$CodigoPlanilla]); 
		return $data; 
	}

	public static function HGJ_SP_AGREGAR_ESPECIALIDAD_MEDICOS_SEGUN_OTRA_ESPECIALIDAD($idEspecialidadActual, $idEspecialidadNueva) { 
		$data = self::DB()->select("EXEC HGJ_SP_AGREGAR_ESPECIALIDAD_MEDICOS_SEGUN_OTRA_ESPECIALIDAD ?,?", [$idEspecialidadActual, $idEspecialidadNueva]); 
		return $data; 
	}

	public static function FarmMovimientoVentasFiltraPorFechas($FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasFiltraPorFechas ?,?", [$FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagMovimientoSalidasModificar($IdMovimiento, $IdResponsable, $idMotivoSalida, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoSalidasModificar ?,?,?,?", [$IdMovimiento, $IdResponsable, $idMotivoSalida, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosXcuenta($ml_idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosXcuenta ?", [$ml_idCuentaAtencion]); 
		return $data; 
	}

	public static function TiposGravedadAtencionAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposGravedadAtencionAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanIntegralPacienteSeleccionarPorId($IdPlanIntegralPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanIntegralPacienteSeleccionarPorId ?", [$IdPlanIntegralPaciente]); 
		return $data; 
	}

	public static function TiposSubsectorModificar($Descripcion, $IdTipoSubsector, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSubsectorModificar ?,?,?", [$Descripcion, $IdTipoSubsector, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajerosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CajerosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CQxConsentimientoInformadoDetEliminar($IdConsentimientoInformadoDet) { 
		$data = self::DB()->select("EXEC CQxConsentimientoInformadoDetEliminar ?", [$IdConsentimientoInformadoDet]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraVariableAgregar($IdVisitaEnfermera, $IdSignosVitales, $VariableDato, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraVariableAgregar ?,?,?,?,?,?,?,?", [$IdVisitaEnfermera, $IdSignosVitales, $VariableDato, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasDetalleSeleccionarPorLlaveTicket($llaveTicket) { 
		$data = self::DB()->select("EXEC SiCitasDetalleSeleccionarPorLlaveTicket ?", [$llaveTicket]); 
		return $data; 
	}

	public static function His_EstablecimientosSeleccionarPorId($IdEstablecimiento) { 
		$data = self::DB()->select("EXEC His_EstablecimientosSeleccionarPorId ?", [$IdEstablecimiento]); 
		return $data; 
	}

	public static function FactCatalogoServiciosHospXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosHospXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxTestAldretteRecuperacionDetModificar($IdProgramacionSala, $IdComponentesTestAldrette, $valorIngreso, $valorEgreso, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxTestAldretteRecuperacionDetModificar ?,?,?,?,?,?", [$IdProgramacionSala, $IdComponentesTestAldrette, $valorIngreso, $valorEgreso, $idusuario, $estacion]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesEliminar($idFactPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesEliminar ?,?", [$idFactPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ConsumoMedicamentosPorIdCuentaConSeguroYparticular($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC ConsumoMedicamentosPorIdCuentaConSeguroYparticular ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposEstadoCivilTodos() { 
		$data = self::DB()->select("EXEC TiposEstadoCivilTodos ", []); 
		return $data; 
	}

	public static function LabMovimientoCPTSeleccionarPorId($idMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoCPTSeleccionarPorId ?", [$idMovimiento]); 
		return $data; 
	}

	public static function ReporteEliminaTodoContenido($NombreTabla) { 
		$data = self::DB()->select("EXEC ReporteEliminaTodoContenido ?", [$NombreTabla]); 
		return $data; 
	}

	public static function Reporte_direccionMedica($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC Reporte_direccionMedica ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FactPuntosCargaAgregar($IdPuntoCarga, $TipoPunto, $Descripcion, $IdUPS, $IdServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactPuntosCargaAgregar ?,?,?,?,?,?", [$IdPuntoCarga, $TipoPunto, $Descripcion, $IdUPS, $IdServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechasDeIngresoYtipoServicio($FechaEgrIni, $FechaEgrFin, $idTipoServicio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechasDeIngresoYtipoServicio ?,?,?", [$FechaEgrIni, $FechaEgrFin, $idTipoServicio]); 
		return $data; 
	}

	public static function FactInsumosGrupoFarmacologicoEliminar($IdGrupoFarmacologico, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactInsumosGrupoFarmacologicoEliminar ?,?", [$IdGrupoFarmacologico, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoIngresosEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoIngresosEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarPorIdAtencionIdDx($IdAtencion, $IdDiagnostico) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarPorIdAtencionIdDx ?,?", [$IdAtencion, $IdDiagnostico]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarParaPendientePagoBienesInsumos($lIdEmpleadoActual, $lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarParaPendientePagoBienesInsumos ?,?", [$lIdEmpleadoActual, $lIdCuentaAtencion]); 
		return $data; 
	}

	public static function HGJ_SP_SERVICIOS_PRECIOPARTICULAR_OTROFINANCIAMIENTO($IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC HGJ_SP_SERVICIOS_PRECIOPARTICULAR_OTROFINANCIAMIENTO ?", [$IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function FarmMovimientoVentasFiltraFuentesFinanciamiento($FechaInicio, $FechaFin, $idAlmacenOrigen) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasFiltraFuentesFinanciamiento ?,?,?", [$FechaInicio, $FechaFin, $idAlmacenOrigen]); 
		return $data; 
	}

	public static function TiposRolesCQxSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposRolesCQxSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagMovimientoSalidasEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoSalidasEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function facturacionBienesFinanciamientosSoloExonerados($MovNumero, $MovTipo, $IdProducto) { 
		$data = self::DB()->select("EXEC facturacionBienesFinanciamientosSoloExonerados ?,?,?", [$MovNumero, $MovTipo, $IdProducto]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function AtenInteBuscarPlanIntegralPorPacienteYGrupo($IdAtenInteGrupo, $IdPaciente) { 
		$data = self::DB()->select("EXEC AtenInteBuscarPlanIntegralPorPacienteYGrupo ?,?", [$IdAtenInteGrupo, $IdPaciente]); 
		return $data; 
	}

	public static function TiposSubsectorEliminar($IdTipoSubsector, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSubsectorEliminar ?,?", [$IdTipoSubsector, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleAgregar($idReceta, $idItem, $CantidadPedida, $Precio, $Total, $SaldoEnRegistroReceta, $SaldoEnDespachoReceta, $CantidadDespachada, $idDosisRecetada, $idEstadoDetalle, $MotivoAnulacionMedico, $observaciones, $IdViaAdministracion, $dx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaDetalleAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idReceta, $idItem, $CantidadPedida, $Precio, $Total, $SaldoEnRegistroReceta, $SaldoEnDespachoReceta, $CantidadDespachada, $idDosisRecetada, $idEstadoDetalle, $MotivoAnulacionMedico, $observaciones, $IdViaAdministracion, $dx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxConsentimientoInformadoDetAgregar($IdConsentimientoInformadoCab, $Observacion, $IdOrdenOperatoria, $IdOrdenOperatoriaMQ, $IdMedico, $Hora, $NroConsentimientoInformadoDet, $IdUsuario, $Estacion, $IdS) { 
		$data = self::DB()->select("EXEC CQxConsentimientoInformadoDetAgregar ?,?,?,?,?,?,?,?,?,?", [$IdConsentimientoInformadoCab, $Observacion, $IdOrdenOperatoria, $IdOrdenOperatoriaMQ, $IdMedico, $Hora, $NroConsentimientoInformadoDet, $IdUsuario, $Estacion, $IdS]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraModificar($IdVisitaEnfermera, $IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdVisita, $IdMedico, $IdCQxEtapas, $FechaHoraVisita, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdVisitaEnfermera, $IdProgramacionSala, $IdOrdenOperatoriaMQ, $IdVisita, $IdMedico, $IdCQxEtapas, $FechaHoraVisita, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasResumenPorDia($fechaCita, $idSala) { 
		$data = self::DB()->select("EXEC SiCitasResumenPorDia ?,?", [$fechaCita, $idSala]); 
		return $data; 
	}

	public static function ImagMovimientoDetalleSeleccionarPorFechasYpuntoCarga($FechaInicio, $FechaFin, $idPuntoCarga, $idProducto) { 
		$data = self::DB()->select("EXEC ImagMovimientoDetalleSeleccionarPorFechasYpuntoCarga ?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $idProducto]); 
		return $data; 
	}

	public static function FacturacionPaquetesSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC FacturacionPaquetesSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxTestAldretteRecuperacionDetAgregar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxTestAldretteRecuperacionDetAgregar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesSeleccionarPorId($idFactPaquete) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesSeleccionarPorId ?", [$idFactPaquete]); 
		return $data; 
	}

	public static function ConsultaatencionesporidAtencion($IdAtencion) { 
		$data = self::DB()->select("EXEC ConsultaatencionesporidAtencion ?", [$IdAtencion]); 
		return $data; 
	}

	public static function TiposEstadoCivilSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposEstadoCivilSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosAgregarInformacion($Codigo, $Nombre, $IdServicioGrupo, $IdServicioSubGrupo, $IdServicioSeccion, $EsCPT, $NombreMINSA) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosAgregarInformacion ?,?,?,?,?,?,?", [$Codigo, $Nombre, $IdServicioGrupo, $IdServicioSubGrupo, $IdServicioSeccion, $EsCPT, $NombreMINSA]); 
		return $data; 
	}

	public static function ProcedimientosXCodigo($CodigoCPT2004) { 
		$data = self::DB()->select("EXEC ProcedimientosXCodigo ?", [$CodigoCPT2004]); 
		return $data; 
	}

	public static function FarmaciaConsumosHospitalizadosFiltraPorFechasEgresoAdministrativo($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FarmaciaConsumosHospitalizadosFiltraPorFechasEgresoAdministrativo ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function TiposTarifaCptModificarXidproducto($idTipoTarifa, $idProductoCpt) { 
		$data = self::DB()->select("EXEC TiposTarifaCptModificarXidproducto ?,?", [$idTipoTarifa, $idProductoCpt]); 
		return $data; 
	}

	public static function HGJ_SP_FARMACIA_MESES_POR_PACIENTE($IdPaciente, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC HGJ_SP_FARMACIA_MESES_POR_PACIENTE ?,?,?", [$IdPaciente, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechasDeEgresoAdministrativo($FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechasDeEgresoAdministrativo ?,?", [$FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function FactInsumosGrupoFarmacologicoAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactInsumosGrupoFarmacologicoAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoIngresosAgregar($IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoIngresosAgregar ?,?,?,?", [$IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarPorId($IdAtencionDiagnostico) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarPorId ?", [$IdAtencionDiagnostico]); 
		return $data; 
	}

	public static function EmpleadosSeleccionarParaModificacionDeCuentaServicio($lIdEmpleadoActual, $lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC EmpleadosSeleccionarParaModificacionDeCuentaServicio ?,?", [$lIdEmpleadoActual, $lIdCuentaAtencion]); 
		return $data; 
	}

	public static function farmMovimientoVentasExoneracionesEnFarmacia($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasExoneracionesEnFarmacia ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function EstadosAtencionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EstadosAtencionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagMovimientoSalidasAgregar($IdMovimiento, $IdResponsable, $idMotivoSalida, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoSalidasAgregar ?,?,?,?", [$IdMovimiento, $IdResponsable, $idMotivoSalida, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosSeleccionaXProdFinanciam($MovNumero, $MovTipo, $idProducto, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosSeleccionaXProdFinanciam ?,?,?,?", [$MovNumero, $MovTipo, $idProducto, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaSeleccionarPorId($IdTipoNumeracion) { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaSeleccionarPorId ?", [$IdTipoNumeracion]); 
		return $data; 
	}

	public static function CierraPreVentasFarmaciaDelDiaAnterior($FechaCreacion, $HoraCreacion) { 
		$data = self::DB()->select("EXEC CierraPreVentasFarmaciaDelDiaAnterior ?,?", [$FechaCreacion, $HoraCreacion]); 
		return $data; 
	}

	public static function TiposSubsectorAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSubsectorAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleActualizaCantDespachada($idReceta, $idItem, $CantidadDespachada, $IdEstadoDetalle) { 
		$data = self::DB()->select("EXEC RecetaDetalleActualizaCantDespachada ?,?,?,?", [$idReceta, $idItem, $CantidadDespachada, $IdEstadoDetalle]); 
		return $data; 
	}

	public static function ListarMedicamentos($idreceta) { 
		$data = self::DB()->select("EXEC ListarMedicamentos ?", [$idreceta]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraEliminar($IdVisitaEnfermera, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraEliminar ?,?", [$IdVisitaEnfermera, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoCPTSeleccionarPorId($idMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoCPTSeleccionarPorId ?", [$idMovimiento]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServSEGUROS($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServSEGUROS ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxRecuperacionPostAnestesicaAgregar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxRecuperacionPostAnestesicaAgregar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamFiltrarXIdOrdenProductoTFinanc($IdOrden, $IdProducto, $IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamFiltrarXIdOrdenProductoTFinanc ?,?,?", [$IdOrden, $IdProducto, $IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function CajaComprobantesSeleccionarPorCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC CajaComprobantesSeleccionarPorCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposEstadoCivilSeleccionarPorId($IdEstadoCivil) { 
		$data = self::DB()->select("EXEC TiposEstadoCivilSeleccionarPorId ?", [$IdEstadoCivil]); 
		return $data; 
	}

	public static function FactCatalogoServiciosAgregarCodigoNombre($Codigo, $Nombre, $IdEstado) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosAgregarCodigoNombre ?,?,?", [$Codigo, $Nombre, $IdEstado]); 
		return $data; 
	}

	public static function ProcedimientosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ProcedimientosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmaciaConsolidado($idCaja, $FechaInicio, $FechaFin, $idTurno, $idCajero) { 
		$data = self::DB()->select("EXEC FarmaciaConsolidado ?,?,?,?,?", [$idCaja, $FechaInicio, $FechaFin, $idTurno, $idCajero]); 
		return $data; 
	}

	public static function TiposTarifaCptModificar($idTipoTarifa, $idProductoCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposTarifaCptModificar ?,?,?", [$idTipoTarifa, $idProductoCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HGJ_SP_FARMACIA_MESES_POR_CUENTA($Cuentas) { 
		$data = self::DB()->select("EXEC HGJ_SP_FARMACIA_MESES_POR_CUENTA ?", [$Cuentas]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechaIngresoYfuenteFinanciamiento($FechaInicio, $FechaFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechaIngresoYfuenteFinanciamiento ?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function FactCatalogoServiciosGrupoSeleccionarPorId($IdServicioGrupo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosGrupoSeleccionarPorId ?", [$IdServicioGrupo]); 
		return $data; 
	}

	public static function LabMovimientoDetalleModificar($idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoDetalleModificar ?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarPorAtencionSinInterconsulta($IdAtencion, $TipoDiagnostico) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarPorAtencionSinInterconsulta ?,?", [$IdAtencion, $TipoDiagnostico]); 
		return $data; 
	}

	public static function EmpleadosXusuario($sUsuario) { 
		$data = self::DB()->select("EXEC EmpleadosXusuario ?", [$sUsuario]); 
		return $data; 
	}

	public static function farmMovimientoVentasEliminar($movNumero, $movTipo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasEliminar ?,?,?", [$movNumero, $movTipo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function EstadosAtencionSeleccionarPorId($IdEstadoAtencion) { 
		$data = self::DB()->select("EXEC EstadosAtencionSeleccionarPorId ?", [$IdEstadoAtencion]); 
		return $data; 
	}

	public static function ImagMovimientoSeleccionarPorFechasPuntoCargaSalidas($FechaInicio, $FechaFin, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC ImagMovimientoSeleccionarPorFechasPuntoCargaSalidas ?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosSeleccionarPorIdProducto($MovNumero, $MovTipo, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosSeleccionarPorIdProducto ?,?,?", [$MovNumero, $MovTipo, $idProducto]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaSeleccionarDeHospitalizacion() { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaSeleccionarDeHospitalizacion ", []); 
		return $data; 
	}

	public static function CPTProcedimientosSeleccionarPorCodigo($CodigoCpt) { 
		$data = self::DB()->select("EXEC CPTProcedimientosSeleccionarPorCodigo ?", [$CodigoCpt]); 
		return $data; 
	}

	public static function AtencionesHijoMadreSeleccionarPorId($idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesHijoMadreSeleccionarPorId ?", [$idAtencion]); 
		return $data; 
	}

	public static function LabMovimientoAgregar($MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdLabEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoAgregar ?,?,?,?,?,?,?", [$MovTipo, $IdTipoConcepto, $IdPuntoCarga, $Fecha, $IdUsuario, $IdLabEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxProgramacionRolesSeleccionarPorId($IdProgramacionRoles) { 
		$data = self::DB()->select("EXEC CQxProgramacionRolesSeleccionarPorId ?", [$IdProgramacionRoles]); 
		return $data; 
	}

	public static function FactPuntosCargaActualizaCupos($idPuntoCarga, $NroCupos, $NroCuposMinutos, $HoraInicioDiaCita) { 
		$data = self::DB()->select("EXEC FactPuntosCargaActualizaCupos ?,?,?,?", [$idPuntoCarga, $NroCupos, $NroCuposMinutos, $HoraInicioDiaCita]); 
		return $data; 
	}

	public static function MovimientosFormatosHCPorIdGrupo($IdGrupo) { 
		$data = self::DB()->select("EXEC MovimientosFormatosHCPorIdGrupo ?", [$IdGrupo]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServPARTIC($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPacExtPorCuentaHistoriaApellidosServPARTIC ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxRecuperacionPostAnestesicaEliminar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxRecuperacionPostAnestesicaEliminar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FacturacionServicioDevolucionesXcuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioDevolucionesXcuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function CajaComprobantesPagoXcuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXcuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposEstadoCivilModificar($Descripcion, $IdEstadoCivil, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposEstadoCivilModificar ?,?,?", [$Descripcion, $IdEstadoCivil, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosAgregar($IdServicioSubGrupo, $IdPartida, $IdCentroCosto, $IdServicioSubSeccion, $IdServicioSeccion, $IdServicioGrupo, $Nombre, $Codigo, $EsCPT, $NombreMINSA, $idEstado, $codigoSIS, $LabResultadoAutomatico, $idProveedor, $equipoCodigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdServicioSubGrupo, $IdPartida, $IdCentroCosto, $IdServicioSubSeccion, $IdServicioSeccion, $IdServicioGrupo, $Nombre, $Codigo, $EsCPT, $NombreMINSA, $idEstado, $codigoSIS, $LabResultadoAutomatico, $idProveedor, $equipoCodigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProcedimientosSeleccionarPorId($IdProcedimiento) { 
		$data = self::DB()->select("EXEC ProcedimientosSeleccionarPorId ?", [$IdProcedimiento]); 
		return $data; 
	}

	public static function FarmaciaBoletasPorIdPacienteIdCuenta($idPaciente, $idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FarmaciaBoletasPorIdPacienteIdCuenta ?,?", [$idPaciente, $idCuentaAtencion]); 
		return $data; 
	}

	public static function TiposTarifaCptEliminarPorIdProducto($IdProducto, $IdTipoTarifa) { 
		$data = self::DB()->select("EXEC TiposTarifaCptEliminarPorIdProducto ?,?", [$IdProducto, $IdTipoTarifa]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechaIngresoYespecialidadDelServicio($IdEspecialidad, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechaIngresoYespecialidadDelServicio ?,?,?", [$IdEspecialidad, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FactCatalogoServiciosGrupoModificar($Descripcion, $IdServicioGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosGrupoModificar ?,?,?", [$Descripcion, $IdServicioGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoDetalleEliminar($idMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoDetalleEliminar ?,?", [$idMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarPorAtencion($IdAtencion, $TipoDiagnostico) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarPorAtencion ?,?", [$IdAtencion, $TipoDiagnostico]); 
		return $data; 
	}

	public static function EmpleadosXidentificadorYusuario($IdEmpleado, $Usuario) { 
		$data = self::DB()->select("EXEC EmpleadosXidentificadorYusuario ?,?", [$IdEmpleado, $Usuario]); 
		return $data; 
	}

	public static function HistoriasClinicasYPacientesEliminarPorNroHistoriaClinica($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC HistoriasClinicasYPacientesEliminarPorNroHistoriaClinica ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function CQxEtapasSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CQxEtapasSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagMovimientoSeleccionarPorFechasPuntoCargaIngresos($FechaInicio, $FechaFin, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC ImagMovimientoSeleccionarPorFechasPuntoCargaIngresos ?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosSeleccionarPorId($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosSeleccionarPorId ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaSeleccionarDefinitivos($IdTipoAdicional) { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaSeleccionarDefinitivos ?", [$IdTipoAdicional]); 
		return $data; 
	}

	public static function ConsultaFactCatalogoServiciosPtosXidProducto($IdProducto, $IdPuntoCarga) { 
		$data = self::DB()->select("EXEC ConsultaFactCatalogoServiciosPtosXidProducto ?,?", [$IdProducto, $IdPuntoCarga]); 
		return $data; 
	}

	public static function AtencionesHijoMadreModificar($idAtencion, $idAtencionMadre, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesHijoMadreModificar ?,?,?", [$idAtencion, $idAtencionMadre, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleEliminar($idReceta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC RecetaDetalleEliminar ?,?", [$idReceta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabResultadosEliminarXidProductoIdOrden($IdProductoCpt, $IdOrden) { 
		$data = self::DB()->select("EXEC LabResultadosEliminarXidProductoIdOrden ?,?", [$IdProductoCpt, $IdOrden]); 
		return $data; 
	}

	public static function CQxProgramacionRolesModificar($IdProgramacionRoles, $IdMedico, $IdRolesCQx, $IdProgramacionSala, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxProgramacionRolesModificar ?,?,?,?,?,?,?,?,?,?", [$IdProgramacionRoles, $IdMedico, $IdRolesCQx, $IdProgramacionSala, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasBloqueadasWEBEliminarXFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC CitasBloqueadasWEBEliminarXFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function MovimientosFormatoHCMovimientosPorDia($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC MovimientosFormatoHCMovimientosPorDia ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FacturacionPagosACuentaSeleccionarPorId($IdPagosACuenta) { 
		$data = self::DB()->select("EXEC FacturacionPagosACuentaSeleccionarPorId ?", [$IdPagosACuenta]); 
		return $data; 
	}

	public static function pa_CQxObtenerVentilacionMecanicaDet($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerVentilacionMecanicaDet ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FactPuntosCargaServicioSeleccionarPorId($IdPuntoCargaServicio) { 
		$data = self::DB()->select("EXEC FactPuntosCargaServicioSeleccionarPorId ?", [$IdPuntoCargaServicio]); 
		return $data; 
	}

	public static function CajaComprobantesPagoTotalPorGestion($IdGestionCaja) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoTotalPorGestion ?", [$IdGestionCaja]); 
		return $data; 
	}

	public static function TiposEstadoCivilEliminar($IdEstadoCivil, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposEstadoCivilEliminar ?,?", [$IdEstadoCivil, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosActualizarInformacion($IdProducto, $Nombre) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosActualizarInformacion ?,?", [$IdProducto, $Nombre]); 
		return $data; 
	}

	public static function DistritosSeleccionarXfiltro($Filtro) { 
		$data = self::DB()->select("EXEC DistritosSeleccionarXfiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function FacturacionServiciosPagosSeleccionarPorIdComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionServiciosPagosSeleccionarPorIdComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function TiposTarifaCptEliminar($idTipoTarifa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposTarifaCptEliminar ?,?", [$idTipoTarifa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechaIngresoMedicoYfuenteFinanciamientoSinAlta($ldFechaIni, $ldFechaFin, $IdFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechaIngresoMedicoYfuenteFinanciamientoSinAlta ?,?,?", [$ldFechaIni, $ldFechaFin, $IdFuenteFinanciamiento]); 
		return $data; 
	}

	public static function FactCatalogoServiciosGrupoEliminar($IdServicioGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosGrupoEliminar ?,?", [$IdServicioGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoDetalleAgregar($idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoDetalleAgregar ?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $idProducto, $CantidadFallada, $Cantidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarHospitalizadosFallecidosPorFechasSexoTipodx($TipoSexo, $TipoDx, $FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarHospitalizadosFallecidosPorFechasSexoTipodx ?,?,?,?", [$TipoSexo, $TipoDx, $FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function EmpleadosXidentificadorYCuentaExonera($lIdEmpleadoActual, $lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC EmpleadosXidentificadorYCuentaExonera ?,?", [$lIdEmpleadoActual, $lIdCuentaAtencion]); 
		return $data; 
	}

	public static function HistoriasClinicasXIdPaciente($IdPaciente) { 
		$data = self::DB()->select("EXEC HistoriasClinicasXIdPaciente ?", [$IdPaciente]); 
		return $data; 
	}

	public static function CQxEtapasSeleccionarPorId($IdCQxEtapas) { 
		$data = self::DB()->select("EXEC CQxEtapasSeleccionarPorId ?", [$IdCQxEtapas]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesModificar($IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaImagen, $idPersonaRecoge, $zonaRayosX, $PorcInformeRadiolog, $ResultadoFinal, $EsContraste, $EsContrasteIonico, $idDiagnostico, $EsDiagnosticoDefinitivo, $Eo_FUM, $Eo_Gestantes, $Eo_Partos, $Eo_EG, $Paciente, $IdTipoSexo, $FechaNacimiento, $HCrx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaImagen, $idPersonaRecoge, $zonaRayosX, $PorcInformeRadiolog, $ResultadoFinal, $EsContraste, $EsContrasteIonico, $idDiagnostico, $EsDiagnosticoDefinitivo, $Eo_FUM, $Eo_Gestantes, $Eo_Partos, $Eo_EG, $Paciente, $IdTipoSexo, $FechaNacimiento, $HCrx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosPorIdCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosPorIdCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaSeleccionarDeEmergencia() { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaSeleccionarDeEmergencia ", []); 
		return $data; 
	}

	public static function HGJ_SP_HISTORIA_CLINICA_REGENERAR($P_NROHISTORIA) { 
		$data = self::DB()->select("EXEC HGJ_SP_HISTORIA_CLINICA_REGENERAR ?", [$P_NROHISTORIA]); 
		return $data; 
	}

	public static function CatalogoServiciosHospSeleccionarXidProductoIdTipoFinanciamiento($IdProducto, $IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC CatalogoServiciosHospSeleccionarXidProductoIdTipoFinanciamiento ?,?", [$IdProducto, $IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function AtencionesHijoMadreEliminar($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesHijoMadreEliminar ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RecetaDetalleCantidadMayorCero() { 
		$data = self::DB()->select("EXEC RecetaDetalleCantidadMayorCero ", []); 
		return $data; 
	}

	public static function LabResultadosPorItemsActualizar($IdProductoCpt, $IdOrden, $ordenXresultado, $ValorNumero, $ValorTexto, $ValorCombo, $ValorCheck, $lnIdRealizaAnalisis, $lnIdUsuario, $lcFecha, $idGrupo, $idItem, $valorReferencial, $metodo) { 
		$data = self::DB()->select("EXEC LabResultadosPorItemsActualizar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProductoCpt, $IdOrden, $ordenXresultado, $ValorNumero, $ValorTexto, $ValorCombo, $ValorCheck, $lnIdRealizaAnalisis, $lnIdUsuario, $lcFecha, $idGrupo, $idItem, $valorReferencial, $metodo]); 
		return $data; 
	}

	public static function CQxProgramacionRolesEliminar($IdProgramacionRoles, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxProgramacionRolesEliminar ?,?", [$IdProgramacionRoles, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoResultadosSeleccionarPorIdPorCpt($idMovimiento, $idProductoCpt) { 
		$data = self::DB()->select("EXEC ImagMovimientoResultadosSeleccionarPorIdPorCpt ?,?", [$idMovimiento, $idProductoCpt]); 
		return $data; 
	}

	public static function ProCatalogoDiagnosticosSeleccionarPorIdPrograma($IdPrograma) { 
		$data = self::DB()->select("EXEC ProCatalogoDiagnosticosSeleccionarPorIdPrograma ?", [$IdPrograma]); 
		return $data; 
	}

	public static function EmpleadosFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC EmpleadosFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxObtenerTestAldreteRecPostAnestesica($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerTestAldreteRecPostAnestesica ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarPorId($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarPorId ?", [$IdProducto]); 
		return $data; 
	}

	public static function CajaComprobantesPagosSeleccionarPorIdTipoFinanciamiento($IdtipoFinanciamiento) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagosSeleccionarPorIdTipoFinanciamiento ?", [$IdtipoFinanciamiento]); 
		return $data; 
	}

	public static function TiposEmpleadosSeleccionarId($IdTipoEmpleado) { 
		$data = self::DB()->select("EXEC TiposEmpleadosSeleccionarId ?", [$IdTipoEmpleado]); 
		return $data; 
	}

	public static function FactCatalogoServiciosActualizarIdOpcsNull() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosActualizarIdOpcsNull ", []); 
		return $data; 
	}

	public static function TiposEmpleadosSeleccionarSegunFiltro($Where) { 
		$data = self::DB()->select("EXEC TiposEmpleadosSeleccionarSegunFiltro ?", [$Where]); 
		return $data; 
	}

	public static function FacturacionServiciosPagosSeleccionarPorCuenta($idCuenta) { 
		$data = self::DB()->select("EXEC FacturacionServiciosPagosSeleccionarPorCuenta ?", [$idCuenta]); 
		return $data; 
	}

	public static function TiposTarifaCptAgregar($idTipoTarifa, $idProductoCpt, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposTarifaCptAgregar ?,?,?", [$idTipoTarifa, $idProductoCpt, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechaIngresoMedicoSinAlta($FechaIni, $FechaFin, $IdFuenteFinanciamiento, $SoloConsultaExterna) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechaIngresoMedicoSinAlta ?,?,?,?", [$FechaIni, $FechaFin, $IdFuenteFinanciamiento, $SoloConsultaExterna]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteSeleccionarPorId($idFactPaquete) { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteSeleccionarPorId ?", [$idFactPaquete]); 
		return $data; 
	}

	public static function FarmaciaActualizaTipoSalida($idProducto, $nuevoTipoSalida) { 
		$data = self::DB()->select("EXEC FarmaciaActualizaTipoSalida ?,?", [$idProducto, $nuevoTipoSalida]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarHospitalizadosEgresadosPorFechasSexoTipodx($TipoSexo, $TipoDx, $FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarHospitalizadosEgresadosPorFechasSexoTipodx ?,?,?,?", [$TipoSexo, $TipoDx, $FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function EmpleadosXidentificadorYCuentaAutorizaPendiente($lIdEmpleadoActual, $lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC EmpleadosXidentificadorYCuentaAutorizaPendiente ?,?", [$lIdEmpleadoActual, $lIdCuentaAtencion]); 
		return $data; 
	}

	public static function HistoriasClinicasUltimoGenerado() { 
		$data = self::DB()->select("EXEC HistoriasClinicasUltimoGenerado ", []); 
		return $data; 
	}

	public static function CQxEtapasModificar($IdCQxEtapas, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxEtapasModificar ?,?,?", [$IdCQxEtapas, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosModificar($MovNumero, $MovTipo, $IdProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdEstadoFacturacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$MovNumero, $MovTipo, $IdProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdEstadoFacturacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaSeleccionarDeConsultaExterna() { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaSeleccionarDeConsultaExterna ", []); 
		return $data; 
	}

	public static function CatalogoServiciosHospSeleccionarXidProducto($IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoServiciosHospSeleccionarXidProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionesHijoMadreAgregar($idAtencion, $idAtencionMadre, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesHijoMadreAgregar ?,?,?", [$idAtencion, $idAtencionMadre, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosEliminarPorIdTipoFinanciamiento($idOrden, $idTipoFinanciamiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosEliminarPorIdTipoFinanciamiento ?,?,?", [$idOrden, $idTipoFinanciamiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxProgramacionRolesAgregar($IdMedico, $IdRolesCQx, $IdProgramacionSala, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxProgramacionRolesAgregar ?,?,?,?,?,?,?,?,?", [$IdMedico, $IdRolesCQx, $IdProgramacionSala, $Fecha, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function atencionesSeleccionarSinTriaje($FechaIngreso1, $FechaIngreso2) { 
		$data = self::DB()->select("EXEC atencionesSeleccionarSinTriaje ?,?", [$FechaIngreso1, $FechaIngreso2]); 
		return $data; 
	}

	public static function EmpleadosLugarDeTrabajoSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC EmpleadosLugarDeTrabajoSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxObtenerTestAldrete($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerTestAldrete ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeccionXidSubGrupo($lIdSubGrupo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeccionXidSubGrupo ?", [$lIdSubGrupo]); 
		return $data; 
	}

	public static function CajaComprobantesPagoXidCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXidCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposEmpleadoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposEmpleadoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosActualizaCentroCostoXproductoXcentroCosto($IdProducto, $IdCentroCosto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosActualizaCentroCostoXproductoXcentroCosto ?,?", [$IdProducto, $IdCentroCosto]); 
		return $data; 
	}

	public static function TiposCitaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposCitaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function HisDetalleDiagnosticoListaIdsDiagnosticosPorIdCabecera($IdHisCabecera) { 
		$data = self::DB()->select("EXEC HisDetalleDiagnosticoListaIdsDiagnosticosPorIdCabecera ?", [$IdHisCabecera]); 
		return $data; 
	}

	public static function TiposTarifaCptActualizar($IdProducto) { 
		$data = self::DB()->select("EXEC TiposTarifaCptActualizar ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechaEgresoMedicoYtipofinanciamiento($FechaInicio, $FechaFin, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechaEgresoMedicoYtipofinanciamiento ?,?,?", [$FechaInicio, $FechaFin, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteModificar($idFactPaquete, $Codigo, $Descripcion, $idTipoFinanciamiento, $FechaCreacion, $idUsuario, $idEstado, $TipoPaquete, $esItemFarmacia, $CPT, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteModificar ?,?,?,?,?,?,?,?,?,?,?", [$idFactPaquete, $Codigo, $Descripcion, $idTipoFinanciamiento, $FechaCreacion, $idUsuario, $idEstado, $TipoPaquete, $esItemFarmacia, $CPT, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmaciaActualizaFechaDeVencimiento($fechaVencimientoNueva, $FechaVencimientoActual, $Lote, $IdProducto) { 
		$data = self::DB()->select("EXEC FarmaciaActualizaFechaDeVencimiento ?,?,?,?", [$fechaVencimientoNueva, $FechaVencimientoActual, $Lote, $IdProducto]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarEmergenciaEgresadosPorFechasSexoTipodx($TipoSexo, $FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarEmergenciaEgresadosPorFechasSexoTipodx ?,?,?", [$TipoSexo, $FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function EmpleadosXidentificadorYcodigoPlanilla($IdEmpleado, $CodigoPlanilla) { 
		$data = self::DB()->select("EXEC EmpleadosXidentificadorYcodigoPlanilla ?,?", [$IdEmpleado, $CodigoPlanilla]); 
		return $data; 
	}

	public static function HistoriasClinicasSeleccionarTodosFcreacion($anioCreacion) { 
		$data = self::DB()->select("EXEC HistoriasClinicasSeleccionarTodosFcreacion ?", [$anioCreacion]); 
		return $data; 
	}

	public static function CQxEtapasEliminar($IdCQxEtapas, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxEtapasEliminar ?,?", [$IdCQxEtapas, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesAgregar($IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaImagen, $idPersonaRecoge, $zonaRayosX, $PorcInformeRadiolog, $ResultadoFinal, $EsContraste, $EsContrasteIonico, $idDiagnostico, $EsDiagnosticoDefinitivo, $Eo_FUM, $Eo_Gestantes, $Eo_Partos, $Eo_EG, $Paciente, $IdTipoSexo, $FechaNacimiento, $HCrx, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaImagen, $idPersonaRecoge, $zonaRayosX, $PorcInformeRadiolog, $ResultadoFinal, $EsContraste, $EsContrasteIonico, $idDiagnostico, $EsDiagnosticoDefinitivo, $Eo_FUM, $Eo_Gestantes, $Eo_Partos, $Eo_EG, $Paciente, $IdTipoSexo, $FechaNacimiento, $HCrx, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosFiltraCuentaMovimientos($FechaInicio, $FechaFin, $idAlmacenOrigen, $ConSinNull) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosFiltraCuentaMovimientos ?,?,?,?", [$FechaInicio, $FechaFin, $idAlmacenOrigen, $ConSinNull]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaModificar($Descripcion, $IdTipoNumeracion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaModificar ?,?,?", [$Descripcion, $IdTipoNumeracion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CatalogoServiciosHospEliminarXidProducto($IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoServiciosHospEliminarXidProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function TiposSignosVitalesEliminar($IdSignosVitales, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSignosVitalesEliminar ?,?", [$IdSignosVitales, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosEliminar($idOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosEliminar ?,?", [$idOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PerinatalModificarOrdenServicio($idLista, $idAtencion, $IdOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalModificarOrdenServicio ?,?,?,?", [$idLista, $idAtencion, $IdOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_TEMPORALSeleccionarPorId($Codigo1) { 
		$data = self::DB()->select("EXEC HIS_TEMPORALSeleccionarPorId ?", [$Codigo1]); 
		return $data; 
	}

	public static function ImagMovimientoSeleccionarIdOrden($idOrden) { 
		$data = self::DB()->select("EXEC ImagMovimientoSeleccionarIdOrden ?", [$idOrden]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaMovimientosPorDia($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaMovimientosPorDia ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicioMAR($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicioMAR ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxObtenerChequeoEnfermeriaPreOperatoria3($IdOrdeOperatoria, $IdPs) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerChequeoEnfermeriaPreOperatoria3 ?,?", [$IdOrdeOperatoria, $IdPs]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosModificar($IdCentroCosto, $IdPartida, $IdSubGrupoFarmacologico, $IdGrupoFarmacologico, $NombreComercial, $Nombre, $Codigo, $IdProducto, $IdUsuarioAuditoria, $PrecioCompra, $PrecioDistribucion, $PrecioDonacion, $PrecioUltCompra, $idTipoSalidaBienInsumo, $StockMinimo, $TipoProducto, $Denominacion, $Concentracion, $Presentacion, $FormaFarmaceutica, $MaterialEnvase, $PresentacionEnvase, $Fabricante, $IdPaisOrigen, $Petitorio, $TipoProductoSismed) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdCentroCosto, $IdPartida, $IdSubGrupoFarmacologico, $IdGrupoFarmacologico, $NombreComercial, $Nombre, $Codigo, $IdProducto, $IdUsuarioAuditoria, $PrecioCompra, $PrecioDistribucion, $PrecioDonacion, $PrecioUltCompra, $idTipoSalidaBienInsumo, $StockMinimo, $TipoProducto, $Denominacion, $Concentracion, $Presentacion, $FormaFarmaceutica, $MaterialEnvase, $PresentacionEnvase, $Fabricante, $IdPaisOrigen, $Petitorio, $TipoProductoSismed]); 
		return $data; 
	}

	public static function CajaComprobantesAnularComprobanteYOrdenServicio($IdComprobantePago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesAnularComprobanteYOrdenServicio ?,?", [$IdComprobantePago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposEmpleadosSeleccionarSiSeProgramaPorId($IdTipoEmpleado) { 
		$data = self::DB()->select("EXEC TiposEmpleadosSeleccionarSiSeProgramaPorId ?", [$IdTipoEmpleado]); 
		return $data; 
	}

	public static function FactCatalogoServiciosActualizaCentroCostoXproducto($IdCentroCosto, $IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosActualizaCentroCostoXproducto ?,?", [$IdCentroCosto, $IdProducto]); 
		return $data; 
	}

	public static function TiposCitaSeleccionarPorId($IdTipoCita) { 
		$data = self::DB()->select("EXEC TiposCitaSeleccionarPorId ?", [$IdTipoCita]); 
		return $data; 
	}

	public static function FarmaciaParteDiario($FechaInicio, $FechaFin, $idCaja, $idTurno, $idCajero) { 
		$data = self::DB()->select("EXEC FarmaciaParteDiario ?,?,?,?,?", [$FechaInicio, $FechaFin, $idCaja, $idTurno, $idCajero]); 
		return $data; 
	}

	public static function TiposSignosVitalesListarPA($IdTriajeEmergencia) { 
		$data = self::DB()->select("EXEC TiposSignosVitalesListarPA ?", [$IdTriajeEmergencia]); 
		return $data; 
	}

	public static function HGJ_SP_REPORTE_CONSUMO_PACIENTE_PERFIL($IdPaciente, $FechaInicio, $FechaFin, $IdCuenta, $idFactPaquete) { 
		$data = self::DB()->select("EXEC HGJ_SP_REPORTE_CONSUMO_PACIENTE_PERFIL ?,?,?,?,?", [$IdPaciente, $FechaInicio, $FechaFin, $IdCuenta, $idFactPaquete]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechaEgresoMedicoYfuenteFinanciamiento($FechaInicio, $FechaFin, $idFuenteFinanciamiento) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechaEgresoMedicoYfuenteFinanciamiento ?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteEliminarXidFactPaquete($IdFactPaquete) { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteEliminarXidFactPaquete ?", [$IdFactPaquete]); 
		return $data; 
	}

	public static function FarmSaldoMensualDetalladoSeleccionarPorSAldoFecha($SaldoFecha) { 
		$data = self::DB()->select("EXEC FarmSaldoMensualDetalladoSeleccionarPorSAldoFecha ?", [$SaldoFecha]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarComplicaciones($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarComplicaciones ?", [$IdAtencion]); 
		return $data; 
	}

	public static function CajaNroDocumentoXidCajaTipoComprobante($IdCaja, $IdTipoComprobante) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoXidCajaTipoComprobante ?,?", [$IdCaja, $IdTipoComprobante]); 
		return $data; 
	}

	public static function HistoriasClinicasSeleccionarTodos() { 
		$data = self::DB()->select("EXEC HistoriasClinicasSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarPorIdCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarPorIdCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ImagMovimientoIngresosEliminar($IdMovimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoIngresosEliminar ?,?", [$IdMovimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosExoneracionesEnBoletaTodos() { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosExoneracionesEnBoletaTodos ", []); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaEliminar($IdTipoNumeracion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaEliminar ?,?", [$IdTipoNumeracion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CatalogoServicioSeleccionarPorIdYtipoFinanciamiento($idProducto, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC CatalogoServicioSeleccionarPorIdYtipoFinanciamiento ?,?", [$idProducto, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function TiposSignosVitalesAgregar($Descripcion, $Abreviatura, $Tipo, $FormatoMask, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSignosVitalesAgregar ?,?,?,?,?,?,?,?,?", [$Descripcion, $Abreviatura, $Tipo, $FormatoMask, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosConsultarXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEMod($IdOrdenOperatoria, $IdDiagnostico, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEMod ?,?,?,?,?", [$IdOrdenOperatoria, $IdDiagnostico, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_TEMPORALModificar($Codigo1, $Codigo2, $Codigo3, $Codigo4, $Codigo5, $Codigo6, $LabConf1, $LabConf2, $LabConf3, $LabConf4, $LabConf5, $LabConf6, $Diagnost1, $Diagnost2, $Diagnost3, $Diagnost4, $Diagnost5, $Diagnost6, $Edad, $TipoEdad, $Establecimiento, $Servicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TEMPORALModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Codigo1, $Codigo2, $Codigo3, $Codigo4, $Codigo5, $Codigo6, $LabConf1, $LabConf2, $LabConf3, $LabConf4, $LabConf5, $LabConf6, $Diagnost1, $Diagnost2, $Diagnost3, $Diagnost4, $Diagnost5, $Diagnost6, $Edad, $TipoEdad, $Establecimiento, $Servicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicio($lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarEmergPorCuentaPorHistoriaPorApellidosPorServicio ?", [$lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxObtenerChequeoEnfermeriaPreOperatoria($IdOrdeOperatoria, $IdPs) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerChequeoEnfermeriaPreOperatoria ?,?", [$IdOrdeOperatoria, $IdPs]); 
		return $data; 
	}

	public static function ExportaPreciosSismedFecha($idProducto) { 
		$data = self::DB()->select("EXEC ExportaPreciosSismedFecha ?", [$idProducto]); 
		return $data; 
	}

	public static function CajaComprobantesAnularComprobanteYOrdenBienInsumo($IdComprobantePago, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesAnularComprobanteYOrdenBienInsumo ?,?", [$IdComprobantePago, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposEdadXcodigo($codigo) { 
		$data = self::DB()->select("EXEC TiposEdadXcodigo ?", [$codigo]); 
		return $data; 
	}

	public static function FactCatalogoServiciosActualizaCentroCostoXcentroCosto($IdCentroCosto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosActualizaCentroCostoXcentroCosto ?", [$IdCentroCosto]); 
		return $data; 
	}

	public static function TiposCitaModificar($Descripcion, $IdTipoCita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCitaModificar ?,?,?", [$Descripcion, $IdTipoCita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioPagosXidComprobantePagoConexion($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosXidComprobantePagoConexion ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function TiposSignosVitalesListar($IdTriajeEmergencia) { 
		$data = self::DB()->select("EXEC TiposSignosVitalesListar ?", [$IdTriajeEmergencia]); 
		return $data; 
	}

	public static function HGJ_SP_ATENCIONES_FARMACIA_PORIDPACIENTE($IdPaciente) { 
		$data = self::DB()->select("EXEC HGJ_SP_ATENCIONES_FARMACIA_PORIDPACIENTE ?", [$IdPaciente]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorFechaEgresoMedico($FechaInicio, $FechaFin, $IdFuenteFinanciamiento, $SoloConsultaExterna) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorFechaEgresoMedico ?,?,?,?", [$FechaInicio, $FechaFin, $IdFuenteFinanciamiento, $SoloConsultaExterna]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteEliminar($idFactPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteEliminar ?,?", [$idFactPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ArchiveroServicioModificar($IdServicio, $IdEmpleado, $IdArchivero, $EsConsultorioAsignado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ArchiveroServicioModificar ?,?,?,?,?", [$IdServicio, $IdEmpleado, $IdArchivero, $EsConsultorioAsignado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosSeleccionarCEatendidosPorFechasSexoTipodx($TipoSexo, $TipoDx, $FechaEgrIni, $FechaEgrFin) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosSeleccionarCEatendidosPorFechasSexoTipodx ?,?,?,?", [$TipoSexo, $TipoDx, $FechaEgrIni, $FechaEgrFin]); 
		return $data; 
	}

	public static function CajaNroDocumentoSeleccionarPorIdCajaYTipoComprobante($tipoComprobante, $lIdCaja) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoSeleccionarPorIdCajaYTipoComprobante ?,?", [$tipoComprobante, $lIdCaja]); 
		return $data; 
	}

	public static function HistoriasClinicasSeleccionarPorTipo($IdtipoHistoria, $OrdenFiltro, $TipoFechaNacimiento) { 
		$data = self::DB()->select("EXEC HistoriasClinicasSeleccionarPorTipo ?,?,?", [$IdtipoHistoria, $OrdenFiltro, $TipoFechaNacimiento]); 
		return $data; 
	}

	public static function RecetaDosisSelecionarTodos() { 
		$data = self::DB()->select("EXEC RecetaDosisSelecionarTodos ", []); 
		return $data; 
	}

	public static function ImagMovimientoIngresosAgregar($IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoIngresosAgregar ?,?,?,?", [$IdMovimiento, $NroDocumento, $IdPersonaRecepciona, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosExoneracionesEnBoleta($IdComprobantePago) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosExoneracionesEnBoleta ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function TiposNumeracionHistoriaAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposNumeracionHistoriaAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarTipoConsulta($IdEspecialidad) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarTipoConsulta ?", [$IdEspecialidad]); 
		return $data; 
	}

	public static function TiposSignosVitalesSeleccionarPorId($IdSignosVitales) { 
		$data = self::DB()->select("EXEC TiposSignosVitalesSeleccionarPorId ?", [$IdSignosVitales]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosConsultarXIdOrdenIdProducto($IdOrden, $IdProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosConsultarX@IdOrdenIdProducto ?,?", [$IdOrden, $IdProducto]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEEliminar($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEEliminar ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function HIS_TEMPORALEliminar() { 
		$data = self::DB()->select("EXEC HIS_TEMPORALEliminar ", []); 
		return $data; 
	}

	public static function ESTABLECIMIENTOSListaEstablecimientosMR() { 
		$data = self::DB()->select("EXEC ESTABLECIMIENTOSListaEstablecimientosMR ", []); 
		return $data; 
	}

	public static function AtencionesSeleccionarEmergenciaPorFechasDeEgresoMedico($ldFechaEgresoIni, $ldFechaEgresoFin, $lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarEmergenciaPorFechasDeEgresoMedico ?,?,?", [$ldFechaEgresoIni, $ldFechaEgresoFin, $lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxObtenerChequeoCirujanoRep($IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerChequeoCirujanoRep ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarXDescripYcodigo($lcCodigo, $lcDescripcion) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarXDescripYcodigo ?,?", [$lcCodigo, $lcDescripcion]); 
		return $data; 
	}

	public static function CajaComprobantePagoUltimaBoletaDelAnio($fecha) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoUltimaBoletaDelAnio ?", [$fecha]); 
		return $data; 
	}

	public static function TiposEdadSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposEdadSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosActualiIaridOpcsPorCodigo($IdOpcs, $Codigo) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosActualiIaridOpcsPorCodigo ?,?", [$IdOpcs, $Codigo]); 
		return $data; 
	}

	public static function TiposCitaEliminar($IdTipoCita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposCitaEliminar ?,?", [$IdTipoCita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioPagosXcuentaYconexion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosXcuentaYconexion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function HIS_CodigosActividadesSeleccionarPorId($IdHisCodActvidad) { 
		$data = self::DB()->select("EXEC HIS_CodigosActividadesSeleccionarPorId ?", [$IdHisCodActvidad]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorAnioDeEgresoMedico($Anio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorAnioDeEgresoMedico ?", [$Anio]); 
		return $data; 
	}

	public static function FactCatalogoPaqueteAgregar($Codigo, $Descripcion, $idTipoFinanciamiento, $FechaCreacion, $idUsuario, $idEstado, $TipoPaquete, $esItemFarmacia, $CPT, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoPaqueteAgregar ?,?,?,?,?,?,?,?,?,?", [$Codigo, $Descripcion, $idTipoFinanciamiento, $FechaCreacion, $idUsuario, $idEstado, $TipoPaquete, $esItemFarmacia, $CPT, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiCitasPorDia($fechaCita, $idSala) { 
		$data = self::DB()->select("EXEC SiCitasPorDia ?,?", [$fechaCita, $idSala]); 
		return $data; 
	}

	public static function farmSaldoSoloFarmaciasSismed($IdProducto) { 
		$data = self::DB()->select("EXEC farmSaldoSoloFarmaciasSismed ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosParaSip2000($lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosParaSip2000 ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function HistoriasClinicasSeleccionarPorId($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC HistoriasClinicasSeleccionarPorId ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function FactClasificacionBienesInsumosModificar($Descripcion, $IdClasificacionBienInsumo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactClasificacionBienesInsumosModificar ?,?,?", [$Descripcion, $IdClasificacionBienInsumo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesXidOrden($IdOrden) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesXidOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function FacturacionBienesFinanciamientosEliminarPorIdTipoFinanciamiento($MovNumero, $MovTipo, $IdTipoFinanciamiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionBienesFinanciamientosEliminarPorIdTipoFinanciamiento ?,?,?,?", [$MovNumero, $MovTipo, $IdTipoFinanciamiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProControlConfigGrafico($IdPrograma, $EsGraficoX) { 
		$data = self::DB()->select("EXEC ProControlConfigGrafico ?,?", [$IdPrograma, $EsGraficoX]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSeleccionarPorIdYtipoFinanciamiento($idProducto, $IdTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSeleccionarPorIdYtipoFinanciamiento ?,?", [$idProducto, $IdTipoFinanciamiento]); 
		return $data; 
	}

	public static function TiposSignosVitalesModificar($IdSignosVitales, $Descripcion, $Abreviatura, $Tipo, $FormatoMask, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposSignosVitalesModificar ?,?,?,?,?,?,?,?,?,?", [$IdSignosVitales, $Descripcion, $Abreviatura, $Tipo, $FormatoMask, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosAgregar_x($idOrden, $idProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosAgregar_x ?,?,?,?,?,?,?,?,?,?", [$idOrden, $idProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaCIEAgregar($IdOrdenOperatoria, $IdDiagnostico, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaCIEAgregar ?,?,?,?,?", [$IdOrdenOperatoria, $IdDiagnostico, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_TipoEdadSeleccionarPorId($IdHisTipoEdad) { 
		$data = self::DB()->select("EXEC HIS_TipoEdadSeleccionarPorId ?", [$IdHisTipoEdad]); 
		return $data; 
	}

	public static function EPS_CPTfijosSolesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EPS_CPTfijosSolesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosXidProducto($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosXidProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicioMAR($lcFiltro, $lcParametro289) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicioMAR ?,?", [$lcFiltro, $lcParametro289]); 
		return $data; 
	}

	public static function pa_CQxObtenerChequeoCirujano($IdProgramacion) { 
		$data = self::DB()->select("EXEC pa_CQxObtenerChequeoCirujano ?", [$IdProgramacion]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarXcodigo($lcCodigo) { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarXcodigo ?", [$lcCodigo]); 
		return $data; 
	}

	public static function AveriguaConsumosDeHospitalizacion($IdProducto, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC AveriguaConsumosDeHospitalizacion ?,?,?", [$IdProducto, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function TiposEdadSeleccionarPorId($IdTipoEdad) { 
		$data = self::DB()->select("EXEC TiposEdadSeleccionarPorId ?", [$IdTipoEdad]); 
		return $data; 
	}

	public static function ImagenesDevuelveAlertaDeCantidades() { 
		$data = self::DB()->select("EXEC ImagenesDevuelveAlertaDeCantidades ", []); 
		return $data; 
	}

	public static function ServiciosSeleccionarPorFiltro($Filtro, $OrdenadoPor) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarPorFiltro ?,?", [$Filtro, $OrdenadoPor]); 
		return $data; 
	}

	public static function FacturacionServicioPagosSeleccionarXidProducto($IdProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosSeleccionarXidProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function HIS_CodigosActividadesSeleccionarPorCodigoDescripcion($CodigoActividad, $Descripcion) { 
		$data = self::DB()->select("EXEC HIS_CodigosActividadesSeleccionarPorCodigoDescripcion ?,?", [$CodigoActividad, $Descripcion]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorAnioDeEgresoAdministrativo($Anio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorAnioDeEgresoAdministrativo ?", [$Anio]); 
		return $data; 
	}

	public static function EtniaHISseleccionarTodos() { 
		$data = self::DB()->select("EXEC EtniaHISseleccionarTodos ", []); 
		return $data; 
	}

	public static function FarmSaldoMensualSeleccionarUltimoSaldoPorIdproductoXmes($IdProducto, $IdAlmacen, $FechaMov) { 
		$data = self::DB()->select("EXEC FarmSaldoMensualSeleccionarUltimoSaldoPorIdproductoXmes ?,?,?", [$IdProducto, $IdAlmacen, $FechaMov]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosModificarTodosCampos($IdSubclasificacionDx, $IdClasificacionDx, $IdDiagnostico, $IdAtencionDiagnostico, $IdAtencion, $labConfHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosModificarTodosCampos ?,?,?,?,?,?,?", [$IdSubclasificacionDx, $IdClasificacionDx, $IdDiagnostico, $IdAtencionDiagnostico, $IdAtencion, $labConfHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaNroDocumentoSeleccionarPorId($IdTipoComprobante, $IdCaja) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoSeleccionarPorId ?,?", [$IdTipoComprobante, $IdCaja]); 
		return $data; 
	}

	public static function HistoriasClinicasSeleccionarPorFechaCreacion($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC HistoriasClinicasSeleccionarPorFechaCreacion ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FactClasificacionBienesInsumosEliminar($IdClasificacionBienInsumo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactClasificacionBienesInsumosEliminar ?,?", [$IdClasificacionBienInsumo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesSeleccionarPorIdOrden($IdOrden) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesSeleccionarPorIdOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarXidOrden($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarXidOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function ProControlConfigDatoSeleccionarPorIdPrograma($IdPrograma) { 
		$data = self::DB()->select("EXEC ProControlConfigDatoSeleccionarPorIdPrograma ?", [$IdPrograma]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionPtosXcuenta($idCuenta) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionPtosXcuenta ?", [$idCuenta]); 
		return $data; 
	}

	public static function HIS_DxOmitidosAgregar($CODVALIDACION, $IdLote, $DiaAtencion, $NroPagina, $Codigo1, $LabConf1, $Diagnost1, $Codigo2, $LabConf2, $Diagnost2, $Codigo3, $LabConf3, $Diagnost3, $Codigo4, $LabConf4, $Diagnost4, $Codigo5, $LabConf5, $Diagnost5, $Codigo6, $LabConf6, $Diagnost6, $Edad, $TipoEdad, $Sexo, $Peso, $FichaFam, $Establecimiento, $Servicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_DxOmitidosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$CODVALIDACION, $IdLote, $DiaAtencion, $NroPagina, $Codigo1, $LabConf1, $Diagnost1, $Codigo2, $LabConf2, $Diagnost2, $Codigo3, $LabConf3, $Diagnost3, $Codigo4, $LabConf4, $Diagnost4, $Codigo5, $LabConf5, $Diagnost5, $Codigo6, $LabConf6, $Diagnost6, $Edad, $TipoEdad, $Sexo, $Peso, $FichaFam, $Establecimiento, $Servicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosAgregar($idOrden, $idProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosAgregar ?,?,?,?,?,?,?,?,?,?", [$idOrden, $idProducto, $IdTipoFinanciamiento, $IdFuenteFinanciamiento, $CantidadFinanciada, $PrecioFinanciado, $TotalFinanciado, $FechaAutoriza, $IdUsuarioAutoriza, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaAgregar($IdPaciente, $IdUsuarioAuditoria, $nroOP) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaAgregar ?,?,?", [$IdPaciente, $IdUsuarioAuditoria, $nroOP]); 
		return $data; 
	}

	public static function HIS_TipoEdadModificar($IdHisTipoEdad, $CodigoEdad, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TipoEdadModificar ?,?,?,?", [$IdHisTipoEdad, $CodigoEdad, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosSeleccionarXidProducto($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosSeleccionarXidProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicio($lcFiltro, $lcParametro289) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospPorCuentaPorHistoriaPorApellidosPorServicio ?,?", [$lcFiltro, $lcParametro289]); 
		return $data; 
	}

	public static function pa_CQxMonitoreoInvasivoModificar($IdProgramacionSala, $idMonitoreoInvasivo, $valor, $idusuario, $estacion) { 
		$data = self::DB()->select("EXEC pa_CQxMonitoreoInvasivoModificar ?,?,?,?,?", [$IdProgramacionSala, $idMonitoreoInvasivo, $valor, $idusuario, $estacion]); 
		return $data; 
	}

	public static function FactCatalogoBienesInsumosSeleccionarTodo() { 
		$data = self::DB()->select("EXEC FactCatalogoBienesInsumosSeleccionarTodo ", []); 
		return $data; 
	}

	public static function AveriguaConsumosDeEmergencia($IdProducto, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC AveriguaConsumosDeEmergencia ?,?,?", [$IdProducto, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function TiposEdadModificar($Descripcion, $Codigo, $IdTipoEdad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposEdadModificar ?,?,?,?", [$Descripcion, $Codigo, $IdTipoEdad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosSeleccionarTiposConsultaInterconsulta() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarTiposConsultaInterconsulta ", []); 
		return $data; 
	}

	public static function ServiciosSeleccionarPorTipoV2debb($idTipoServicio, $Filtro) { 
		$data = self::DB()->select("EXEC ServiciosSeleccionarPorTipoV2debb ?,?", [$idTipoServicio, $Filtro]); 
		return $data; 
	}

	public static function FacturacionServicioPagosSeleccionarPorIdOrdenIdProducto($idOrden, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosSeleccionarPorIdOrdenIdProducto ?,?", [$idOrden, $idProducto]); 
		return $data; 
	}

	public static function HIS_CodigosActividadesObtenerListaCodigosActividades($ml_CodigoTipoActividad) { 
		$data = self::DB()->select("EXEC HIS_CodigosActividadesObtenerListaCodigosActividades ?", [$ml_CodigoTipoActividad]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPacExtPorFechas($ldFechaIni, $ldFechaFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPacExtPorFechas ?,?", [$ldFechaIni, $ldFechaFin]); 
		return $data; 
	}

	public static function FactClasificacionServiciosModificar($Descripcion, $IdClasificacionServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactClasificacionServiciosModificar ?,?,?", [$Descripcion, $IdClasificacionServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmSaldoMensualSeleccionarUltimoSaldoPorIdproducto($IdProducto, $IdAlmacen, $FechaMov) { 
		$data = self::DB()->select("EXEC FarmSaldoMensualSeleccionarUltimoSaldoPorIdproducto ?,?,?", [$IdProducto, $IdAlmacen, $FechaMov]); 
		return $data; 
	}

	public static function AtencionesDiagnosticosModificar($IdSubclasificacionDx, $IdClasificacionDx, $IdDiagnostico, $IdAtencionDiagnostico, $IdAtencion, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtencionesDiagnosticosModificar ?,?,?,?,?,?,?,?", [$IdSubclasificacionDx, $IdClasificacionDx, $IdDiagnostico, $IdAtencionDiagnostico, $IdAtencion, $grupoHIS, $subGrupoHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasClinicasEliminar($NroHistoriaClinica, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HistoriasClinicasEliminar ?,?", [$NroHistoriaClinica, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactClasificacionBienesInsumosAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactClasificacionBienesInsumosAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoImagenesSeleccionarPorIdComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesSeleccionarPorIdComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionfarmMovimientoVentasConsultarXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function FactPuntosCargaSeleccionarPorId($IdPuntoCarga) { 
		$data = self::DB()->select("EXEC FactPuntosCargaSeleccionarPorId ?", [$IdPuntoCarga]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionXidCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionXidCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function TiposGradoInstruccionXidGradoInstruccion($IdGradoInstruccion) { 
		$data = self::DB()->select("EXEC TiposGradoInstruccionXidGradoInstruccion ?", [$IdGradoInstruccion]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosActualizaIdEstadoFacturacion($lnNuevoIdEstadoFacturacion, $lnIdOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosActualizaIdEstadoFacturacion ?,?", [$lnNuevoIdEstadoFacturacion, $lnIdOrden]); 
		return $data; 
	}

	public static function CQxProgramacionSalaEliminar($IdProgramacionSala, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaEliminar ?,?", [$IdProgramacionSala, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_TipoEdadEliminar($IdHisTipoEdad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TipoEdadEliminar ?,?", [$IdHisTipoEdad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosOrdenasXcpt() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosOrdenasXcpt ", []); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospitalizadosPorFechasDeEgresoMedico($ldFechaEgresoIni, $ldFechaEgresoFin, $lcFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospitalizadosPorFechasDeEgresoMedico ?,?,?", [$ldFechaEgresoIni, $ldFechaEgresoFin, $lcFiltro]); 
		return $data; 
	}

	public static function pa_CQxMonitoreoInvasivoListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxMonitoreoInvasivoListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function ConstanciasSeleccionaMedico($IdMedico) { 
		$data = self::DB()->select("EXEC ConstanciasSeleccionaMedico ?", [$IdMedico]); 
		return $data; 
	}

	public static function AveriguaConsumosDeConsultoriosExternos($IdProducto, $FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC AveriguaConsumosDeConsultoriosExternos ?,?,?", [$IdProducto, $FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function TiposEdadEliminar($IdTipoEdad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposEdadEliminar ?,?", [$IdTipoEdad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ParametrosSeleccionarTiposConsulta() { 
		$data = self::DB()->select("EXEC ParametrosSeleccionarTiposConsulta ", []); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_ConsultoriosSeleccionarPorId($PeriodoReporte) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_ConsultoriosSeleccionarPorId ?", [$PeriodoReporte]); 
		return $data; 
	}

	public static function FacturacionServicioPagosSeleccionarPorId($idOrdenPago) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosSeleccionarPorId ?", [$idOrdenPago]); 
		return $data; 
	}

	public static function HIS_CodigosActividadesModificar($IdHisCodActvidad, $IdTipoAtencion, $CodigoActividad, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_CodigosActividadesModificar ?,?,?,?,?", [$IdHisCodActvidad, $IdTipoAtencion, $CodigoActividad, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospitalizadosPorAnioDeIngreso($Anio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospitalizadosPorAnioDeIngreso ?", [$Anio]); 
		return $data; 
	}

	public static function FactClasificacionServiciosEliminar($IdClasificacionServicio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactClasificacionServiciosEliminar ?,?", [$IdClasificacionServicio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmSaldoMensualFiltrarFechaYalmacen($FechaHistoricoXmes, $IdAlmacen) { 
		$data = self::DB()->select("EXEC farmSaldoMensualFiltrarFechaYalmacen ?,?", [$FechaHistoricoXmes, $IdAlmacen]); 
		return $data; 
	}

	public static function ActualizaIdPacienteEnTodasLasTablasSegunNroCuenta($IdPacienteNew, $IdCuentaAtencion, $IdAtencion, $IdCama) { 
		$data = self::DB()->select("EXEC ActualizaIdPacienteEnTodasLasTablasSegunNroCuenta ?,?,?,?", [$IdPacienteNew, $IdCuentaAtencion, $IdAtencion, $IdCama]); 
		return $data; 
	}

	public static function CajaNroDocumentoEliminarXiIdCaja($IdCaja) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoEliminarXiIdCaja ?", [$IdCaja]); 
		return $data; 
	}

	public static function HistoriasClinicasAgregarPorIdPaciente($IdPaciente, $NroHistoriaClinica, $FechaCreacion, $IdTipoNumeracion, $IdEstadoHistoria, $IdTipoHistoria, $HistoriaSistemaAnterior) { 
		$data = self::DB()->select("EXEC HistoriasClinicasAgregarPorIdPaciente ?,?,?,?,?,?,?", [$IdPaciente, $NroHistoriaClinica, $FechaCreacion, $IdTipoNumeracion, $IdEstadoHistoria, $IdTipoHistoria, $HistoriaSistemaAnterior]); 
		return $data; 
	}

	public static function LabMotivoSalidasSeleccionarTodos() { 
		$data = self::DB()->select("EXEC LabMotivoSalidasSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagMovimientoImagenesSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoImagenesSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function farmPreVentaSeleccionarPorId($idPreventa) { 
		$data = self::DB()->select("EXEC farmPreVentaSeleccionarPorId ?", [$idPreventa]); 
		return $data; 
	}

	public static function FacturacionServicioDespachoActualizaLAB($idOrden, $IdProducto, $labConfHIS) { 
		$data = self::DB()->select("EXEC FacturacionServicioDespachoActualizaLAB ?,?,?", [$idOrden, $IdProducto, $labConfHIS]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionSeleccionarPorRangoCuentas($IdCuentaAnterior, $IdCuentaAtencionSiguiente) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionSeleccionarPorRangoCuentas ?,?", [$IdCuentaAnterior, $IdCuentaAtencionSiguiente]); 
		return $data; 
	}

	public static function TiposGradoInstruccionTodos() { 
		$data = self::DB()->select("EXEC TiposGradoInstruccionTodos ", []); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosActualizaIdEstadoFact($idOrden, $idEstadoFacturacion) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosActualizaIdEstadoFact ?,?", [$idOrden, $idEstadoFacturacion]); 
		return $data; 
	}

	public static function CQxProgramacionSalaAgregar($Fecha, $HoraIngreso, $HoraSalida, $IdOrdenOperatoriaMQ, $IdPaciente, $IdServicio, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaAgregar ?,?,?,?,?,?,?,?,?", [$Fecha, $HoraIngreso, $HoraSalida, $IdOrdenOperatoriaMQ, $IdPaciente, $IdServicio, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_TipoEdadAgregar($CodigoEdad, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TipoEdadAgregar ?,?,?", [$CodigoEdad, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosEliminaXidPuntoCarga($idPuntoCarga) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosEliminaXidPuntoCarga ?", [$idPuntoCarga]); 
		return $data; 
	}

	public static function AtencionesNacimientosSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC AtencionesNacimientosSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function pa_CQxCondicionIngresoURPADetListar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxCondicionIngresoURPADetListar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosFiltrarDonacionesXcodigo($lcCodigo) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosFiltrarDonacionesXcodigo ?", [$lcCodigo]); 
		return $data; 
	}

	public static function AtenInteListarRespuestasPorPacienteYGrupo($IdPaciente, $IdAtenInteGrupo) { 
		$data = self::DB()->select("EXEC AtenInteListarRespuestasPorPacienteYGrupo ?,?", [$IdPaciente, $IdAtenInteGrupo]); 
		return $data; 
	}

	public static function TiposEdadAgregar($Descripcion, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposEdadAgregar ?,?,?", [$Descripcion, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesXnroHistoriaTipoNumeracion($lnNroHistoriaClinica, $lnIdTipoNumeracion) { 
		$data = self::DB()->select("EXEC PacientesXnroHistoriaTipoNumeracion ?,?", [$lnNroHistoriaClinica, $lnIdTipoNumeracion]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_ConsultoriosModificar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecAtencion, $HoraAtencion, $Actividad, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $FecEmisionCitas, $Primeriagnostico, $PtimerTipoDiagnostico, $SegundoDiagnostico, $SegundoTipoDiagnostico, $TercerDiagnostico, $TercerTipoDiagnostico, $ResultadoAtencionAmbulatoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_ConsultoriosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecAtencion, $HoraAtencion, $Actividad, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $FecEmisionCitas, $Primeriagnostico, $PtimerTipoDiagnostico, $SegundoDiagnostico, $SegundoTipoDiagnostico, $TercerDiagnostico, $TercerTipoDiagnostico, $ResultadoAtencionAmbulatoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioPagosPorIdCuentaIdProducto($IdCuentaAtencion, $idProducto) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosPorIdCuentaIdProducto ?,?", [$IdCuentaAtencion, $idProducto]); 
		return $data; 
	}

	public static function HIS_CodigosActividadesEliminar($IdHisCodActvidad, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_CodigosActividadesEliminar ?,?", [$IdHisCodActvidad, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospEmergPorFechasEgresoMedico($ldFechaEgresoIni, $ldFechaEgresoFin, $lcOrdenFiltro) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospEmergPorFechasEgresoMedico ?,?,?", [$ldFechaEgresoIni, $ldFechaEgresoFin, $lcOrdenFiltro]); 
		return $data; 
	}

	public static function EstanciaHospitalariaModificar($IdFacturacionServicio, $IdMedicoOrdena, $IdCuentaAtencion, $DiasEstancia, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $IdEstanciaHospitalaria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstanciaHospitalariaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdFacturacionServicio, $IdMedicoOrdena, $IdCuentaAtencion, $DiasEstancia, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $IdEstanciaHospitalaria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmSaldoFarmAlmacenSeleccionarPorIdProducto($IdProducto) { 
		$data = self::DB()->select("EXEC FarmSaldoFarmAlmacenSeleccionarPorIdProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function ActualizaIdPacienteEnTodasLasTablas($IdPacienteEncontradoConHC, $IdPacienteActualConHCoTemp) { 
		$data = self::DB()->select("EXEC ActualizaIdPacienteEnTodasLasTablas ?,?", [$IdPacienteEncontradoConHC, $IdPacienteActualConHCoTemp]); 
		return $data; 
	}

	public static function CajaNroDocumentoEliminarXidCaja($lIdCaja) { 
		$data = self::DB()->select("EXEC CajaNroDocumentoEliminarXidCaja ?", [$lIdCaja]); 
		return $data; 
	}

	public static function HistoriasClinicasAgregar_x($IdTipoNumeracionAnterior, $NroHistoriaClinicaAnterior, $IdTipoNumeracion, $NroHistoriaClinica, $FechaCreacion, $FechaPasoAPasivo, $IdTipoHistoria, $IdEstadoHistoria, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HistoriasClinicasAgregar_x ?,?,?,?,?,?,?,?,?,?", [$IdTipoNumeracionAnterior, $NroHistoriaClinicaAnterior, $IdTipoNumeracion, $NroHistoriaClinica, $FechaCreacion, $FechaPasoAPasivo, $IdTipoHistoria, $IdEstadoHistoria, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactClasificacionServiciosAgregar($Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactClasificacionServiciosAgregar ?,?", [$Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioXidOrden($IdOrden) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioXidOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function farmMovimientoVentasSeleccionarPorIdComprobantePago($idComprobantePago) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasSeleccionarPorIdComprobantePago ?", [$idComprobantePago]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionSeleccionarPorId($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionSeleccionarPorId ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function TiposGradoInstruccionSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TiposGradoInstruccionSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraSeleccionarPorProgramacion($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraSeleccionarPorProgramacion ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function CQxProgramacionSalaSeleccionarPorId($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaSeleccionarPorId ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function HIS_TipoAtencionSeleccionarPorId($IdHisTipoAtencion) { 
		$data = self::DB()->select("EXEC HIS_TipoAtencionSeleccionarPorId ?", [$IdHisTipoAtencion]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosEliminarPorIdPuntoCargaIdProducto($IdPuntoCarga, $IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosEliminarPorIdPuntoCargaIdProducto ?,?", [$IdPuntoCarga, $IdProducto]); 
		return $data; 
	}

	public static function AbreTablaFox($TablaDBF, $Filtro, $Order) { 
		$data = self::DB()->select("EXEC AbreTablaFox ?,?,?", [$TablaDBF, $Filtro, $Order]); 
		return $data; 
	}

	public static function pa_CQxCondicionIngresoURPADetEliminar($IdProgramacionSala) { 
		$data = self::DB()->select("EXEC pa_CQxCondicionIngresoURPADetEliminar ?", [$IdProgramacionSala]); 
		return $data; 
	}

	public static function CatalogoBienesSeleccionarPorIdProducto($IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoBienesSeleccionarPorIdProducto ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtenIntePlanItemElaboradoSeleccionarPorId($IdAtenInteItemPlan) { 
		$data = self::DB()->select("EXEC AtenIntePlanItemElaboradoSeleccionarPorId ?", [$IdAtenInteItemPlan]); 
		return $data; 
	}

	public static function PaisesXfiltro() { 
		$data = self::DB()->select("EXEC PaisesXfiltro ", []); 
		return $data; 
	}

	public static function PacientesXdni($lcDni) { 
		$data = self::DB()->select("EXEC PacientesXdni ?", [$lcDni]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_ConsultoriosEliminar($PeriodoReporte, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_ConsultoriosEliminar ?,?", [$PeriodoReporte, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServicioPagosPorFechasComprobante($ldFechaIni, $ldFechaFin) { 
		$data = self::DB()->select("EXEC FacturacionServicioPagosPorFechasComprobante ?,?", [$ldFechaIni, $ldFechaFin]); 
		return $data; 
	}

	public static function HIS_CodigosActividadesAgregar($IdTipoAtencion, $CodigoActividad, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_CodigosActividadesAgregar ?,?,?,?", [$IdTipoAtencion, $CodigoActividad, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospEmergPorFechasDeEgresoMedicoTiposEdad($OrdenFiltro, $FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospEmergPorFechasDeEgresoMedicoTiposEdad ?,?,?", [$OrdenFiltro, $FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function EstanciaHospitalariaEliminar($IdEstanciaHospitalaria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstanciaHospitalariaEliminar ?,?", [$IdEstanciaHospitalaria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SiFechasNoLaborablesAgregaFeriado($idSala, $feriado) { 
		$data = self::DB()->select("EXEC SiFechasNoLaborablesAgregaFeriado ?,?", [$idSala, $feriado]); 
		return $data; 
	}

	public static function EmpleadosCargosLugarDeTrabajoArchiveroServicioEliminar($IdEmpleado) { 
		$data = self::DB()->select("EXEC EmpleadosCargosLugarDeTrabajoArchiveroServicioEliminar ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function ActualizaAtencionesNacimientosEliminaAtencionesHijoMadre($IdPacienteNacido, $IdAtencion) { 
		$data = self::DB()->select("EXEC ActualizaAtencionesNacimientosEliminaAtencionesHijoMadre ?,?", [$IdPacienteNacido, $IdAtencion]); 
		return $data; 
	}

	public static function ConsultaCajaComprobantePagoServicio($IdComprobantePago) { 
		$data = self::DB()->select("EXEC ConsultaCajaComprobantePagoServicio ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function PerinatalAtencionAgregar($idPaciente, $idModulo, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $GrafYimc, $FechaAtencion, $CredN, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC PerinatalAtencionAgregar ?,?,?,?,?,?,?,?,?,?", [$idPaciente, $idModulo, $GrafXedadEnMeses, $GrafYpercentilTE, $GrafYpercentilPT, $GrafYpercentilPE, $GrafYimc, $FechaAtencion, $CredN, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConObtenerCitaMasProxima_x($IdServicio, $Fecha, $IdTurno) { 
		$data = self::DB()->select("EXEC RefConObtenerCitaMasProxima_x ?,?,?", [$IdServicio, $Fecha, $IdTurno]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarXidOrden($IdOrden) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarXidOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function FarmaciaVendedorChequeaSiEsSuBoleta($IdComprobantePago, $IdVendedorFarmacia) { 
		$data = self::DB()->select("EXEC FarmaciaVendedorChequeaSiEsSuBoleta ?,?", [$IdComprobantePago, $IdVendedorFarmacia]); 
		return $data; 
	}

	public static function AtenIntePlanAtencionSeleccionarPorId($IdPlanAtencion) { 
		$data = self::DB()->select("EXEC AtenIntePlanAtencionSeleccionarPorId ?", [$IdPlanAtencion]); 
		return $data; 
	}

	public static function farmPreVentaModificar($idPreventa, $idAlmacen, $idVendedor, $idPaciente, $idTipoFinanciamiento, $Total, $idDiagnostico, $idTipoReceta, $idCuentaAtencion, $idPrescriptor, $FechaCreacion, $HoraCreacion, $idUsuario, $FechaModificacion, $idUsuarioModifica, $idEstadoPreventa, $FechaHoraPrescribe, $dni, $Paciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmPreVentaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idPreventa, $idAlmacen, $idVendedor, $idPaciente, $idTipoFinanciamiento, $Total, $idDiagnostico, $idTipoReceta, $idCuentaAtencion, $idPrescriptor, $FechaCreacion, $HoraCreacion, $idUsuario, $FechaModificacion, $idUsuarioModifica, $idEstadoPreventa, $FechaHoraPrescribe, $dni, $Paciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposGradoInstruccionSeleccionarPorId($IdGradoInstruccion) { 
		$data = self::DB()->select("EXEC TiposGradoInstruccionSeleccionarPorId ?", [$IdGradoInstruccion]); 
		return $data; 
	}

	public static function CQxVisitaEnfermeraSeleccionarPorId($IdVisitaEnfermera) { 
		$data = self::DB()->select("EXEC CQxVisitaEnfermeraSeleccionarPorId ?", [$IdVisitaEnfermera]); 
		return $data; 
	}

	public static function CQxProgramacionSalaModificar($IdProgramacionSala, $Fecha, $HoraIngreso, $HoraSalida, $IdOrdenOperatoriaMQ, $IdPaciente, $IdEstadoSalaOperacion, $IdServicio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacionSala, $Fecha, $HoraIngreso, $HoraSalida, $IdOrdenOperatoriaMQ, $IdPaciente, $IdEstadoSalaOperacion, $IdServicio, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_TipoAtencionModificar($IdHisTipoAtencion, $Codigo, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TipoAtencionModificar ?,?,?,?", [$IdHisTipoAtencion, $Codigo, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoResultadosSeleccionarPorId($idMovimiento) { 
		$data = self::DB()->select("EXEC ImagMovimientoResultadosSeleccionarPorId ?", [$idMovimiento]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosEliminar($IdProducto) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosEliminar ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtencionCantidadServiciosFacturados($IdAtencion) { 
		$data = self::DB()->select("EXEC AtencionCantidadServiciosFacturados ?", [$IdAtencion]); 
		return $data; 
	}

	public static function cqxposicionanestesialistar($idordenoperatoriamq) { 
		$data = self::DB()->select("EXEC cqxposicionanestesialistar ?", [$idordenoperatoriamq]); 
		return $data; 
	}

	public static function CatalogoBienesInsumosActualizaPRECIOS($PrCompraNew, $PrDistribucionNew, $IdProducto) { 
		$data = self::DB()->select("EXEC CatalogoBienesInsumosActualizaPRECIOS ?,?,?", [$PrCompraNew, $PrDistribucionNew, $IdProducto]); 
		return $data; 
	}

	public static function AtenIntePlanItemElaboradoModificar($IdAtenInteItemPlan, $IdPlanIntegralPaciente, $EsElaborado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanItemElaboradoModificar ?,?,?,?", [$IdAtenInteItemPlan, $IdPlanIntegralPaciente, $EsElaborado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PaisesSeleccionarTodosCampos() { 
		$data = self::DB()->select("EXEC PaisesSeleccionarTodosCampos ", []); 
		return $data; 
	}

	public static function PacientesXApellidosYnombres($ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre) { 
		$data = self::DB()->select("EXEC PacientesXApellidosYnombres ?,?,?,?", [$ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre]); 
		return $data; 
	}

	public static function Sunasa_PrestacionsSalud_ConsultoriosAgregar($PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecAtencion, $HoraAtencion, $Actividad, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $FecEmisionCitas, $Primeriagnostico, $PtimerTipoDiagnostico, $SegundoDiagnostico, $SegundoTipoDiagnostico, $TercerDiagnostico, $TercerTipoDiagnostico, $ResultadoAtencionAmbulatoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_PrestacionsSalud_ConsultoriosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$PeriodoReporte, $CodIafas, $NumHistClinica, $TipDocIdentidad, $NumDocIdentidad, $RegSeguroPaciente, $SexoPaciente, $FecNacPaciente, $FecAtencion, $HoraAtencion, $Actividad, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $FecEmisionCitas, $Primeriagnostico, $PtimerTipoDiagnostico, $SegundoDiagnostico, $SegundoTipoDiagnostico, $TercerDiagnostico, $TercerTipoDiagnostico, $ResultadoAtencionAmbulatoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ChequeaSiEsPagosAcuenta($IdComprobantePago, $IdPagosACuenta, $IdTipoOrden) { 
		$data = self::DB()->select("EXEC ChequeaSiEsPagosAcuenta ?,?,?", [$IdComprobantePago, $IdPagosACuenta, $IdTipoOrden]); 
		return $data; 
	}

	public static function His_ConsultaDxHisDetalleVerif($ml_IdDetalleHIS) { 
		$data = self::DB()->select("EXEC His_ConsultaDxHisDetalleVerif ?", [$ml_IdDetalleHIS]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospEmergPorFechasDeEgresoMedicoEmergencia($OrdenFiltro, $FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospEmergPorFechasDeEgresoMedicoEmergencia ?,?,?", [$OrdenFiltro, $FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function EstanciaHospitalariaAgregar($IdFacturacionServicio, $IdMedicoOrdena, $IdCuentaAtencion, $DiasEstancia, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstanciaHospitalariaAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdFacturacionServicio, $IdMedicoOrdena, $IdCuentaAtencion, $DiasEstancia, $IdCama, $IdServicio, $HoraDesocupacion, $FechaDesocupacion, $HoraOcupacion, $FechaOcupacion, $Secuencia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ArchiveroServicioEliminarXIdEmpleado($IdEmpleado) { 
		$data = self::DB()->select("EXEC ArchiveroServicioEliminarXIdEmpleado ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function AtenInteTriajeVariablePacientePendiente($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteTriajeVariablePacientePendiente ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaXidentificador($idEstablecimientoNoMinsa) { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaXidentificador ?", [$idEstablecimientoNoMinsa]); 
		return $data; 
	}

	public static function HistoriasClinicasModificar($IdTipoNumeracionAnterior, $NroHistoriaClinicaAnterior, $IdTipoNumeracion, $NroHistoriaClinica, $FechaCreacion, $FechaPasoAPasivo, $IdTipoHistoria, $IdEstadoHistoria, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HistoriasClinicasModificar ?,?,?,?,?,?,?,?,?,?", [$IdTipoNumeracionAnterior, $NroHistoriaClinicaAnterior, $IdTipoNumeracion, $NroHistoriaClinica, $FechaCreacion, $FechaPasoAPasivo, $IdTipoHistoria, $IdEstadoHistoria, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantesDevolverComprobanteYOrdenServicio($IdComprobantePago, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDevolverComprobanteYOrdenServicio ?,?,?", [$IdComprobantePago, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorIdOrden($IdOrden) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorIdOrden ?", [$IdOrden]); 
		return $data; 
	}

	public static function HIS_CONSULTATOTALREGISTROS($idestablecimiento, $idhislote) { 
		$data = self::DB()->select("EXEC HIS_CONSULTATOTALREGISTROS ?,?", [$idestablecimiento, $idhislote]); 
		return $data; 
	}

	public static function AtenIntePlanAtencionModificar($IdPlanAtencion, $IdAtenInteGrupo, $IdPeriodoTiempo, $EdadAnio, $EdadMes, $EdadDia, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanAtencionModificar ?,?,?,?,?,?,?,?", [$IdPlanAtencion, $IdAtenInteGrupo, $IdPeriodoTiempo, $EdadAnio, $EdadMes, $EdadDia, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmPreVentaFiltraPorIdPreVenta($idPreventa) { 
		$data = self::DB()->select("EXEC FarmPreVentaFiltraPorIdPreVenta ?", [$idPreventa]); 
		return $data; 
	}

	public static function TiposGradoInstruccionModificar($Descripcion, $IdGradoInstruccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposGradoInstruccionModificar ?,?,?", [$Descripcion, $IdGradoInstruccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function DatosGestionCaja($IdGestionCaja) { 
		$data = self::DB()->select("EXEC DatosGestionCaja ?", [$IdGestionCaja]); 
		return $data; 
	}

	public static function CQxProgramacionSalaListarSala($idprogramacionsala) { 
		$data = self::DB()->select("EXEC CQxProgramacionSalaListarSala ?", [$idprogramacionsala]); 
		return $data; 
	}

	public static function HIS_TipoAtencionEliminar($IdHisTipoAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TipoAtencionEliminar ?,?", [$IdHisTipoAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoResultadosAgregar($idMovimiento, $idProductoCPT, $Resultado, $ResultadoFecha, $ResultadoDNI, $EquipoRuta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoResultadosAgregar ?,?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $Resultado, $ResultadoFecha, $ResultadoDNI, $EquipoRuta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosConsultar() { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosConsultar ", []); 
		return $data; 
	}

	public static function ServiciosFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC ServiciosFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxPosicionAnestesiaDetSeleccionarPorId($IdPosicionAnestesiaDet) { 
		$data = self::DB()->select("EXEC CQxPosicionAnestesiaDetSeleccionarPorId ?", [$IdPosicionAnestesiaDet]); 
		return $data; 
	}

	public static function CajaComprobantePagoServicioAnulaBoleta($IdReceta) { 
		$data = self::DB()->select("EXEC CajaComprobantePagoServicioAnulaBoleta ?", [$IdReceta]); 
		return $data; 
	}

	public static function AtenIntePlanItemElaboradoEliminar($IdAtenInteItemPlan, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanItemElaboradoEliminar ?,?", [$IdAtenInteItemPlan, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PaisesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC PaisesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesVerificaRepetidosAntesDeGrabarDatos($Autogenerado, $NroHistoriaClinica, $IdTipoNumeracion, $IdPaciente) { 
		$data = self::DB()->select("EXEC PacientesVerificaRepetidosAntesDeGrabarDatos ?,?,?,?", [$Autogenerado, $NroHistoriaClinica, $IdTipoNumeracion, $IdPaciente]); 
		return $data; 
	}

	public static function Sunasa_EmisionCitasEliminar() { 
		$data = self::DB()->select("EXEC Sunasa_EmisionCitasEliminar ", []); 
		return $data; 
	}

	public static function CajaReembolsoEliminaFarmacia($IdOrdenPago, $IdProducto, $IdOrden) { 
		$data = self::DB()->select("EXEC CajaReembolsoEliminaFarmacia ?,?,?", [$IdOrdenPago, $IdProducto, $IdOrden]); 
		return $data; 
	}

	public static function ActualizaRecetaCabecerarXEstadoYComprobantePago($IdComprobantePago, $IdReceta) { 
		$data = self::DB()->select("EXEC ActualizaRecetaCabecerarXEstadoYComprobantePago ?,?", [$IdComprobantePago, $IdReceta]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospEmergPorFechasDeEgresoMedico($OrdenFiltro, $FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospEmergPorFechasDeEgresoMedico ?,?,?", [$OrdenFiltro, $FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function constanciasModificar($idConstancia, $recibo, $idResponsable) { 
		$data = self::DB()->select("EXEC constanciasModificar ?,?,?", [$idConstancia, $recibo, $idResponsable]); 
		return $data; 
	}

	public static function AtencionesSeleccionarTSyFFporCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarTSyFFporCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function ArchiveroServicioEliminar($IdArchivero, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ArchiveroServicioEliminar ?,?", [$IdArchivero, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarSoloNULLenEpisodiosDetalle() { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarSoloNULLenEpisodiosDetalle ", []); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function ImagCatalgoServicioDuracionSeleccionarPorId($IdProducto) { 
		$data = self::DB()->select("EXEC ImagCatalgoServicioDuracionSeleccionarPorId ?", [$IdProducto]); 
		return $data; 
	}

	public static function CajaComprobantesDevolverComprobanteYOrdenBienInsumo($IdComprobantePago, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaComprobantesDevolverComprobanteYOrdenBienInsumo ?,?,?", [$IdComprobantePago, $IdComprobantePagoDevolucion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabResultadoParaSip200($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC LabResultadoParaSip200 ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function His_ConsultarTotalRegistrosLote($IdLote, $IdEstablecimiento) { 
		$data = self::DB()->select("EXEC His_ConsultarTotalRegistrosLote ?,?", [$IdLote, $IdEstablecimiento]); 
		return $data; 
	}

	public static function AtenIntePlanAtencionEliminar($IdPlanAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanAtencionEliminar ?,?", [$IdPlanAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FarmPreVentaFarmMovimientoVentasSeleccionarPorIdEstadoPreventa2() { 
		$data = self::DB()->select("EXEC FarmPreVentaFarmMovimientoVentasSeleccionarPorIdEstadoPreventa2 ", []); 
		return $data; 
	}

	public static function TiposGradoInstruccionEliminar($IdGradoInstruccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TiposGradoInstruccionEliminar ?,?", [$IdGradoInstruccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaqueteFarmSeleccionarXid($lnIdPaquete, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaqueteFarmSeleccionarXid ?,?", [$lnIdPaquete, $idPuntoCarga]); 
		return $data; 
	}

	public static function ListarDiagnosticosXOrdenOperatoriaMQ($idPs) { 
		$data = self::DB()->select("EXEC ListarDiagnosticosXOrdenOperatoriaMQ ?", [$idPs]); 
		return $data; 
	}

	public static function HIS_TipoAtencionAgregar($Codigo, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HIS_TipoAtencionAgregar ?,?,?", [$Codigo, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagMovimientoResultadosModificar($idMovimiento, $idProductoCPT, $Resultado, $ResultadoFecha, $ResultadoDNI, $EquipoRuta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagMovimientoResultadosModificar ?,?,?,?,?,?,?", [$idMovimiento, $idProductoCPT, $Resultado, $ResultadoFecha, $ResultadoDNI, $EquipoRuta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosPtosAgregar($idPuntoCarga, $IdProducto, $EsPreventa) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosPtosAgregar ?,?,?", [$idPuntoCarga, $IdProducto, $EsPreventa]); 
		return $data; 
	}

	public static function ServiciosFiltrarPorIdArchiveroTipoServicio($lcFiltro) { 
		$data = self::DB()->select("EXEC ServiciosFiltrarPorIdArchiveroTipoServicio ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxPosicionAnestesiaDetModificar($IdPosicionAnestesiaDet, $IdRegistroAnestesiologiaCab, $IdPosicionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxPosicionAnestesiaDetModificar ?,?,?,?,?,?,?,?", [$IdPosicionAnestesiaDet, $IdRegistroAnestesiologiaCab, $IdPosicionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AuditoriaSeleccionarPorId($IdAuditoria) { 
		$data = self::DB()->select("EXEC AuditoriaSeleccionarPorId ?", [$IdAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanItemElaboradoAgregar($IdPlanIntegralPaciente, $EsElaborado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanItemElaboradoAgregar ?,?,?", [$IdPlanIntegralPaciente, $EsElaborado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PaisesSeleccionarPorId($IdPais) { 
		$data = self::DB()->select("EXEC PaisesSeleccionarPorId ?", [$IdPais]); 
		return $data; 
	}

	public static function FacturacionServicioFinanciamientosFiltraPorIdOrdenConexion($IdOrden) { 
		$data = self::DB()->select("EXEC FacturacionServicioFinanciamientosFiltraPorIdOrdenConexion ?", [$IdOrden]); 
		return $data; 
	}

	public static function Sunasa_EmisionCitasAgregar($Cod_ipress, $PerInfProgAsistencial, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $Actividad, $SubActividad, $TipoOferta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC Sunasa_EmisionCitasAgregar ?,?,?,?,?,?,?,?,?", [$Cod_ipress, $PerInfProgAsistencial, $ColprofRespPrestacion, $NumcolegProf, $ServEspBridAtencion, $Actividad, $SubActividad, $TipoOferta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaReembolsoAddServicio($TotalFactura, $IdOrdenPago, $IdOrden, $IdProductoServicio) { 
		$data = self::DB()->select("EXEC CajaReembolsoAddServicio ?,?,?,?", [$TotalFactura, $IdOrdenPago, $IdOrden, $IdProductoServicio]); 
		return $data; 
	}

	public static function CajaCajeroSupervisorSeleccionarPorId($IdCajeroSupervisor) { 
		$data = self::DB()->select("EXEC CajaCajeroSupervisorSeleccionarPorId ?", [$IdCajeroSupervisor]); 
		return $data; 
	}

	public static function HGJ_SP_REPORTE_CONSUMO_PACIENTE_CONSOLIDADO($mesAnalisis, $cuentas) { 
		$data = self::DB()->select("EXEC HGJ_SP_REPORTE_CONSUMO_PACIENTE_CONSOLIDADO ?,?", [$mesAnalisis, $cuentas]); 
		return $data; 
	}

	public static function AtencionesSeleccionarHospEmergPorFechaAltaMedicaYplan($FechaInicio, $FechaFin, $idFuenteFinanciamiento, $idTipoServicio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarHospEmergPorFechaAltaMedicaYplan ?,?,?,?", [$FechaInicio, $FechaFin, $idFuenteFinanciamiento, $idTipoServicio]); 
		return $data; 
	}

	public static function constanciasEliminar($idConstancia) { 
		$data = self::DB()->select("EXEC constanciasEliminar ?", [$idConstancia]); 
		return $data; 
	}

	public static function ArchiveroServicioAgregar($IdServicio, $IdEmpleado, $EsConsultorioAsignado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ArchiveroServicioAgregar ?,?,?,?", [$IdServicio, $IdEmpleado, $EsConsultorioAsignado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarXidProgramacion($idProgramacion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarXidProgramacion ?", [$idProgramacion]); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaSeleccionarPorId($IdEstablecimientoNoMinsa) { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaSeleccionarPorId ?", [$IdEstablecimientoNoMinsa]); 
		return $data; 
	}

	public static function ImagCatalgoServicioDuracionModificar($IdProducto, $DuracionEnMin, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagCatalgoServicioDuracionModificar ?,?,?,?,?,?", [$IdProducto, $DuracionEnMin, $EsActivo, $FechaCrea, $FechaEdita, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioModificar($IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaLab, $idPersonaRecoge, $idDiagnostico, $EsDiagnosticoDefinitivo, $OrdenaPrueba, $Paciente, $IdTipoSexo, $FechaNacimiento, $eo_fum, $Eo_EG, $colegiatura, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdMovimiento, $IdOrden, $CorrelativoAnual, $IdCuentaAtencion, $IdComprobantePago, $idPersonaTomaLab, $idPersonaRecoge, $idDiagnostico, $EsDiagnosticoDefinitivo, $OrdenaPrueba, $Paciente, $IdTipoSexo, $FechaNacimiento, $eo_fum, $Eo_EG, $colegiatura, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_ConsultarRegistrosTotalesLotes($IdHisLote) { 
		$data = self::DB()->select("EXEC HIS_ConsultarRegistrosTotalesLotes ?", [$IdHisLote]); 
		return $data; 
	}

	public static function AtenIntePlanAtencionAgregar($IdAtenInteGrupo, $IdPeriodoTiempo, $EdadAnio, $EdadMes, $EdadDia, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanAtencionAgregar ?,?,?,?,?,?,?", [$IdAtenInteGrupo, $IdPeriodoTiempo, $EdadAnio, $EdadMes, $EdadDia, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmPreVentaEliminar($idPreventa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmPreVentaEliminar ?,?", [$idPreventa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TiposFormatosCQxSeleccionarPorId($IdFormatosCQx) { 
		$data = self::DB()->select("EXEC TiposFormatosCQxSeleccionarPorId ?", [$IdFormatosCQx]); 
		return $data; 
	}

	public static function CajaGestionSeleccionarPorId($IdGestionCaja) { 
		$data = self::DB()->select("EXEC CajaGestionSeleccionarPorId ?", [$IdGestionCaja]); 
		return $data; 
	}

	public static function AtenInteItemDesarrolloPacientePendiente($IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion) { 
		$data = self::DB()->select("EXEC AtenInteItemDesarrolloPacientePendiente ?,?,?,?", [$IdAtenInteGrupo, $IdPaciente, $IdAtenInteItemPlan, $IdAtencion]); 
		return $data; 
	}

	public static function lolcliProblemasHCSeleccionarTodos() { 
		$data = self::DB()->select("EXEC lolcliProblemasHCSeleccionarTodos ", []); 
		return $data; 
	}

	public static function PacientesActualizarDNI($lnIdPaciente, $nroDocumento, $idtipoNumeracion) { 
		$data = self::DB()->select("EXEC PacientesActualizarDNI ?,?,?", [$lnIdPaciente, $nroDocumento, $idtipoNumeracion]); 
		return $data; 
	}

	public static function ObtenerHistoriasClinicasDeEsteMovimiento($IdGrupoMovimiento) { 
		$data = self::DB()->select("EXEC ObtenerHistoriasClinicasDeEsteMovimiento ?", [$IdGrupoMovimiento]); 
		return $data; 
	}

	public static function EspecialidadesSeleccionarPorFiltro($Filtro) { 
		$data = self::DB()->select("EXEC EspecialidadesSeleccionarPorFiltro ?", [$Filtro]); 
		return $data; 
	}

	public static function CQxPosicionAnestesiaDetEliminar($IdPosicionAnestesiaDet, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxPosicionAnestesiaDetEliminar ?,?", [$IdPosicionAnestesiaDet, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AuditoriaPorFechasUsuario($FechaInicio, $FechaFin, $idUsuario) { 
		$data = self::DB()->select("EXEC AuditoriaPorFechasUsuario ?,?,?", [$FechaInicio, $FechaFin, $idUsuario]); 
		return $data; 
	}

	public static function AtencionesTiempoAtencionCE($Anio, $FechaEgresoIni, $FechaEgresoFin) { 
		$data = self::DB()->select("EXEC AtencionesTiempoAtencionCE ?,?,?", [$Anio, $FechaEgresoIni, $FechaEgresoFin]); 
		return $data; 
	}

	public static function PacientesDatosAdicionalesSeleccionarPorId($idPaciente) { 
		$data = self::DB()->select("EXEC PacientesDatosAdicionalesSeleccionarPorId ?", [$idPaciente]); 
		return $data; 
	}

	public static function FactOrdenServicioPorFechasLabPaciente($FechaInicio, $FechaFin, $idPuntoCarga, $Paciente, $lnUsandoFmovimiento) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPorFechasLabPaciente ?,?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $Paciente, $lnUsandoFmovimiento]); 
		return $data; 
	}

	public static function SeleccionaFarmaciaDebbSql2000($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idTComprobante) { 
		$data = self::DB()->select("EXEC SeleccionaFarmaciaDebbSql2000 ?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idTComprobante]); 
		return $data; 
	}

	public static function CajaReembolsoAddFarmacia($TotalFactura, $IdOrdenPago, $IdOrden, $IdProductoFarmacia) { 
		$data = self::DB()->select("EXEC CajaReembolsoAddFarmacia ?,?,?,?", [$TotalFactura, $IdOrdenPago, $IdOrden, $IdProductoFarmacia]); 
		return $data; 
	}

	public static function CajaCajeroSupervisorEliminar($IdCajeroSupervisor, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaCajeroSupervisorEliminar ?,?", [$IdCajeroSupervisor, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesSeleccionarEmergenciaPorAnioDeIngreso($Anio) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarEmergenciaPorAnioDeIngreso ?", [$Anio]); 
		return $data; 
	}

	public static function constanciasAgregar($idAtencion, $idPaciente, $idResponsable, $idServicio, $idMedico, $idTipoConstancia, $fecha, $pc, $recibo, $observaciones) { 
		$data = self::DB()->select("EXEC constanciasAgregar ?,?,?,?,?,?,?,?,?,?", [$idAtencion, $idPaciente, $idResponsable, $idServicio, $idMedico, $idTipoConstancia, $fecha, $pc, $recibo, $observaciones]); 
		return $data; 
	}

	public static function AtenIntePlanCrecDetalleSeleccionarPorId($IdItemPlanCrecimiento) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecDetalleSeleccionarPorId ?", [$IdItemPlanCrecimiento]); 
		return $data; 
	}

	public static function AtencionesSeleccionarPorIdAtencionEnAtencionesCitasAtencionesdatosadicionalesPacientes($idCita) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarPorIdAtencionEnAtencionesCitasAtencionesdatosadicionalesPacientes ?", [$idCita]); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaSeleccionarPorCodigo($Codigo) { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaSeleccionarPorCodigo ?", [$Codigo]); 
		return $data; 
	}

	public static function ImagCatalgoServicioDuracionFiltrarTodos($Codigo, $Nombre) { 
		$data = self::DB()->select("EXEC ImagCatalgoServicioDuracionFiltrarTodos ?,?", [$Codigo, $Nombre]); 
		return $data; 
	}

	public static function OPCsActualizarDesdeOpcsBDFoxPorCodigo($Codigo, $Descripcion) { 
		$data = self::DB()->select("EXEC OPCsActualizarDesdeOpcsBDFoxPorCodigo ?,?", [$Codigo, $Descripcion]); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorIdComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorIdComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function HIS_ConsultarRegistroDetalleHis($IdHisDetalle) { 
		$data = self::DB()->select("EXEC HIS_ConsultarRegistroDetalleHis ?", [$IdHisDetalle]); 
		return $data; 
	}

	public static function farmAlmacenModificar($idAlmacen, $descripcion, $idTipoLocales, $idTipoSuministro, $idEstado, $codigoSISMED, $regenerarDias, $regenerarHora, $regenerarEstado, $esUnidosis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmAlmacenModificar ?,?,?,?,?,?,?,?,?,?,?", [$idAlmacen, $descripcion, $idTipoLocales, $idTipoSuministro, $idEstado, $codigoSISMED, $regenerarDias, $regenerarHora, $regenerarEstado, $esUnidosis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaCajaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC CajaCajaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CajaGestionPorCajeroCajaYTurno($IdCajero, $IdCaja, $IdTurno) { 
		$data = self::DB()->select("EXEC CajaGestionPorCajeroCajaYTurno ?,?,?", [$IdCajero, $IdCaja, $IdTurno]); 
		return $data; 
	}

	public static function AtenIntePlanSuplementoPacienteSeleccionarPorId($IdPlanSuplementoPaciente) { 
		$data = self::DB()->select("EXEC AtenIntePlanSuplementoPacienteSeleccionarPorId ?", [$IdPlanSuplementoPaciente]); 
		return $data; 
	}

	public static function lolcliProblemasHCAgregarSinNroHistoriaClinica($pacHis, $pacPat, $pacMat, $pacNam, $autogeneradoGalenHos) { 
		$data = self::DB()->select("EXEC lolcliProblemasHCAgregarSinNroHistoriaClinica ?,?,?,?,?", [$pacHis, $pacPat, $pacMat, $pacNam, $autogeneradoGalenHos]); 
		return $data; 
	}

	public static function LabResultadosItemsSINlabPruebas() { 
		$data = self::DB()->select("EXEC LabResultadosItemsSINlabPruebas ", []); 
		return $data; 
	}

	public static function EspecialidadesFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC EspecialidadesFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxPosicionAnestesiaDetAgregar($IdRegistroAnestesiologiaCab, $IdPosicionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxPosicionAnestesiaDetAgregar ?,?,?,?,?,?,?", [$IdRegistroAnestesiologiaCab, $IdPosicionAnestesia, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AuditoriaModificar($IdEmpleado, $Accion, $IdRegistro, $Tabla, $IdAuditoria) { 
		$data = self::DB()->select("EXEC AuditoriaModificar ?,?,?,?,?", [$IdEmpleado, $Accion, $IdRegistro, $Tabla, $IdAuditoria]); 
		return $data; 
	}

	public static function AtencionesTFinanciamientoXidAtencion($lnIdAtencion) { 
		$data = self::DB()->select("EXEC AtencionesTFinanciamientoXidAtencion ?", [$lnIdAtencion]); 
		return $data; 
	}

	public static function PacientesDatosAdicionalesPersonalesAgregar($IdPaciente, $FNacimientoCalculada) { 
		$data = self::DB()->select("EXEC PacientesDatosAdicionalesPersonalesAgregar ?,?", [$IdPaciente, $FNacimientoCalculada]); 
		return $data; 
	}

	public static function FactOrdenServicioPorFechasLab($FechaInicio, $FechaFin, $idPuntoCarga) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPorFechasLab ?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga]); 
		return $data; 
	}

	public static function SeleccionaFarmacia($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idTComprobante) { 
		$data = self::DB()->select("EXEC SeleccionaFarmacia ?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idTComprobante]); 
		return $data; 
	}

	public static function CajaReembolsoActualizaServiciosYfarmacia($IdOrdenPago, $IdOrden, $TotalFactura) { 
		$data = self::DB()->select("EXEC CajaReembolsoActualizaServiciosYfarmacia ?,?,?", [$IdOrdenPago, $IdOrden, $TotalFactura]); 
		return $data; 
	}

	public static function FactOrdenServicioFiltraPorIdCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioFiltraPorIdCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function AtencionesSeleccionarDatosCabeceraBoletaHRCxCuentaConexion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarDatosCabeceraBoletaHRCxCuentaConexion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function constanciasSeleccionarPorId($idConstancia) { 
		$data = self::DB()->select("EXEC constanciasSeleccionarPorId ?", [$idConstancia]); 
		return $data; 
	}

	public static function AtenIntePlanCrecDetalleModificar($IdItemPlanCrecimiento, $IdTriajeVariable, $OrdenItem, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecDetalleModificar ?,?,?,?", [$IdItemPlanCrecimiento, $IdTriajeVariable, $OrdenItem, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmPreVentaXidComprobantePago($IdComprobantePago) { 
		$data = self::DB()->select("EXEC farmPreVentaXidComprobantePago ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function EstablecimientosNoMinsaModificar($IdEstablecimientoNoMinsa, $Nombre, $IdTipoSubsector, $IdDistrito, $codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC EstablecimientosNoMinsaModificar ?,?,?,?,?,?", [$IdEstablecimientoNoMinsa, $Nombre, $IdTipoSubsector, $IdDistrito, $codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ImagCatalgoServicioDuracionEliminar($IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ImagCatalgoServicioDuracionEliminar ?,?", [$IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function OpcsSeleccionarTodo() { 
		$data = self::DB()->select("EXEC OpcsSeleccionarTodo ", []); 
		return $data; 
	}

	public static function LabMovimientoLaboratorioSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoLaboratorioSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function His_ActualizarNroRegistroHisDetalle($HisDetalle, $NumReg) { 
		$data = self::DB()->select("EXEC His_ActualizarNroRegistroHisDetalle ?,?", [$HisDetalle, $NumReg]); 
		return $data; 
	}

	public static function FarmAlmacenesDevuelveListaDependenciasExternas() { 
		$data = self::DB()->select("EXEC FarmAlmacenesDevuelveListaDependenciasExternas ", []); 
		return $data; 
	}

	public static function farmMovimientoVentasSeleccionarPorNroDocumentoTipoFinanciamiento($DocumentoNumero, $idTipoFinanciamiento) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasSeleccionarPorNroDocumentoTipoFinanciamiento ?,?", [$DocumentoNumero, $idTipoFinanciamiento]); 
		return $data; 
	}

	public static function CajaCajaSeleccionarPorNombrePC($LoginPc) { 
		$data = self::DB()->select("EXEC CajaCajaSeleccionarPorNombrePC ?", [$LoginPc]); 
		return $data; 
	}

	public static function CajaGestionModificar($TotalCobrado, $FechaCierre, $IdTurno, $IdCaja, $IdCajero, $EstadoLote, $FechaApertura, $IdGestionCaja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaGestionModificar ?,?,?,?,?,?,?,?,?", [$TotalCobrado, $FechaCierre, $IdTurno, $IdCaja, $IdCajero, $EstadoLote, $FechaApertura, $IdGestionCaja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanSuplementoPacienteModificar($IdPlanSuplementoPaciente, $IdPlanIntegralPaciente, $IdPlanAtencion, $IdProducto, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanSuplementoPacienteModificar ?,?,?,?,?,?,?,?,?,?,?", [$IdPlanSuplementoPaciente, $IdPlanIntegralPaciente, $IdPlanAtencion, $IdProducto, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function lolcliProblemasHCAgregar($pacHis, $pacPat, $pacMat, $pacNam, $pacFin, $nroHistoriaGalenHos, $autogeneradoGalenHos) { 
		$data = self::DB()->select("EXEC lolcliProblemasHCAgregar ?,?,?,?,?,?,?", [$pacHis, $pacPat, $pacMat, $pacNam, $pacFin, $nroHistoriaGalenHos, $autogeneradoGalenHos]); 
		return $data; 
	}

	public static function ProCatalogoProcedimientosSelecionarPorIdProgramaIdDiagnostico($IdPrograma, $IdDiagnostico) { 
		$data = self::DB()->select("EXEC ProCatalogoProcedimientosSelecionarPorIdProgramaIdDiagnostico ?,?", [$IdPrograma, $IdDiagnostico]); 
		return $data; 
	}

	public static function PacientesTieneCita($lcFiltro) { 
		$data = self::DB()->select("EXEC PacientesTieneCita ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CQxOperacionSuspendidasCabAgregar($IdProgramacion, $IdOrdenOperatoriaMQ, $IdMedico, $IdAnestesiologo, $IdEnfermera, $IdServicio, $HoraProg, $IdCausaSuspensionOperacion, $valor, $observacion, $IdUsuario, $Estacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxOperacionSuspendidasCabAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProgramacion, $IdOrdenOperatoriaMQ, $IdMedico, $IdAnestesiologo, $IdEnfermera, $IdServicio, $HoraProg, $IdCausaSuspensionOperacion, $valor, $observacion, $IdUsuario, $Estacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AuditoriaInsertaDesdeReniec($FechaServidor, $DniAbuscar, $IdEmpleado, $NombrePC, $Observaciones) { 
		$data = self::DB()->select("EXEC AuditoriaInsertaDesdeReniec ?,?,?,?,?", [$FechaServidor, $DniAbuscar, $IdEmpleado, $NombrePC, $Observaciones]); 
		return $data; 
	}

	public static function AtencionesXtrimestreSexoRangoEdadAnios($anio, $Trimestre, $edadAnio1, $edadAnio2, $idTipoSexo, $idFuenteFinanciamiento, $idTipoServicio) { 
		$data = self::DB()->select("EXEC AtencionesXtrimestreSexoRangoEdadAnios ?,?,?,?,?,?,?", [$anio, $Trimestre, $edadAnio1, $edadAnio2, $idTipoSexo, $idFuenteFinanciamiento, $idTipoServicio]); 
		return $data; 
	}

	public static function ProveedoresSeleccionarPorRUC($Ruc) { 
		$data = self::DB()->select("EXEC ProveedoresSeleccionarPorRUC ?", [$Ruc]); 
		return $data; 
	}

	public static function FactOrdenServicioPorFechas($FechaInicio, $FechaFin, $idPuntoCarga, $idServicioPaciente) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPorFechas ?,?,?,?", [$FechaInicio, $FechaFin, $idPuntoCarga, $idServicioPaciente]); 
		return $data; 
	}

	public static function SeleccionaServicios($FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idTComprobante) { 
		$data = self::DB()->select("EXEC SeleccionaServicios ?,?,?,?,?", [$FechaCobranzaInicial, $FechaCobranzaFinal, $IdCaja, $IdTurno, $idTComprobante]); 
		return $data; 
	}

	public static function CajaReembolsoActualizaServicioAddFarmacia($IdOrdenPago, $IdOrden, $ReembolsoPagadoServicio, $IdProductoFarmacia, $IdProductoServicio) { 
		$data = self::DB()->select("EXEC CajaReembolsoActualizaServicioAddFarmacia ?,?,?,?,?", [$IdOrdenPago, $IdOrden, $ReembolsoPagadoServicio, $IdProductoFarmacia, $IdProductoServicio]); 
		return $data; 
	}

	public static function LaboratorioSeleccionarRol($IdEmpleado) { 
		$data = self::DB()->select("EXEC LaboratorioSeleccionarRol ?", [$IdEmpleado]); 
		return $data; 
	}

	public static function AtencionesSeleccionarDatosCabeceraBoletaHRCxCuenta($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC AtencionesSeleccionarDatosCabeceraBoletaHRCxCuenta ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function CptExcepcionesRecetasHISSeleccionarPorId($IdProducto) { 
		$data = self::DB()->select("EXEC CptExcepcionesRecetasHISSeleccionarPorId ?", [$IdProducto]); 
		return $data; 
	}

	public static function AtenIntePlanCrecDetalleEliminar($IdItemPlanCrecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanCrecDetalleEliminar ?,?", [$IdItemPlanCrecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function pa_CQxCatalServicioCPTMQListar($IdOrdenOperartoriaMQ) { 
		$data = self::DB()->select("EXEC pa_CQxCatalServicioCPTMQListar ?", [$IdOrdenOperartoriaMQ]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubGrupoModificar($Codigo, $IdServicioGrupo, $Descripcion, $IdServicioSubGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubGrupoModificar ?,?,?,?,?", [$Codigo, $IdServicioGrupo, $Descripcion, $IdServicioSubGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasXidPaciente($lIdPaciente) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasXidPaciente ?", [$lIdPaciente]); 
		return $data; 
	}

	public static function ListarTipoSexo() { 
		$data = self::DB()->select("EXEC ListarTipoSexo ", []); 
		return $data; 
	}

	public static function ProProcedimientosModificar($IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $IdProducto, $IdResultado, $labConfHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProProcedimientosModificar ?,?,?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $IdProducto, $IdResultado, $labConfHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FiltrarPacientesCitadosXMedico($Medico) { 
		$data = self::DB()->select("EXEC FiltrarPacientesCitadosXMedico ?", [$Medico]); 
		return $data; 
	}

	public static function farmAlmacenEliminar($idAlmacen, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmAlmacenEliminar ?,?", [$idAlmacen, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function farmMovimientoVentasSeleccionarPorIdPreventa($idPreVenta) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasSeleccionarPorIdPreventa ?", [$idPreVenta]); 
		return $data; 
	}

	public static function CajaCajaSeleccionarPorId($IdCaja) { 
		$data = self::DB()->select("EXEC CajaCajaSeleccionarPorId ?", [$IdCaja]); 
		return $data; 
	}

	public static function CajaGestionEliminar($IdGestionCaja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaGestionEliminar ?,?", [$IdGestionCaja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanSuplementoPacienteModFechaProgramada($IdPlanSuplementoPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanSuplementoPacienteModFechaProgramada ?,?,?,?", [$IdPlanSuplementoPaciente, $IdPlanIntegralPaciente, $FechaProgramada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ListBarReporteSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ListBarReporteSeleccionarTodos ", []); 
		return $data; 
	}

	public static function sms_diagnosticosgravesPORdx($dx) { 
		$data = self::DB()->select("EXEC sms_diagnosticosgravesPORdx ?", [$dx]); 
		return $data; 
	}

	public static function ProCatalogoCptSeleccionarPorIdPrograma($IdPrograma) { 
		$data = self::DB()->select("EXEC ProCatalogoCptSeleccionarPorIdPrograma ?", [$IdPrograma]); 
		return $data; 
	}

	public static function dbfFormatoSeleccionarTodos() { 
		$data = self::DB()->select("EXEC dbfFormatoSeleccionarTodos ", []); 
		return $data; 
	}

	public static function CQxOperacionesSuspendidas_Rep($idordenoperatoriamq) { 
		$data = self::DB()->select("EXEC CQxOperacionesSuspendidas_Rep ?", [$idordenoperatoriamq]); 
		return $data; 
	}

	public static function AuditoriaFiltrarSoloRecalculos() { 
		$data = self::DB()->select("EXEC AuditoriaFiltrarSoloRecalculos ", []); 
		return $data; 
	}

	public static function atencionesXtipoFinanciamiento($lIdCuentaAtencion) { 
		$data = self::DB()->select("EXEC atencionesXtipoFinanciamiento ?", [$lIdCuentaAtencion]); 
		return $data; 
	}

	public static function ProveedoresSeleccionarPorId($idProveedor) { 
		$data = self::DB()->select("EXEC ProveedoresSeleccionarPorId ?", [$idProveedor]); 
		return $data; 
	}

	public static function SP_CQx_FiltrarPacienteXIdOrdenOperatoriaMQDiagnosticos($IdOrdenOperatoriaMQ) { 
		$data = self::DB()->select("EXEC SP_CQx_FiltrarPacienteXIdOrdenOperatoriaMQDiagnosticos ?", [$IdOrdenOperatoriaMQ]); 
		return $data; 
	}

	public static function TiposMotivoAtencionFiltrar($lcFiltro) { 
		$data = self::DB()->select("EXEC TiposMotivoAtencionFiltrar ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CajaReembolsoActualizaFarmaciaAddServicio($ReembolsoPagadoFarmacia, $IdOrdenPago, $IdOrden, $ReembolsoPagadoServicio, $IdProductoFarmacia, $IdProductoServicio) { 
		$data = self::DB()->select("EXEC CajaReembolsoActualizaFarmaciaAddServicio ?,?,?,?,?,?", [$ReembolsoPagadoFarmacia, $IdOrdenPago, $IdOrden, $ReembolsoPagadoServicio, $IdProductoFarmacia, $IdProductoServicio]); 
		return $data; 
	}

	public static function LabMovimientoSeleccionarPorId($IdMovimiento) { 
		$data = self::DB()->select("EXEC LabMovimientoSeleccionarPorId ?", [$IdMovimiento]); 
		return $data; 
	}

	public static function AtencionesParaSip2000($lcFechaInicio, $lcFechaFinal) { 
		$data = self::DB()->select("EXEC AtencionesParaSip2000 ?,?", [$lcFechaInicio, $lcFechaFinal]); 
		return $data; 
	}

	public static function ConstanciasTipoSeleccionarPorId($idTipoConstancia) { 
		$data = self::DB()->select("EXEC ConstanciasTipoSeleccionarPorId ?", [$idTipoConstancia]); 
		return $data; 
	}

	public static function ArchiverosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC ArchiverosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function FactOrdenesBienesSeleccionarPorId($idOrden) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesSeleccionarPorId ?", [$idOrden]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubGrupoEliminar($IdServicioSubGrupo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubGrupoEliminar ?,?", [$IdServicioSubGrupo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HistoriasSolicitadasXidMovimiento($lIdMovimiento) { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasXidMovimiento ?", [$lIdMovimiento]); 
		return $data; 
	}

	public static function AtenInteGrupoSeleccionarPorId($IdAtenInteGrupo) { 
		$data = self::DB()->select("EXEC AtenInteGrupoSeleccionarPorId ?", [$IdAtenInteGrupo]); 
		return $data; 
	}

	public static function ProProcedimientosEliminarTodos($IdPrograma, $IdProCabecera, $IdControl) { 
		$data = self::DB()->select("EXEC ProProcedimientosEliminarTodos ?,?,?", [$IdPrograma, $IdProCabecera, $IdControl]); 
		return $data; 
	}

	public static function farmMovimientoVentasXcuenta($ml_idCuenta) { 
		$data = self::DB()->select("EXEC farmMovimientoVentasXcuenta ?", [$ml_idCuenta]); 
		return $data; 
	}

	public static function FarmAlmacenConsultaXtipoFarmacia() { 
		$data = self::DB()->select("EXEC FarmAlmacenConsultaXtipoFarmacia ", []); 
		return $data; 
	}

	public static function farmPreVentaAgregar($idAlmacen, $idVendedor, $idPaciente, $idTipoFinanciamiento, $Total, $idDiagnostico, $idTipoReceta, $idCuentaAtencion, $idPrescriptor, $FechaCreacion, $HoraCreacion, $idUsuario, $FechaModificacion, $idUsuarioModifica, $idEstadoPreventa, $FechaHoraPrescribe, $dni, $Paciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmPreVentaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idAlmacen, $idVendedor, $idPaciente, $idTipoFinanciamiento, $Total, $idDiagnostico, $idTipoReceta, $idCuentaAtencion, $idPrescriptor, $FechaCreacion, $HoraCreacion, $idUsuario, $FechaModificacion, $idUsuarioModifica, $idEstadoPreventa, $FechaHoraPrescribe, $dni, $Paciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaCajaModificar($Descripcion, $Codigo, $IdCaja, $LoginPc, $ImpresoraDefault, $Impresora2, $SerieImpresoraDefault, $SerieImpresora2, $idTipoComprobante, $FormatoImp2Cinta, $FormatoImpDefaultCinta, $IdTipoComprobante2, $idPartida, $idCentroCosto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaCajaModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Descripcion, $Codigo, $IdCaja, $LoginPc, $ImpresoraDefault, $Impresora2, $SerieImpresoraDefault, $SerieImpresora2, $idTipoComprobante, $FormatoImp2Cinta, $FormatoImpDefaultCinta, $IdTipoComprobante2, $idPartida, $idCentroCosto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosAgregar($IdProducto, $SVG, $Codigo, $Nombre, $IdEspecialidad, $IdTipoServicio, $soloTipoSexo, $maximaEdad, $codigoServicioSEM, $ubicacionSEM, $codigoServicioHIS, $CostoCeroCE, $minimaEdad, $Triaje, $EsObservacionEmergencia, $UsaModuloNinoSano, $UsaModuloMaterno, $UsaGalenHos, $TipoEdad, $UsaFUA, $codigoServicioSuSalud, $codigoServicioFUA, $FuaTipoAnexo2015, $MaxCuposCitasAdelantadas, $MaxCuposAdicionales, $MaxCuposCitasHoySIS, $MaxCuposCitasAdelandatasSIS, $usaNacimiento, $emergenciaCorrelativo, $NoUsaMensajeTexto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ServiciosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProducto, $SVG, $Codigo, $Nombre, $IdEspecialidad, $IdTipoServicio, $soloTipoSexo, $maximaEdad, $codigoServicioSEM, $ubicacionSEM, $codigoServicioHIS, $CostoCeroCE, $minimaEdad, $Triaje, $EsObservacionEmergencia, $UsaModuloNinoSano, $UsaModuloMaterno, $UsaGalenHos, $TipoEdad, $UsaFUA, $codigoServicioSuSalud, $codigoServicioFUA, $FuaTipoAnexo2015, $MaxCuposCitasAdelantadas, $MaxCuposAdicionales, $MaxCuposCitasHoySIS, $MaxCuposCitasAdelandatasSIS, $usaNacimiento, $emergenciaCorrelativo, $NoUsaMensajeTexto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtenIntePlanSuplementoPacienteEliminar($IdPlanSuplementoPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanSuplementoPacienteEliminar ?,?", [$IdPlanSuplementoPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function LlenaListBoxConTablaMensajesEnVentana($Ventana) { 
		$data = self::DB()->select("EXEC LlenaListBoxConTablaMensajesEnVentana ?", [$Ventana]); 
		return $data; 
	}

	public static function NotaCreditoDebitoSeleccionarPorIdComprobante($IdComprobantePago) { 
		$data = self::DB()->select("EXEC NotaCreditoDebitoSeleccionarPorIdComprobante ?", [$IdComprobantePago]); 
		return $data; 
	}

	public static function HistoriasClinicasAgregar($IdTipoNumeracionAnterior, $NroHistoriaClinicaAnterior, $IdTipoNumeracion, $NroHistoriaClinica, $FechaCreacion, $FechaPasoAPasivo, $IdTipoHistoria, $IdEstadoHistoria, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC HistoriasClinicasAgregar ?,?,?,?,?,?,?,?,?,?", [$IdTipoNumeracionAnterior, $NroHistoriaClinicaAnterior, $IdTipoNumeracion, $NroHistoriaClinica, $FechaCreacion, $FechaPasoAPasivo, $IdTipoHistoria, $IdEstadoHistoria, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionObtenerCuentasAtencionPorHistoriaClinicaV2($NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionObtenerCuentasAtencionPorHistoriaClinicaV2 ?", [$NroHistoriaClinica]); 
		return $data; 
	}

	public static function CQxInduccionAnestesiaListar($idordenoperatoriamq) { 
		$data = self::DB()->select("EXEC CQxInduccionAnestesiaListar ?", [$idordenoperatoriamq]); 
		return $data; 
	}

	public static function AuditoriaFiltrarCitasPorIdAtencion($idAtencion, $idListItem) { 
		$data = self::DB()->select("EXEC AuditoriaFiltrarCitasPorIdAtencion ?,?", [$idAtencion, $idListItem]); 
		return $data; 
	}

	public static function AtencionesXidPaciente($lnIdPaciente) { 
		$data = self::DB()->select("EXEC AtencionesXidPaciente ?", [$lnIdPaciente]); 
		return $data; 
	}

	public static function ProveedoresModificar($idProveedor, $Ruc, $RazonSocial, $email, $direccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProveedoresModificar ?,?,?,?,?,?", [$idProveedor, $Ruc, $RazonSocial, $email, $direccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SP_CQx_PacienteSeleccionarPorId($IdPaciente) { 
		$data = self::DB()->select("EXEC SP_CQx_PacienteSeleccionarPorId ?", [$IdPaciente]); 
		return $data; 
	}

	public static function TiposFinanciamientoSegunFiltro($lcFiltro) { 
		$data = self::DB()->select("EXEC TiposFinanciamientoSegunFiltro ?", [$lcFiltro]); 
		return $data; 
	}

	public static function CajaReembolsoActualizaFarmaciaActualizaServicio($ReembolsoPagadoFarmacia, $IdOrdenPago, $IdOrden, $ReembolsoPagadoServicio, $IdProductoFarmacia, $IdProductoServicio) { 
		$data = self::DB()->select("EXEC CajaReembolsoActualizaFarmaciaActualizaServicio ?,?,?,?,?,?", [$ReembolsoPagadoFarmacia, $IdOrdenPago, $IdOrden, $ReembolsoPagadoServicio, $IdProductoFarmacia, $IdProductoServicio]); 
		return $data; 
	}

	public static function farmMovimientoSeleccionarPorIdAlmacenDestino($idAlmacenDestino) { 
		$data = self::DB()->select("EXEC farmMovimientoSeleccionarPorIdAlmacenDestino ?", [$idAlmacenDestino]); 
		return $data; 
	}

	public static function EspecialidadMedicoValidaEliminar($IdMedico, $IdEspecialidad) { 
		$data = self::DB()->select("EXEC EspecialidadMedicoValidaEliminar ?,?", [$IdMedico, $IdEspecialidad]); 
		return $data; 
	}

	public static function ConstanciasTipoModificar($idTipoConstancia, $NombreConstancia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ConstanciasTipoModificar ?,?,?", [$idTipoConstancia, $NombreConstancia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ArchiveroServicioXidEmpleado($lIdEmpleado) { 
		$data = self::DB()->select("EXEC ArchiveroServicioXidEmpleado ?", [$lIdEmpleado]); 
		return $data; 
	}

	public static function FactCatalogoServiciosSubGrupoAgregar($Codigo, $IdServicioGrupo, $Descripcion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosSubGrupoAgregar ?,?,?,?", [$Codigo, $IdServicioGrupo, $Descripcion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function PacientesSeleccionarMujeresEdadFertil($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarMujeresEdadFertil ?", [$anioCreacion]); 
		return $data; 
	}

	public static function AtenInteGrupoModificar($IdAtenInteGrupo, $AtencionIntegralGrupo, $DesdeAnio, $DesdeMes, $DesdeDia, $HastaAnio, $HastaMes, $HastaDia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenInteGrupoModificar ?,?,?,?,?,?,?,?,?", [$IdAtenInteGrupo, $AtencionIntegralGrupo, $DesdeAnio, $DesdeMes, $DesdeDia, $HastaAnio, $HastaMes, $HastaDia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProProcedimientosEliminar($IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $IdProducto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProProcedimientosEliminar ?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $IdProducto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function His_ExportaDAtosAlHIS($IdMesElegido, $Anio) { 
		$data = self::DB()->select("EXEC His_ExportaDAtosAlHIS ?,?", [$IdMesElegido, $Anio]); 
		return $data; 
	}

	public static function farmAlmacenAgregar($idAlmacen, $descripcion, $idTipoLocales, $idTipoSuministro, $idEstado, $codigoSISMED, $regenerarDias, $regenerarHora, $regenerarEstado, $esUnidosis, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC farmAlmacenAgregar ?,?,?,?,?,?,?,?,?,?,?", [$idAlmacen, $descripcion, $idTipoLocales, $idTipoSuministro, $idEstado, $codigoSISMED, $regenerarDias, $regenerarHora, $regenerarEstado, $esUnidosis, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionServiciosAgregarV2($IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv) { 
		$data = self::DB()->select("EXEC FacturacionServiciosAgregarV2 ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdOrden, $IdUsuarioAutorizaSeguro, $IdUsuarioAutorizaPendiente, $IdUsuarioAutorizaDevolucion, $IdCajero, $FechaAutorizaSeguro, $FechaAutorizaPendiente, $FechaAutorizaDevolucion, $FechaCajero, $IdAtencion, $IdUsuarioAuditoria, $ImporteSIS, $ImporteEXO, $IdUsuarioAutorizaEXO, $FechaAutorizaEXO, $ImporteSOAT, $TotalPagar, $cantidadSIS, $precioSIS, $cantidadSOAT, $precioSOAT, $cantidadPagar, $cantidadDev, $FechaAutorizaConv, $cantidadConv, $precConv, $ImporteConv]); 
		return $data; 
	}

	public static function CajaCajaEliminar($IdCaja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaCajaEliminar ?,?", [$IdCaja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ServiciosActualizaIdEstancia() { 
		$data = self::DB()->select("EXEC ServiciosActualizaIdEstancia ", []); 
		return $data; 
	}

	public static function AtenIntePlanSuplementoPacienteAgregar($IdPlanIntegralPaciente, $IdPlanAtencion, $IdProducto, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AtenIntePlanSuplementoPacienteAgregar ?,?,?,?,?,?,?,?,?,?", [$IdPlanIntegralPaciente, $IdPlanAtencion, $IdProducto, $IdAtenInteItemPlan, $FechaProgramada, $FechaEjecucion, $NumeroDosis, $IdAtencion, $IdEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasBloqueadasSeleccionarTodas() { 
		$data = self::DB()->select("EXEC CitasBloqueadasSeleccionarTodas ", []); 
		return $data; 
	}

	public static function FactOrdenServicioPagosXIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosXIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function HistoriasClinicasActualizarNroHistoriaClinica($NroHistoriaNew, $NroHistoriaActual) { 
		$data = self::DB()->select("EXEC HistoriasClinicasActualizarNroHistoriaClinica ?,?", [$NroHistoriaNew, $NroHistoriaActual]); 
		return $data; 
	}

	public static function FactOrdenServicioSeleccionarSoloAdmisionCE($IdAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioSeleccionarSoloAdmisionCE ?", [$IdAtencion]); 
		return $data; 
	}

	public static function CQxChequeoEnfermeriaPreOperatoriaCabAgregar($IdChequeoEnfermeriaPreOperatoria, $IdProgramacion, $IdOOpMQ, $Peso, $Talla, $ICM, $IdUsuario, $Estacion, $SI, $NO, $NO_APLICA, $Observacion) { 
		$data = self::DB()->select("EXEC CQxChequeoEnfermeriaPreOperatoriaCabAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$IdChequeoEnfermeriaPreOperatoria, $IdProgramacion, $IdOOpMQ, $Peso, $Talla, $ICM, $IdUsuario, $Estacion, $SI, $NO, $NO_APLICA, $Observacion]); 
		return $data; 
	}

	public static function AuditoriaEliminar($IdAuditoria, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC AuditoriaEliminar ?,?", [$IdAuditoria, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function atencionesXIdCuentaAtencion($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC atencionesXIdCuentaAtencion ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function ProveedoresEliminar($idProveedor, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProveedoresEliminar ?,?", [$idProveedor, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactCatalogoServiciosModificar($IdServicioSubGrupo, $IdPartida, $IdCentroCosto, $IdServicioSubSeccion, $IdServicioSeccion, $IdServicioGrupo, $Nombre, $Codigo, $IdProducto, $EsCPT, $NombreMINSA, $idEstado, $codigoSIS, $LabResultadoAutomatico, $idProveedor, $equipoCodigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FactCatalogoServiciosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdServicioSubGrupo, $IdPartida, $IdCentroCosto, $IdServicioSubSeccion, $IdServicioSeccion, $IdServicioGrupo, $Nombre, $Codigo, $IdProducto, $EsCPT, $NombreMINSA, $idEstado, $codigoSIS, $LabResultadoAutomatico, $idProveedor, $equipoCodigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ProcedimientosPorAtencionSeleccionarPorId($IdFacturacionProcedimiento) { 
		$data = self::DB()->select("EXEC ProcedimientosPorAtencionSeleccionarPorId ?", [$IdFacturacionProcedimiento]); 
		return $data; 
	}

	public static function CajaComprobantesPagoXnroSerieYDocumentoFechas($FechaIni, $fechaFin) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXnroSerieYDocumentoFechas ?,?", [$FechaIni, $fechaFin]); 
		return $data; 
	}

	public static function farmMovimientoSeleccionarPorId($MovNumero, $MovTipo) { 
		$data = self::DB()->select("EXEC farmMovimientoSeleccionarPorId ?,?", [$MovNumero, $MovTipo]); 
		return $data; 
	}

	public static function FacturacionCuentasAtencionPendientePagoSeguro($IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente) { 
		$data = self::DB()->select("EXEC FacturacionCuentasAtencionPendientePagoSeguro ?,?,?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria, $lcHoraCierre, $lnDeudaPendiente]); 
		return $data; 
	}

	public static function ConstanciasTipoEliminar($idTipoConstancia, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ConstanciasTipoEliminar ?,?", [$idTipoConstancia, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ArchiveroServicioSeleccionarPorId($IdArchivero) { 
		$data = self::DB()->select("EXEC ArchiveroServicioSeleccionarPorId ?", [$IdArchivero]); 
		return $data; 
	}

	public static function FactOrdenesBienesXimporteExoneradoMayorAcero($IdEmpleado, $FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC FactOrdenesBienesXimporteExoneradoMayorAcero ?,?,?", [$IdEmpleado, $FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FactPartidasPresupuestalesXidentificador($IdPartidaPresupuestal) { 
		$data = self::DB()->select("EXEC FactPartidasPresupuestalesXidentificador ?", [$IdPartidaPresupuestal]); 
		return $data; 
	}

	public static function PacientesSeleccionarMenores1anio($anioCreacion) { 
		$data = self::DB()->select("EXEC PacientesSeleccionarMenores1anio ?", [$anioCreacion]); 
		return $data; 
	}

	public static function ListbarGruposSeleccionarPorId($IdListGrupo) { 
		$data = self::DB()->select("EXEC ListbarGruposSeleccionarPorId ?", [$IdListGrupo]); 
		return $data; 
	}

	public static function ProProcedimientosAgregar($IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $IdProducto, $IdResultado, $labConfHIS, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProProcedimientosAgregar ?,?,?,?,?,?,?,?", [$IdPrograma, $IdProCabecera, $IdControl, $IdDiagnostico, $IdProducto, $IdResultado, $labConfHIS, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CQxOrdenOperatoriaEliminar($IdOrdenOperatoria) { 
		$data = self::DB()->select("EXEC CQxOrdenOperatoriaEliminar ?", [$IdOrdenOperatoria]); 
		return $data; 
	}

	public static function ProCatalogoControlesPorIdPrograma($IdPrograma) { 
		$data = self::DB()->select("EXEC ProCatalogoControlesPorIdPrograma ?", [$IdPrograma]); 
		return $data; 
	}

	public static function FacturacionServiciosAgregarServicio($FechaAutorizaSeguro, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $FechaAutorizaPendiente, $IdAtencion, $IdEmpAutorizaPendiente, $IdEmpAutorizaSeguro, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionServiciosAgregarServicio ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$FechaAutorizaSeguro, $IdProducto, $Cantidad, $IdEstadoFacturacion, $IdFuenteFinanciamiento, $IdTipoFinanciamiento, $FechaAutorizaPendiente, $IdAtencion, $IdEmpAutorizaPendiente, $IdEmpAutorizaSeguro, $IdServicioInternamiento, $IdComprobantePago, $IdPuntoCarga, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaCajaAgregar($Descripcion, $Codigo, $LoginPc, $ImpresoraDefault, $Impresora2, $SerieImpresoraDefault, $SerieImpresora2, $idTipoComprobante, $FormatoImp2Cinta, $FormatoImpDefaultCinta, $IdTipoComprobante2, $idPartida, $idCentroCosto, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CajaCajaAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$Descripcion, $Codigo, $LoginPc, $ImpresoraDefault, $Impresora2, $SerieImpresoraDefault, $SerieImpresora2, $idTipoComprobante, $FormatoImp2Cinta, $FormatoImpDefaultCinta, $IdTipoComprobante2, $idPartida, $idCentroCosto, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FacturacionCatalogoPaquetesAgregar($idFactPaquete, $idPuntoCarga, $idEspecialidadServicio, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC FacturacionCatalogoPaquetesAgregar ?,?,?,?,?,?,?,?", [$idFactPaquete, $idPuntoCarga, $idEspecialidadServicio, $idProducto, $Cantidad, $Precio, $Importe, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenServicioPagosPorIdAtencion($idAtencion) { 
		$data = self::DB()->select("EXEC FactOrdenServicioPagosPorIdAtencion ?", [$idAtencion]); 
		return $data; 
	}

	public static function CitasBloqueadasSeleccionarPorId($IdCitaBloqueada) { 
		$data = self::DB()->select("EXEC CitasBloqueadasSeleccionarPorId ?", [$IdCitaBloqueada]); 
		return $data; 
	}

	public static function DevuelveMovimientoEnLabImaFar($idOrdenPago, $idTipoOrden, $idCuenta) { 
		$data = self::DB()->select("EXEC DevuelveMovimientoEnLabImaFar ?,?,?", [$idOrdenPago, $idTipoOrden, $idCuenta]); 
		return $data; 
	}

	public static function CQxAntecedentesDatosAdicionalesModificar($IdPaciente, $Alergias, $EnfermedadActual, $AntecedenteFamiliares, $Otros, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CQxAntecedentesDatosAdicionalesModificar ?,?,?,?,?,?,?,?,?,?", [$IdPaciente, $Alergias, $EnfermedadActual, $AntecedenteFamiliares, $Otros, $EstadoReg, $IdUsuario, $Estacion, $FechaReg, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function FactOrdenesServicioSeleccionarPorId($IdOrden) { 
		$data = self::DB()->select("EXEC FactOrdenesServicioSeleccionarPorId ?", [$IdOrden]); 
		return $data; 
	}

	public static function CQxChequeoCirujanoDetSeleccionarPorId($IdChequeoCirujanoDet) { 
		$data = self::DB()->select("EXEC CQxChequeoCirujanoDetSeleccionarPorId ?", [$IdChequeoCirujanoDet]); 
		return $data; 
	}

	public static function AtenInteItemPlanDesarrolloSeleccionarPorId($IdItemPlanDesarrollo) { 
		$data = self::DB()->select("EXEC AtenInteItemPlanDesarrolloSeleccionarPorId ?", [$IdItemPlanDesarrollo]); 
		return $data; 
	}

	public static function AtencionesXidAtencionCondicionAlta($ml_dCondicionAlta, $ml_idAtencion) { 
		$data = self::DB()->select("EXEC AtencionesXidAtencionCondicionAlta ?,?", [$ml_dCondicionAlta, $ml_idAtencion]); 
		return $data; 
	}

	public static function ProveedoresAgregar($Ruc, $RazonSocial, $email, $direccion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProveedoresAgregar ?,?,?,?,?", [$Ruc, $RazonSocial, $email, $direccion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function HIS_PacientesFiltraPorNroDocumentoYtipo($nroDocumento, $idDocIdentidad) { 
		$data = self::DB()->select("EXEC HIS_PacientesFiltraPorNroDocumentoYtipo ?,?", [$nroDocumento, $idDocIdentidad]); 
		return $data; 
	}

	public static function ProcedimientosPorAtencionModificar($IdDetalleProducto, $IdMedico, $IdServicio, $IdCuentaAtencion, $IdFacturacionProcedimiento, $HoraRealizacion, $FechaRealizacion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC ProcedimientosPorAtencionModificar ?,?,?,?,?,?,?,?", [$IdDetalleProducto, $IdMedico, $IdServicio, $IdCuentaAtencion, $IdFacturacionProcedimiento, $HoraRealizacion, $FechaRealizacion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CajaComprobantesPagoXnroSerieYDocumento($NroSerie, $NroDocumento) { 
		$data = self::DB()->select("EXEC CajaComprobantesPagoXnroSerieYDocumento ?,?", [$NroSerie, $NroDocumento]); 
		return $data; 
	}

}
