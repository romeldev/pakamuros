<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ProcedureEXT
{
	public static function DB() {
		return DB::connection('sqlsrv_sigh_externa');
	}

	public static function sisFuaAtencionUltimoCorrelativo() { 
		$data = self::DB()->select("EXEC sisFuaAtencionUltimoCorrelativo ", []); 
		return $data; 
	}

	public static function SisFuaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC SisFuaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SisFuaSeleccionarPorId($FuaDisa) { 
		$data = self::DB()->select("EXEC SisFuaSeleccionarPorId ?", [$FuaDisa]); 
		return $data; 
	}

	public static function SisFuaResumenSeleccionarPorId($idResumen) { 
		$data = self::DB()->select("EXEC SisFuaResumenSeleccionarPorId ?", [$idResumen]); 
		return $data; 
	}

	public static function SisFuaResumenModificar($idResumen, $Anio, $Mes, $NroEnvio, $NomPaquete, $VersionGTI, $CantFilATE, $CantFilSMI, $CantFilDIA, $CantFilMED, $CantFilINS, $CantFilPRO, $CantFilUSU, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaResumenModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idResumen, $Anio, $Mes, $NroEnvio, $NomPaquete, $VersionGTI, $CantFilATE, $CantFilSMI, $CantFilDIA, $CantFilMED, $CantFilINS, $CantFilPRO, $CantFilUSU, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaResumenEliminar($idResumen, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaResumenEliminar ?,?", [$idResumen, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaResumenAgregar($Anio, $Mes, $NroEnvio, $NomPaquete, $VersionGTI, $CantFilATE, $CantFilSMI, $CantFilDIA, $CantFilMED, $CantFilINS, $CantFilPRO, $CantFilUSU, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaResumenAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$Anio, $Mes, $NroEnvio, $NomPaquete, $VersionGTI, $CantFilATE, $CantFilSMI, $CantFilDIA, $CantFilMED, $CantFilINS, $CantFilPRO, $CantFilUSU, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaModificar($FuaDisa, $FuaLote, $FuaNumeroInicial, $FuaNumeroFinal, $FuaUltimoGenerado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaModificar ?,?,?,?,?,?", [$FuaDisa, $FuaLote, $FuaNumeroInicial, $FuaNumeroFinal, $FuaUltimoGenerado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaEstadosTramaSeleccionarPorTabla($Tabla) { 
		$data = self::DB()->select("EXEC SisFuaEstadosTramaSeleccionarPorTabla ?", [$Tabla]); 
		return $data; 
	}

	public static function SisFuaEstadosTramaSeleccionarPorId($Id) { 
		$data = self::DB()->select("EXEC SisFuaEstadosTramaSeleccionarPorId ?", [$Id]); 
		return $data; 
	}

	public static function SisFuaEstadosTramaModificar($Id, $Tabla, $Campo, $Estado, $CampoCondicion, $Valor, $Obligatorio, $Formato, $Observaciones, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaEstadosTramaModificar ?,?,?,?,?,?,?,?,?,?", [$Id, $Tabla, $Campo, $Estado, $CampoCondicion, $Valor, $Obligatorio, $Formato, $Observaciones, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaEstadosTramaEliminar($Id, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaEstadosTramaEliminar ?,?", [$Id, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaEstadosTramaAgregar($Tabla, $Campo, $Estado, $CampoCondicion, $Valor, $Obligatorio, $Formato, $Observaciones, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaEstadosTramaAgregar ?,?,?,?,?,?,?,?,?", [$Tabla, $Campo, $Estado, $CampoCondicion, $Valor, $Obligatorio, $Formato, $Observaciones, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaUsuarioSeleccionarPorId($idUsuario) { 
		$data = self::DB()->select("EXEC SisFuaUsuarioSeleccionarPorId ?", [$idUsuario]); 
		return $data; 
	}

	public static function SisFuaUsuarioSeleccionarPorDNI($dni) { 
		$data = self::DB()->select("EXEC SisFuaUsuarioSeleccionarPorDNI ?", [$dni]); 
		return $data; 
	}

	public static function SisFuaUsuarioModificar($idUsuario, $DNI, $TipoDoc, $ApellidoPat, $ApellidoMat, $PrimerNombre, $SegundoNombre, $NroEnvio, $Periodo, $Mes, $CodigoEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaUsuarioModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$idUsuario, $DNI, $TipoDoc, $ApellidoPat, $ApellidoMat, $PrimerNombre, $SegundoNombre, $NroEnvio, $Periodo, $Mes, $CodigoEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaUsuarioEliminar($idUsuario, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaUsuarioEliminar ?,?", [$idUsuario, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaUsuarioAgregar($DNI, $TipoDoc, $ApellidoPat, $ApellidoMat, $PrimerNombre, $SegundoNombre, $NroEnvio, $Periodo, $Mes, $CodigoEstablecimiento, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaUsuarioAgregar ?,?,?,?,?,?,?,?,?,?,?", [$DNI, $TipoDoc, $ApellidoPat, $ApellidoMat, $PrimerNombre, $SegundoNombre, $NroEnvio, $Periodo, $Mes, $CodigoEstablecimiento, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TriajeListarVariableTodos() { 
		$data = self::DB()->select("EXEC TriajeListarVariableTodos ", []); 
		return $data; 
	}

	public static function TriajeListarVariableAntropometricas() { 
		$data = self::DB()->select("EXEC TriajeListarVariableAntropometricas ", []); 
		return $data; 
	}

	public static function TriajeValorNormalesSegunParamtros($EdadInicialEnDia, $SexoPaciente, $FechaVigencia, $EstadoPaciente) { 
		$data = self::DB()->select("EXEC TriajeValorNormalesSegunParamtros ?,?,?,?", [$EdadInicialEnDia, $SexoPaciente, $FechaVigencia, $EstadoPaciente]); 
		return $data; 
	}

	public static function TriajeExcepcionesSeleccionarTodos() { 
		$data = self::DB()->select("EXEC TriajeExcepcionesSeleccionarTodos ", []); 
		return $data; 
	}

	public static function TriajeExcepcionesSeleccionarPorId($IdTriajeExcepciones) { 
		$data = self::DB()->select("EXEC TriajeExcepcionesSeleccionarPorId ?", [$IdTriajeExcepciones]); 
		return $data; 
	}

	public static function TriajeExcepcionesModificar($IdTriajeExcepciones, $IdTriajeVariable, $EdadInicialEnDia, $EdadFinalEnDia, $EsDatoObligatorio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeExcepcionesModificar ?,?,?,?,?,?", [$IdTriajeExcepciones, $IdTriajeVariable, $EdadInicialEnDia, $EdadFinalEnDia, $EsDatoObligatorio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TriajeExcepcionesEliminar($IdTriajeExcepciones, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeExcepcionesEliminar ?,?", [$IdTriajeExcepciones, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function TriajeExcepcionesAgregar($IdTriajeVariable, $EdadInicialEnDia, $EdadFinalEnDia, $EsDatoObligatorio, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC TriajeExcepcionesAgregar ?,?,?,?,?", [$IdTriajeVariable, $EdadInicialEnDia, $EdadFinalEnDia, $EsDatoObligatorio, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function sisFuaAtencionSMIxRangoDeCuentas($lnIdCuentaInicial, $lnIdCuentaFinal) { 
		$data = self::DB()->select("EXEC sisFuaAtencionSMIxRangoDeCuentas ?,?", [$lnIdCuentaInicial, $lnIdCuentaFinal]); 
		return $data; 
	}

	public static function SisFuaAtencionSMIxIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionSMIxIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function SisFuaAtencionSMISeleccionarPorId($id) { 
		$data = self::DB()->select("EXEC SisFuaAtencionSMISeleccionarPorId ?", [$id]); 
		return $data; 
	}

	public static function SisFuaAtencionSMIModificar($id, $idCuentaAtencion, $IntervencionesPreventivas, $Valor, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionSMIModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$id, $idCuentaAtencion, $IntervencionesPreventivas, $Valor, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionSMIEliminarIdCuentaAtencion($idCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionSMIEliminarIdCuentaAtencion ?,?", [$idCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionSMIEliminar($id, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionSMIEliminar ?,?", [$id, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionSMIAgregar($idCuentaAtencion, $IntervencionesPreventivas, $Valor, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionSMIAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idCuentaAtencion, $IntervencionesPreventivas, $Valor, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function sisFuaAtencionPROxRangoDeCuentas($lnIdCuentaInicial, $lnIdCuentaFinal) { 
		$data = self::DB()->select("EXEC sisFuaAtencionPROxRangoDeCuentas ?,?", [$lnIdCuentaInicial, $lnIdCuentaFinal]); 
		return $data; 
	}

	public static function SisFuaAtencionPROxIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionPROxIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function SisFuaAtencionPROSeleccionarPorId($id) { 
		$data = self::DB()->select("EXEC SisFuaAtencionPROSeleccionarPorId ?", [$id]); 
		return $data; 
	}

	public static function SisFuaAtencionPROModificar($id, $idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEjecutada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $Resultado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionPROModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$id, $idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEjecutada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $Resultado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionPROEliminarIdCuentaAtencion($IdCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionPROEliminarIdCuentaAtencion ?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionPROEliminar($id, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionPROEliminar ?,?", [$id, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionPROAgregar($idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEjecutada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $Resultado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionPROAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEjecutada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $Resultado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionPRO_limpiaCantidadEjecutada($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionPRO_limpiaCantidadEjecutada ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function sisFuaAtencionMEDxRangoDeCuentas($lnIdCuentaInicial, $lnIdCuentaFinal) { 
		$data = self::DB()->select("EXEC sisFuaAtencionMEDxRangoDeCuentas ?,?", [$lnIdCuentaInicial, $lnIdCuentaFinal]); 
		return $data; 
	}

	public static function SisFuaAtencionMEDxIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionMEDxIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function SisFuaAtencionMEDSeleccionarPorId($id) { 
		$data = self::DB()->select("EXEC SisFuaAtencionMEDSeleccionarPorId ?", [$id]); 
		return $data; 
	}

	public static function HGJ_SP_VERIFICAR_INTEGRIDAD_SisFuaUPServiciosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC HGJ_SP_VERIFICAR_INTEGRIDAD_SisFuaUPServiciosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SisFuaAtencionMEDModificar($id, $idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionMEDModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$id, $idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionMEDEliminarIdCuentaAtencion($idCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionMEDEliminarIdCuentaAtencion ?,?", [$idCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionMEDEliminar($id, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionMEDEliminar ?,?", [$id, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionMEDAgregar($idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionMEDAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idTablaDx, $idCuentaAtencion, $Codigo, $DxNumero, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function sisFuaAtencionINSxRangoDeCuentas($lnIdCuentaInicial, $lnIdCuentaFinal) { 
		$data = self::DB()->select("EXEC sisFuaAtencionINSxRangoDeCuentas ?,?", [$lnIdCuentaInicial, $lnIdCuentaFinal]); 
		return $data; 
	}

	public static function SisFuaAtencionINSxIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionINSxIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function SisFuaAtencionINSSeleccionarPorId($id) { 
		$data = self::DB()->select("EXEC SisFuaAtencionINSSeleccionarPorId ?", [$id]); 
		return $data; 
	}

	public static function SisFuaAtencionINSModificar($id, $idTablaDx, $idCuentaAtencion, $DxNumero, $Codigo, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionINSModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$id, $idTablaDx, $idCuentaAtencion, $DxNumero, $Codigo, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionINSEliminarIdCuentaAtencion($IdCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionINSEliminarIdCuentaAtencion ?,?", [$IdCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionINSEliminar($id, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionINSEliminar ?,?", [$id, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionINSAgregar($idTablaDx, $idCuentaAtencion, $DxNumero, $Codigo, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionINSAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idTablaDx, $idCuentaAtencion, $DxNumero, $Codigo, $CantidadPrescrita, $CantidadEntregada, $PrecioUnitario, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionINS_MED_limpiaCantidadEntregada($IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionINS_MED_limpiaCantidadEntregada ?", [$IdCuentaAtencion]); 
		return $data; 
	}

	public static function sisFuaAtencionDIAxRangoDeCuentas($lnIdCuentaInicial, $lnIdCuentaFinal) { 
		$data = self::DB()->select("EXEC sisFuaAtencionDIAxRangoDeCuentas ?,?", [$lnIdCuentaInicial, $lnIdCuentaFinal]); 
		return $data; 
	}

	public static function SisFuaAtencionDIAxIdCuentaAtencion($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionDIAxIdCuentaAtencion ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function SisFuaAtencionDIASeleccionarPorId($id) { 
		$data = self::DB()->select("EXEC SisFuaAtencionDIASeleccionarPorId ?", [$id]); 
		return $data; 
	}

	public static function SisFuaAtencionDIAModificar($id, $idCuentaAtencion, $DxNumero, $DxTipoIE, $DxCodigo, $DxTipoDPR, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionDIAModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$id, $idCuentaAtencion, $DxNumero, $DxTipoIE, $DxCodigo, $DxTipoDPR, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaUPServiciosSeleccionarTodos() { 
		$data = self::DB()->select("EXEC SisFuaUPServiciosSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SisFuaAtencionDIAEliminarIdCuentaAtencion($idCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionDIAEliminarIdCuentaAtencion ?,?", [$idCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionDIAEliminar($id, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionDIAEliminar ?,?", [$id, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionDIAAgregar($idCuentaAtencion, $DxNumero, $DxTipoIE, $DxCodigo, $DxTipoDPR, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionDIAAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idCuentaAtencion, $DxNumero, $DxTipoIE, $DxCodigo, $DxTipoDPR, $CabDniUsuarioRegistra, $CabFechaFuaPrimeraVez, $CabEstado, $CabNroEnvioAlSIS, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $FuaDisa, $FuaLote, $FuaNumero, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function sp_upgraddiagrams() { 
		$data = self::DB()->select("EXEC sp_upgraddiagrams ", []); 
		return $data; 
	}

	public static function sp_helpdiagrams($diagramname, $owner_id) { 
		$data = self::DB()->select("EXEC sp_helpdiagrams ?,?", [$diagramname, $owner_id]); 
		return $data; 
	}

	public static function sp_helpdiagramdefinition($diagramname, $owner_id) { 
		$data = self::DB()->select("EXEC sp_helpdiagramdefinition ?,?", [$diagramname, $owner_id]); 
		return $data; 
	}

	public static function sp_creatediagram($diagramname, $owner_id, $version, $definition) { 
		$data = self::DB()->select("EXEC sp_creatediagram ?,?,?,?", [$diagramname, $owner_id, $version, $definition]); 
		return $data; 
	}

	public static function sp_renamediagram($diagramname, $owner_id, $new_diagramname) { 
		$data = self::DB()->select("EXEC sp_renamediagram ?,?,?", [$diagramname, $owner_id, $new_diagramname]); 
		return $data; 
	}

	public static function sp_alterdiagram($diagramname, $owner_id, $version, $definition) { 
		$data = self::DB()->select("EXEC sp_alterdiagram ?,?,?,?", [$diagramname, $owner_id, $version, $definition]); 
		return $data; 
	}

	public static function sp_dropdiagram($diagramname, $owner_id) { 
		$data = self::DB()->select("EXEC sp_dropdiagram ?,?", [$diagramname, $owner_id]); 
		return $data; 
	}

	public static function SisFiltraPacientesAtendidos($filtro) { 
		$data = self::DB()->select("EXEC SisFiltraPacientesAtendidos ?", [$filtro]); 
		return $data; 
	}

	public static function CitasWebCuposCrearCitaWeb($idFuenteFinanciamiento, $idPaciente, $idServicio, $idMedico, $Fecha, $horaInicio) { 
		$data = self::DB()->select("EXEC CitasWebCuposCrearCitaWeb ?,?,?,?,?,?", [$idFuenteFinanciamiento, $idPaciente, $idServicio, $idMedico, $Fecha, $horaInicio]); 
		return $data; 
	}

	public static function SisFiltraPacientesAfiliados($filtro) { 
		$data = self::DB()->select("EXEC SisFiltraPacientesAfiliados ?", [$filtro]); 
		return $data; 
	}

	public static function CompruebaDatos($Tabla, $Campo, $Valor) { 
		$data = self::DB()->select("EXEC CompruebaDatos ?,?,?", [$Tabla, $Campo, $Valor]); 
		return $data; 
	}

	public static function MovimientosHistoriaClinicaNoLlegaAlArchivoClinico($FechaInicio, $FechaFin) { 
		$data = self::DB()->select("EXEC MovimientosHistoriaClinicaNoLlegaAlArchivoClinico ?,?", [$FechaInicio, $FechaFin]); 
		return $data; 
	}

	public static function FUA_CambioDeAnio() { 
		$data = self::DB()->select("EXEC FUA_CambioDeAnio ", []); 
		return $data; 
	}

	public static function HistoriasSolicitadasNOexistentes() { 
		$data = self::DB()->select("EXEC HistoriasSolicitadasNOexistentes ", []); 
		return $data; 
	}

	public static function SisFiliacionesSeleccionarPorIdSiaSis($idSiasis, $codigo) { 
		$data = self::DB()->select("EXEC SisFiliacionesSeleccionarPorIdSiaSis ?,?", [$idSiasis, $codigo]); 
		return $data; 
	}

	public static function FuaDefaultsCptFarmaciaSeleccionarTodos() { 
		$data = self::DB()->select("EXEC FuaDefaultsCptFarmaciaSeleccionarTodos ", []); 
		return $data; 
	}

	public static function SisFuaAtencionFuasPorCuenta($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionFuasPorCuenta ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function FuaActualizarFuaTipoAnexo2015($FuaTipoAnexo2015, $IdCuentaAtencion) { 
		$data = self::DB()->select("EXEC FuaActualizarFuaTipoAnexo2015 ?,?", [$FuaTipoAnexo2015, $IdCuentaAtencion]); 
		return $data; 
	}

	public static function Fua2015conNULLenFuaTipoAnexo2015() { 
		$data = self::DB()->select("EXEC Fua2015conNULLenFuaTipoAnexo2015 ", []); 
		return $data; 
	}

	public static function atencionesCEactualizaHistoria($historia, $historiaNueva) { 
		$data = self::DB()->select("EXEC atencionesCEactualizaHistoria ?,?", [$historia, $historiaNueva]); 
		return $data; 
	}

	public static function FarmMovimientoVentasFiltrarFechasAlmacIdTipoServ($FechaInicio, $FechaFin, $TipoServicioHosp, $IdAlmacen) { 
		$data = self::DB()->select("EXEC FarmMovimientoVentasFiltrarFechasAlmacIdTipoServ ?,?,?,?", [$FechaInicio, $FechaFin, $TipoServicioHosp, $IdAlmacen]); 
		return $data; 
	}

	public static function CitasWebCuposEliminarPorIdCitaBloqueada($IdCitaBloqueada, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasWebCuposEliminarPorIdCitaBloqueada ?,?", [$IdCitaBloqueada, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasWebCuposSeleccionarTodas() { 
		$data = self::DB()->select("EXEC CitasWebCuposSeleccionarTodas ", []); 
		return $data; 
	}

	public static function CitasWebCuposSeleccionarPorIdEstadoCita($idEstadoCitaWeb) { 
		$data = self::DB()->select("EXEC CitasWebCuposSeleccionarPorIdEstadoCita ?", [$idEstadoCitaWeb]); 
		return $data; 
	}

	public static function CitasWebCuposSeleccionarPorIdCitaBloqueada($IdCitaBloqueada) { 
		$data = self::DB()->select("EXEC CitasWebCuposSeleccionarPorIdCitaBloqueada ?", [$IdCitaBloqueada]); 
		return $data; 
	}

	public static function CitasWebCuposSeleccionarPorId($idWeb) { 
		$data = self::DB()->select("EXEC CitasWebCuposSeleccionarPorId ?", [$idWeb]); 
		return $data; 
	}

	public static function CitasWebCuposSeleccionarPorFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC CitasWebCuposSeleccionarPorFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function CitasWebCuposModificarRefCon_x($idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasWebCuposModificarRefCon_x ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InterLabCabeceraAgregar($identificador, $num_orden, $Historia, $PacienteEmail, $PacienteFiliacion, $PacienteId, $PacienteTipoDocumento, $PacienteDocumento, $paciente, $sexo, $fnacimiento, $cama, $dxCodigo, $dx, $medicoDNI, $medico, $servicioCodigo, $fechaHoraMuestra, $idEstado, $medicoColegiatura, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InterLabCabeceraAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$identificador, $num_orden, $Historia, $PacienteEmail, $PacienteFiliacion, $PacienteId, $PacienteTipoDocumento, $PacienteDocumento, $paciente, $sexo, $fnacimiento, $cama, $dxCodigo, $dx, $medicoDNI, $medico, $servicioCodigo, $fechaHoraMuestra, $idEstado, $medicoColegiatura, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasWebCuposModificarRefCon($idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $IdPaciente, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasWebCuposModificarRefCon ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $IdPaciente, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InterLabCabeceraEliminar($identificador, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InterLabCabeceraEliminar ?,?", [$identificador, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasWebCuposModificarDcitas($idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $idPaciente, $refIdEess, $refNumero, $refUPS, $refidDiagnostico, $refMedicoCOLEGIATURA, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasWebCuposModificarDcitas ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $idPaciente, $refIdEess, $refNumero, $refUPS, $refidDiagnostico, $refMedicoCOLEGIATURA, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InterLabCabeceraModificar($identificador, $num_orden, $Historia, $PacienteEmail, $PacienteFiliacion, $PacienteId, $PacienteTipoDocumento, $PacienteDocumento, $paciente, $sexo, $fnacimiento, $cama, $dxCodigo, $dx, $medicoDNI, $medico, $servicioCodigo, $fechaHoraMuestra, $idEstado, $medicoColegiatura, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InterLabCabeceraModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$identificador, $num_orden, $Historia, $PacienteEmail, $PacienteFiliacion, $PacienteId, $PacienteTipoDocumento, $PacienteDocumento, $paciente, $sexo, $fnacimiento, $cama, $dxCodigo, $dx, $medicoDNI, $medico, $servicioCodigo, $fechaHoraMuestra, $idEstado, $medicoColegiatura, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasWebCuposModificar($idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $idPaciente, $refIdEess, $refNumero, $refUPS, $refidDiagnostico, $refMedicoCOLEGIATURA, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasWebCuposModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $idPaciente, $refIdEess, $refNumero, $refUPS, $refidDiagnostico, $refMedicoCOLEGIATURA, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InterLabCabeceraSeleccionarPorId($identificador) { 
		$data = self::DB()->select("EXEC InterLabCabeceraSeleccionarPorId ?", [$identificador]); 
		return $data; 
	}

	public static function CitasWebCuposEliminarPorProgramacion($Fecha, $idMedico, $idTurno, $idServicio) { 
		$data = self::DB()->select("EXEC CitasWebCuposEliminarPorProgramacion ?,?,?,?", [$Fecha, $idMedico, $idTurno, $idServicio]); 
		return $data; 
	}

	public static function InterLabDetalleAgregar($identificador, $cptCodigo, $cpt, $DNI, $FechaHoraResultado, $Grupo, $item, $itemResultado, $itemReferencia, $itemMetodo, $idEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InterLabDetalleAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$identificador, $cptCodigo, $cpt, $DNI, $FechaHoraResultado, $Grupo, $item, $itemResultado, $itemReferencia, $itemMetodo, $idEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasWebCuposEliminarPorFechas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC CitasWebCuposEliminarPorFechas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function InterLabDetalleEliminar($identificador, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InterLabDetalleEliminar ?,?", [$identificador, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasWebCuposEliminar($idWeb, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasWebCuposEliminar ?,?", [$idWeb, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InterLabDetalleModificar($identificador, $cptCodigo, $cpt, $DNI, $FechaHoraResultado, $Grupo, $item, $itemResultado, $itemReferencia, $itemMetodo, $idEstado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InterLabDetalleModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$identificador, $cptCodigo, $cpt, $DNI, $FechaHoraResultado, $Grupo, $item, $itemResultado, $itemReferencia, $itemMetodo, $idEstado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function CitasWebCuposAgregar($idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $idPaciente, $refIdEess, $refNumero, $refUPS, $refidDiagnostico, $refMedicoCOLEGIATURA, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC CitasWebCuposAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idWeb, $Fecha, $idServicio, $idMedico, $HoraInicio, $HoraFinal, $idEstadoCitaWeb, $idCitaBloqueada, $DNI, $ApellidoPaterno, $ApellidoMaterno, $PrimerNombre, $SegundoNombre, $idTipoSexo, $FechaNacimiento, $Ubigeo, $FechaConfirmacion, $HoraConfirmacion, $idFuenteFinanciamiento, $idTurno, $Email, $Telefono, $idPaciente, $refIdEess, $refNumero, $refUPS, $refidDiagnostico, $refMedicoCOLEGIATURA, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InterLabDetalleSeleccionarPorId($identificador) { 
		$data = self::DB()->select("EXEC InterLabDetalleSeleccionarPorId ?", [$identificador]); 
		return $data; 
	}

	public static function CitasNOexistentes() { 
		$data = self::DB()->select("EXEC CitasNOexistentes ", []); 
		return $data; 
	}

	public static function InterLabDetalleActualizar($identificador, $CptCodigo, $idEstado) { 
		$data = self::DB()->select("EXEC InterLabDetalleActualizar ?,?,?", [$identificador, $CptCodigo, $idEstado]); 
		return $data; 
	}

	public static function atencionesCExServicio($lnIdServicioIngreso, $FechaIngreso) { 
		$data = self::DB()->select("EXEC atencionesCExServicio ?,?", [$lnIdServicioIngreso, $FechaIngreso]); 
		return $data; 
	}

	public static function AtencionesCeXnrohistoriaTriaje($ml_NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC AtencionesCeXnrohistoriaTriaje ?", [$ml_NroHistoriaClinica]); 
		return $data; 
	}

	public static function AtencionesCeXnrohistoria($ml_NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC AtencionesCeXnrohistoria ?", [$ml_NroHistoriaClinica]); 
		return $data; 
	}

	public static function atencionesCESeleccionarPorId($idAtencion) { 
		$data = self::DB()->select("EXEC atencionesCESeleccionarPorId ?", [$idAtencion]); 
		return $data; 
	}

	public static function InteroperaPacsAgregar($IdOrden, $cptCodigo, $cpt, $PacienteId, $PacienteNroHistoria, $PacienteIdTipoDocumento, $PacienteDocumento, $Paciente, $PacienteSexo, $PacienteFNacimiento, $medicoDNI, $medico, $fechaHoraMuestra, $EquipoCodigo, $EquipoRuta, $Resultado, $ResultadoFechaHora, $ResultadoDNI, $idEstado, $PuntoCarga, $PacPaterno, $PacMaterno, $PacPrimerNombre, $PacSegundoNombre, $MedPaterno, $MedMaterno, $MedNombres, $FteFinanciamiento, $TipoServicio, $PACS, $LLAVE, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteroperaPacsAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdOrden, $cptCodigo, $cpt, $PacienteId, $PacienteNroHistoria, $PacienteIdTipoDocumento, $PacienteDocumento, $Paciente, $PacienteSexo, $PacienteFNacimiento, $medicoDNI, $medico, $fechaHoraMuestra, $EquipoCodigo, $EquipoRuta, $Resultado, $ResultadoFechaHora, $ResultadoDNI, $idEstado, $PuntoCarga, $PacPaterno, $PacMaterno, $PacPrimerNombre, $PacSegundoNombre, $MedPaterno, $MedMaterno, $MedNombres, $FteFinanciamiento, $TipoServicio, $PACS, $LLAVE, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function atencionesCEModificar($idAtencion, $NroHistoriaClinica, $CitaDniMedicoJamo, $CitaFecha, $CitaMedico, $CitaServicioJamo, $CitaIdServicio, $CitaMotivo, $CitaExamenClinico, $CitaDiagMed, $CitaExClinicos, $CitaTratamiento, $CitaObservaciones, $CitaFechaAtencion, $CitaIdUsuario, $TriajeEdad, $TriajePresion, $TriajeTalla, $TriajeTemperatura, $TriajePeso, $TriajeFecha, $TriajeIdUsuario, $TriajePulso, $TriajeFrecRespiratoria, $CitaAntecedente, $TriajePerimCefalico, $TriajeFrecCardiaca, $TriajeOrigen, $TriajePerimAbdominal, $TriajeSaturacionOxigeno, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC atencionesCEModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idAtencion, $NroHistoriaClinica, $CitaDniMedicoJamo, $CitaFecha, $CitaMedico, $CitaServicioJamo, $CitaIdServicio, $CitaMotivo, $CitaExamenClinico, $CitaDiagMed, $CitaExClinicos, $CitaTratamiento, $CitaObservaciones, $CitaFechaAtencion, $CitaIdUsuario, $TriajeEdad, $TriajePresion, $TriajeTalla, $TriajeTemperatura, $TriajePeso, $TriajeFecha, $TriajeIdUsuario, $TriajePulso, $TriajeFrecRespiratoria, $CitaAntecedente, $TriajePerimCefalico, $TriajeFrecCardiaca, $TriajeOrigen, $TriajePerimAbdominal, $TriajeSaturacionOxigeno, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InteroperaPacsEliminar($IdOrden, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteroperaPacsEliminar ?,?", [$IdOrden, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesCeListaTriaje($IdAtencion, $NroHistoriaClinica) { 
		$data = self::DB()->select("EXEC AtencionesCeListaTriaje ?,?", [$IdAtencion, $NroHistoriaClinica]); 
		return $data; 
	}

	public static function InteroperaPacsModificar($IdOrden, $cptCodigo, $cpt, $PacienteId, $PacienteNroHistoria, $PacienteIdTipoDocumento, $PacienteDocumento, $Paciente, $PacienteSexo, $PacienteFNacimiento, $medicoDNI, $medico, $fechaHoraMuestra, $EquipoCodigo, $EquipoRuta, $Resultado, $ResultadoFechaHora, $ResultadoDNI, $idEstado, $PuntoCarga, $PacPaterno, $PacMaterno, $PacPrimerNombre, $PacSegundoNombre, $MedPaterno, $MedMaterno, $MedNombres, $FteFinanciamiento, $TipoServicio, $PACS, $LLAVE, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteroperaPacsModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$IdOrden, $cptCodigo, $cpt, $PacienteId, $PacienteNroHistoria, $PacienteIdTipoDocumento, $PacienteDocumento, $Paciente, $PacienteSexo, $PacienteFNacimiento, $medicoDNI, $medico, $fechaHoraMuestra, $EquipoCodigo, $EquipoRuta, $Resultado, $ResultadoFechaHora, $ResultadoDNI, $idEstado, $PuntoCarga, $PacPaterno, $PacMaterno, $PacPrimerNombre, $PacSegundoNombre, $MedPaterno, $MedMaterno, $MedNombres, $FteFinanciamiento, $TipoServicio, $PACS, $LLAVE, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function AtencionesCEFiltrarPorPaciente($NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $dni, $idCuentaAtencion, $lcFechaTriaje, $ldFechaTriaje1, $ldFechaTriaje2) { 
		$data = self::DB()->select("EXEC AtencionesCEFiltrarPorPaciente ?,?,?,?,?,?,?,?,?", [$NroHistoriaClinica, $apellidoPaterno, $apellidoMaterno, $primerNombre, $dni, $idCuentaAtencion, $lcFechaTriaje, $ldFechaTriaje1, $ldFechaTriaje2]); 
		return $data; 
	}

	public static function InteroperaPacsSeleccionarPorId($IdOrden) { 
		$data = self::DB()->select("EXEC InteroperaPacsSeleccionarPorId ?", [$IdOrden]); 
		return $data; 
	}

	public static function atencionesCEEliminar($idAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC atencionesCEEliminar ?,?", [$idAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function InteroperaPacsActualizaEstado($IdOrden, $cptCodigo, $idEstado) { 
		$data = self::DB()->select("EXEC InteroperaPacsActualizaEstado ?,?,?", [$IdOrden, $cptCodigo, $idEstado]); 
		return $data; 
	}

	public static function atencionesCEAgregar($idAtencion, $NroHistoriaClinica, $CitaDniMedicoJamo, $CitaFecha, $CitaMedico, $CitaServicioJamo, $CitaIdServicio, $CitaMotivo, $CitaExamenClinico, $CitaDiagMed, $CitaExClinicos, $CitaTratamiento, $CitaObservaciones, $CitaFechaAtencion, $CitaIdUsuario, $TriajeEdad, $TriajePresion, $TriajeTalla, $TriajeTemperatura, $TriajePeso, $TriajeFecha, $TriajeIdUsuario, $TriajePulso, $TriajeFrecRespiratoria, $CitaAntecedente, $TriajePerimCefalico, $TriajeFrecCardiaca, $TriajeOrigen, $TriajePerimAbdominal, $TriajeSaturacionOxigeno, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC atencionesCEAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idAtencion, $NroHistoriaClinica, $CitaDniMedicoJamo, $CitaFecha, $CitaMedico, $CitaServicioJamo, $CitaIdServicio, $CitaMotivo, $CitaExamenClinico, $CitaDiagMed, $CitaExClinicos, $CitaTratamiento, $CitaObservaciones, $CitaFechaAtencion, $CitaIdUsuario, $TriajeEdad, $TriajePresion, $TriajeTalla, $TriajeTemperatura, $TriajePeso, $TriajeFecha, $TriajeIdUsuario, $TriajePulso, $TriajeFrecRespiratoria, $CitaAntecedente, $TriajePerimCefalico, $TriajeFrecCardiaca, $TriajeOrigen, $TriajePerimAbdominal, $TriajeSaturacionOxigeno, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function ActualizaAtencionesCEXNroHistoriaClinica($NroHistoriaNueva, $IdHistoriaClinica) { 
		$data = self::DB()->select("EXEC ActualizaAtencionesCEXNroHistoriaClinica ?,?", [$NroHistoriaNueva, $IdHistoriaClinica]); 
		return $data; 
	}

	public static function SisFuaAgregar($FuaDisa, $FuaLote, $FuaNumeroInicial, $FuaNumeroFinal, $FuaUltimoGenerado, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAgregar ?,?,?,?,?,?", [$FuaDisa, $FuaLote, $FuaNumeroInicial, $FuaNumeroFinal, $FuaUltimoGenerado, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisafilicianesObtenerNombreApellidosPorNroDocumentoYtipo($DocumentoNumero, $DocumentoTipo) { 
		$data = self::DB()->select("EXEC SisafilicianesObtenerNombreApellidosPorNroDocumentoYtipo ?,?", [$DocumentoNumero, $DocumentoTipo]); 
		return $data; 
	}

	public static function InteroperaEquiposAgregar($Codigo, $Marca, $Modelo, $Tipo, $Ruta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteroperaEquiposAgregar ?,?,?,?,?,?", [$Codigo, $Marca, $Modelo, $Tipo, $Ruta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConObtenerCitaMasProxima_x($IdServicio, $Fecha, $IdTurno) { 
		$data = self::DB()->select("EXEC RefConObtenerCitaMasProxima_x ?,?,?", [$IdServicio, $Fecha, $IdTurno]); 
		return $data; 
	}

	public static function InteroperaEquiposEliminar($Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteroperaEquiposEliminar ?,?", [$Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConObtenerCitaMasProxima($IdServicio, $Fecha, $IdTurno) { 
		$data = self::DB()->select("EXEC RefConObtenerCitaMasProxima ?,?,?", [$IdServicio, $Fecha, $IdTurno]); 
		return $data; 
	}

	public static function InteroperaEquiposModificar($Codigo, $Marca, $Modelo, $Tipo, $Ruta, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC InteroperaEquiposModificar ?,?,?,?,?,?", [$Codigo, $Marca, $Modelo, $Tipo, $Ruta, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function RefConListaMedicoConsultorioPorUpsFechaTurno($IdServicio, $Fecha, $IdTurno) { 
		$data = self::DB()->select("EXEC RefConListaMedicoConsultorioPorUpsFechaTurno ?,?,?", [$IdServicio, $Fecha, $IdTurno]); 
		return $data; 
	}

	public static function InteroperaEquiposSeleccionarPorId($Codigo) { 
		$data = self::DB()->select("EXEC InteroperaEquiposSeleccionarPorId ?", [$Codigo]); 
		return $data; 
	}

	public static function RefConConsultarCitas($FechaInicial, $FechaFinal) { 
		$data = self::DB()->select("EXEC RefConConsultarCitas ?,?", [$FechaInicial, $FechaFinal]); 
		return $data; 
	}

	public static function InteroperaEquiposSeleccionarTodos() { 
		$data = self::DB()->select("EXEC InteroperaEquiposSeleccionarTodos ", []); 
		return $data; 
	}

	public static function RefConConsultarCitaConfirmada($IDWebrefcon) { 
		$data = self::DB()->select("EXEC RefConConsultarCitaConfirmada ?", [$IDWebrefcon]); 
		return $data; 
	}

	public static function RecetasConCabeceraYdetalleSoloCpt($IdReceta) { 
		$data = self::DB()->select("EXEC RecetasConCabeceraYdetalleSoloCpt ?", [$IdReceta]); 
		return $data; 
	}

	public static function RecetaDetalleServicioPorIdReceta($idReceta) { 
		$data = self::DB()->select("EXEC RecetaDetalleServicioPorIdReceta ?", [$idReceta]); 
		return $data; 
	}

	public static function RecetaDetalleModificar($idReceta, $idItem, $CantidadPedida, $Precio, $Total, $SaldoEnRegistroReceta, $SaldoEnDespachoReceta, $CantidadDespachada, $idDosisRecetada, $idEstadoDetalle, $MotivoAnulacionMedico, $observaciones, $IdViaAdministracion, $IdUsuarioAuditoria, $WhereIdRecetaItem) { 
		$data = self::DB()->select("EXEC RecetaDetalleModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idReceta, $idItem, $CantidadPedida, $Precio, $Total, $SaldoEnRegistroReceta, $SaldoEnDespachoReceta, $CantidadDespachada, $idDosisRecetada, $idEstadoDetalle, $MotivoAnulacionMedico, $observaciones, $IdViaAdministracion, $IdUsuarioAuditoria, $WhereIdRecetaItem]); 
		return $data; 
	}

	public static function SisFuaAtencionConsultarUltimoNumero($NumeroInicio, $NumeroFinal) { 
		$data = self::DB()->select("EXEC SisFuaAtencionConsultarUltimoNumero ?,?", [$NumeroInicio, $NumeroFinal]); 
		return $data; 
	}

	public static function SisFuaAtencionAgregar($idCuentaAtencion, $FuaDisa, $FuaLote, $FuaNumero, $EstablecimientoCodigoRenaes, $Reconsideracion, $ReconsideracionCodigoDisa, $ReconsideracionLote, $ReconsideracionNroFormato, $FuaComponente, $Situacion, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $CodigoTipoFormato, $OrigenAseguradoInstitucion, $OrigenAseguradoCodigo, $Edad, $GrupoEtareo, $Genero, $FuaAtencion, $FuaCondicionMaterna, $FuaNrohistoria, $FuaConceptoPr, $FuaConceptoPrAutoriz, $FuaConceptoPrMonto, $FuaAtencionFecha, $FuaAtencionHora, $FuaReferidoOrigenCodigoRenaes, $FuaReferidoOrigenNreferencia, $FuaCodigoPrestacion, $FuaPersonalQatiende, $FuaAtencionLugar, $FuaDestino, $FuaHospitalizadoFingreso, $FuaHospitalizadoFalta, $FuaReferidoDestinoCodigoRenaes, $FuaReferidoDestinoNreferencia, $FuaMedicoDNI, $FuaMedico, $FuaMedicoTipo, $AfiliacionNroIntegrante, $Codigo, $idSiasis, $FuaObservaciones, $CabDniUsuarioRegistra, $UltimaFechaAddMod, $CabEstado, $FuaFechaParto, $EstablecimientoDistrito, $Anio, $Mes, $CostoTotal, $Apaterno, $Amaterno, $Pnombre, $Onombre, $fnacimiento, $Autogenerado, $DocumentoTipo, $DocumentoNumero, $EstablecimientoCategoria, $CostoServicio, $CostoMedicamento, $CostoProcedimiento, $CostoInsumo, $MedicoDocumentoTipo, $ate_grupoRiesgo, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $CabNroEnvioAlSIS, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdentificacionArfsis, $CabFechaFuaPrimeraVez, $PeriodoOrigen, $FuacolegioCodigo, $FuacolegioNivel, $FuacolegioGrado, $FuacolegioSeccion, $FuacolegioTurno, $Fuaetnia, $FuafechaFallecimiento, $FuaUPS, $FuaCodAutorizacion, $FuaFechaCorteAdm, $FuaVersionFormato, $FuaTipoAnexo2015, $FuaCodOferFlexible, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idCuentaAtencion, $FuaDisa, $FuaLote, $FuaNumero, $EstablecimientoCodigoRenaes, $Reconsideracion, $ReconsideracionCodigoDisa, $ReconsideracionLote, $ReconsideracionNroFormato, $FuaComponente, $Situacion, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $CodigoTipoFormato, $OrigenAseguradoInstitucion, $OrigenAseguradoCodigo, $Edad, $GrupoEtareo, $Genero, $FuaAtencion, $FuaCondicionMaterna, $FuaNrohistoria, $FuaConceptoPr, $FuaConceptoPrAutoriz, $FuaConceptoPrMonto, $FuaAtencionFecha, $FuaAtencionHora, $FuaReferidoOrigenCodigoRenaes, $FuaReferidoOrigenNreferencia, $FuaCodigoPrestacion, $FuaPersonalQatiende, $FuaAtencionLugar, $FuaDestino, $FuaHospitalizadoFingreso, $FuaHospitalizadoFalta, $FuaReferidoDestinoCodigoRenaes, $FuaReferidoDestinoNreferencia, $FuaMedicoDNI, $FuaMedico, $FuaMedicoTipo, $AfiliacionNroIntegrante, $Codigo, $idSiasis, $FuaObservaciones, $CabDniUsuarioRegistra, $UltimaFechaAddMod, $CabEstado, $FuaFechaParto, $EstablecimientoDistrito, $Anio, $Mes, $CostoTotal, $Apaterno, $Amaterno, $Pnombre, $Onombre, $fnacimiento, $Autogenerado, $DocumentoTipo, $DocumentoNumero, $EstablecimientoCategoria, $CostoServicio, $CostoMedicamento, $CostoProcedimiento, $CostoInsumo, $MedicoDocumentoTipo, $ate_grupoRiesgo, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $CabNroEnvioAlSIS, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdentificacionArfsis, $CabFechaFuaPrimeraVez, $PeriodoOrigen, $FuacolegioCodigo, $FuacolegioNivel, $FuacolegioGrado, $FuacolegioSeccion, $FuacolegioTurno, $Fuaetnia, $FuafechaFallecimiento, $FuaUPS, $FuaCodAutorizacion, $FuaFechaCorteAdm, $FuaVersionFormato, $FuaTipoAnexo2015, $FuaCodOferFlexible, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFiliacionesXdni($DNI) { 
		$data = self::DB()->select("EXEC SisFiliacionesXdni ?", [$DNI]); 
		return $data; 
	}

	public static function SisFiliacionesSeleccionarPorId($idSiasis, $Codigo) { 
		$data = self::DB()->select("EXEC SisFiliacionesSeleccionarPorId ?,?", [$idSiasis, $Codigo]); 
		return $data; 
	}

	public static function SisFiliacionesModificar($idSiasis, $Codigo, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $AfiliacionNroIntegrante, $DocumentoTipo, $CodigoEstablAdscripcion, $AfiliacionFecha, $Paterno, $Materno, $Pnombre, $Onombres, $Genero, $Fnacimiento, $IdDistritoDomicilio, $Estado, $Fbaja, $DocumentoNumero, $MotivoBaja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFiliacionesModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idSiasis, $Codigo, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $AfiliacionNroIntegrante, $DocumentoTipo, $CodigoEstablAdscripcion, $AfiliacionFecha, $Paterno, $Materno, $Pnombre, $Onombres, $Genero, $Fnacimiento, $IdDistritoDomicilio, $Estado, $Fbaja, $DocumentoNumero, $MotivoBaja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFiliacionesImportaAcreditados() { 
		$data = self::DB()->select("EXEC SisFiliacionesImportaAcreditados ", []); 
		return $data; 
	}

	public static function SisFiliacionesEliminar($idSiasis, $Codigo, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFiliacionesEliminar ?,?,?", [$idSiasis, $Codigo, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFiliacionesDevuelveKEY($Paterno, $Materno, $Pnombre, $Fnacimiento) { 
		$data = self::DB()->select("EXEC SisFiliacionesDevuelveKEY ?,?,?,?", [$Paterno, $Materno, $Pnombre, $Fnacimiento]); 
		return $data; 
	}

	public static function SisFiliacionesAgregar($idSiasis, $Codigo, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $AfiliacionNroIntegrante, $DocumentoTipo, $CodigoEstablAdscripcion, $AfiliacionFecha, $Paterno, $Materno, $Pnombre, $Onombres, $Genero, $Fnacimiento, $IdDistritoDomicilio, $Estado, $Fbaja, $DocumentoNumero, $MotivoBaja, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFiliacionesAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idSiasis, $Codigo, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $AfiliacionNroIntegrante, $DocumentoTipo, $CodigoEstablAdscripcion, $AfiliacionFecha, $Paterno, $Materno, $Pnombre, $Onombres, $Genero, $Fnacimiento, $IdDistritoDomicilio, $Estado, $Fbaja, $DocumentoNumero, $MotivoBaja, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionEliminar($idCuentaAtencion, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionEliminar ?,?", [$idCuentaAtencion, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionModificar($idCuentaAtencion, $FuaDisa, $FuaLote, $FuaNumero, $EstablecimientoCodigoRenaes, $Reconsideracion, $ReconsideracionCodigoDisa, $ReconsideracionLote, $ReconsideracionNroFormato, $FuaComponente, $Situacion, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $CodigoTipoFormato, $OrigenAseguradoInstitucion, $OrigenAseguradoCodigo, $Edad, $GrupoEtareo, $Genero, $FuaAtencion, $FuaCondicionMaterna, $FuaNrohistoria, $FuaConceptoPr, $FuaConceptoPrAutoriz, $FuaConceptoPrMonto, $FuaAtencionFecha, $FuaAtencionHora, $FuaReferidoOrigenCodigoRenaes, $FuaReferidoOrigenNreferencia, $FuaCodigoPrestacion, $FuaPersonalQatiende, $FuaAtencionLugar, $FuaDestino, $FuaHospitalizadoFingreso, $FuaHospitalizadoFalta, $FuaReferidoDestinoCodigoRenaes, $FuaReferidoDestinoNreferencia, $FuaMedicoDNI, $FuaMedico, $FuaMedicoTipo, $AfiliacionNroIntegrante, $Codigo, $idSiasis, $FuaObservaciones, $CabDniUsuarioRegistra, $UltimaFechaAddMod, $CabEstado, $FuaFechaParto, $EstablecimientoDistrito, $Anio, $Mes, $CostoTotal, $Apaterno, $Amaterno, $Pnombre, $Onombre, $fnacimiento, $Autogenerado, $DocumentoTipo, $DocumentoNumero, $EstablecimientoCategoria, $CostoServicio, $CostoMedicamento, $CostoProcedimiento, $CostoInsumo, $MedicoDocumentoTipo, $ate_grupoRiesgo, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $CabNroEnvioAlSIS, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdentificacionArfsis, $CabFechaFuaPrimeraVez, $PeriodoOrigen, $FuacolegioCodigo, $FuacolegioNivel, $FuacolegioGrado, $FuacolegioSeccion, $FuacolegioTurno, $Fuaetnia, $FuafechaFallecimiento, $FuaUPS, $FuaCodAutorizacion, $FuaFechaCorteAdm, $FuaVersionFormato, $FuaTipoAnexo2015, $FuaCodOferFlexible, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaAtencionModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$idCuentaAtencion, $FuaDisa, $FuaLote, $FuaNumero, $EstablecimientoCodigoRenaes, $Reconsideracion, $ReconsideracionCodigoDisa, $ReconsideracionLote, $ReconsideracionNroFormato, $FuaComponente, $Situacion, $AfiliacionDisa, $AfiliacionTipoFormato, $AfiliacionNroFormato, $CodigoTipoFormato, $OrigenAseguradoInstitucion, $OrigenAseguradoCodigo, $Edad, $GrupoEtareo, $Genero, $FuaAtencion, $FuaCondicionMaterna, $FuaNrohistoria, $FuaConceptoPr, $FuaConceptoPrAutoriz, $FuaConceptoPrMonto, $FuaAtencionFecha, $FuaAtencionHora, $FuaReferidoOrigenCodigoRenaes, $FuaReferidoOrigenNreferencia, $FuaCodigoPrestacion, $FuaPersonalQatiende, $FuaAtencionLugar, $FuaDestino, $FuaHospitalizadoFingreso, $FuaHospitalizadoFalta, $FuaReferidoDestinoCodigoRenaes, $FuaReferidoDestinoNreferencia, $FuaMedicoDNI, $FuaMedico, $FuaMedicoTipo, $AfiliacionNroIntegrante, $Codigo, $idSiasis, $FuaObservaciones, $CabDniUsuarioRegistra, $UltimaFechaAddMod, $CabEstado, $FuaFechaParto, $EstablecimientoDistrito, $Anio, $Mes, $CostoTotal, $Apaterno, $Amaterno, $Pnombre, $Onombre, $fnacimiento, $Autogenerado, $DocumentoTipo, $DocumentoNumero, $EstablecimientoCategoria, $CostoServicio, $CostoMedicamento, $CostoProcedimiento, $CostoInsumo, $MedicoDocumentoTipo, $ate_grupoRiesgo, $CabCodigoPuntoDigitacion, $CabCodigoUDR, $CabNroEnvioAlSIS, $CabOrigenDelRegistro, $CabVersionAplicativo, $CabIdentificacionPaquete, $IdentificacionArfsis, $CabFechaFuaPrimeraVez, $PeriodoOrigen, $FuacolegioCodigo, $FuacolegioNivel, $FuacolegioGrado, $FuacolegioSeccion, $FuacolegioTurno, $Fuaetnia, $FuafechaFallecimiento, $FuaUPS, $FuaCodAutorizacion, $FuaFechaCorteAdm, $FuaVersionFormato, $FuaTipoAnexo2015, $FuaCodOferFlexible, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaAtencionSeleccionarPorId($idCuentaAtencion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionSeleccionarPorId ?", [$idCuentaAtencion]); 
		return $data; 
	}

	public static function SisFuaEliminar($FuaDisa, $IdUsuarioAuditoria) { 
		$data = self::DB()->select("EXEC SisFuaEliminar ?,?", [$FuaDisa, $IdUsuarioAuditoria]); 
		return $data; 
	}

	public static function SisFuaColegiosYaEstaEnUso($colegioCodigo) { 
		$data = self::DB()->select("EXEC SisFuaColegiosYaEstaEnUso ?", [$colegioCodigo]); 
		return $data; 
	}

	public static function sisFuaAtencionXrangoDeCuentas($lnIdCuentaInicial, $lnIdCuentaFinal) { 
		$data = self::DB()->select("EXEC sisFuaAtencionXrangoDeCuentas ?,?", [$lnIdCuentaInicial, $lnIdCuentaFinal]); 
		return $data; 
	}

	public static function SisFuaAtencionXnroAfiliacion($Disa, $lote, $numero) { 
		$data = self::DB()->select("EXEC SisFuaAtencionXnroAfiliacion ?,?,?", [$Disa, $lote, $numero]); 
		return $data; 
	}

	public static function SisFuaAtencionXcuentaHistoriaPrestacion($IdCuentaAtencion, $FuaNroHistoria, $FuaCodigoPrestacion) { 
		$data = self::DB()->select("EXEC SisFuaAtencionXcuentaHistoriaPrestacion ?,?,?", [$IdCuentaAtencion, $FuaNroHistoria, $FuaCodigoPrestacion]); 
		return $data; 
	}

	public static function sisFuaAtencionUltimoCorrelativoAutomatico() { 
		$data = self::DB()->select("EXEC sisFuaAtencionUltimoCorrelativoAutomatico ", []); 
		return $data; 
	}

}
