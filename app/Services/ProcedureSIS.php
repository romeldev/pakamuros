<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ProcedureSIS
{
	public static function DB() {
		return DB::connection('sqlsrv_sigh_sis');
	}

	public static function m_IIEE_TurnoSeleccionarTodo() {
		$data = self::DB()->select("EXEC m_IIEE_TurnoSeleccionarTodo ", []);
		return $data;
	}

	public static function sisFuaCodigoModularXcodigoColegio($IdCodigoColegio) {
		$data = self::DB()->select("EXEC sisFuaCodigoModularXcodigoColegio ?", [$IdCodigoColegio]);
		return $data;
	}

	public static function sisFuaCodigoRenaesXidEESS($IdEESS) {
		$data = self::DB()->select("EXEC sisFuaCodigoRenaesXidEESS ?", [$IdEESS]);
		return $data;
	}

	public static function a_resatencionSeleccionarPorColegiatura($colegiatura) {
		$data = self::DB()->select("EXEC a_resatencionSeleccionarPorColegiatura ?", [$colegiatura]);
		return $data;
	}

	public static function SisServiciosSeleccionarPorFiltro($filtro="") {
        // $filtro = "and ser_Hosp='N'  and (rc01_idSexo='2' or rc01_idSexo='0') and ('00310322'>=rc01_edadMin  and '00310322'<= rc01_edadMax)";
        $sql = "SELECT
            dbo.m_servicios.ser_CodSer AS dServicioCodigo,
            dbo.m_servicios.ser_Descripcion AS dServicio,
            dbo.m_servicios.ser_Hosp AS Hosp,
            rc.rc01_IdSexo, rc.rc01_EdadMin,
            rc.rc01_EdadMax
        FROM dbo.a_detallereglasconvenio
            INNER JOIN dbo.a_serviciosconvenio ON dbo.a_serviciosconvenio.src_IdRCC = dbo.a_detallereglasconvenio.rcc_IdRCC
            INNER JOIN dbo.a_rc01 rc ON dbo.a_serviciosconvenio.src_IdRegla = rc.rc01_IdRegla
            INNER JOIN dbo.m_servicios ON dbo.m_servicios.ser_IdServicio = rc.rc01_IdServicio
        WHERE
            (dbo.a_detallereglasconvenio.rcc_IdRCC = '001') AND (dbo.a_detallereglasconvenio.rcc_IdConvenio = '0')
            $filtro
        ORDER BY dbo.m_servicios.ser_CodSer";

        $data = self::DB()->select($sql);
		// $data = self::DB()->select("EXEC SisServiciosSeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc01SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc01SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc03SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc03SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc04SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc04SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc05SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc05SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc06SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc06SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc09SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc09SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc12SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc12SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc13SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc13SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc14SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc14SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc15SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc15SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function Rc16SeleccionarPorFiltro($lcFiltro) {
		$data = self::DB()->select("EXEC Rc16SeleccionarPorFiltro ?", [$lcFiltro]);
		return $data;
	}

	public static function m_serviciosXcodSer($codSer) {
		$data = self::DB()->select("EXEC m_serviciosXcodSer ?", [$codSer]);
		return $data;
	}

	public static function m_serviciosXcodigo($lcIdServicio) {
		$data = self::DB()->select("EXEC m_serviciosXcodigo ?", [$lcIdServicio]);
		return $data;
	}

	public static function a_categoriaeessSeleccionarPorId($lcCodigoCategoriaSis) {
		$data = self::DB()->select("EXEC a_categoriaeessSeleccionarPorId ?", [$lcCodigoCategoriaSis]);
		return $data;
	}

	public static function a_destinoAseguradoSeleccionarTodos() {
		$data = self::DB()->select("EXEC a_destinoAseguradoSeleccionarTodos ", []);
		return $data;
	}

	public static function a_lotesXidTablaSiaSis($lcCodigo) {
		$data = self::DB()->select("EXEC a_lotesXidTablaSiaSis ?", [$lcCodigo]);
		return $data;
	}

	public static function a_modalidadAtencionSeleccionarTodos() {
		$data = self::DB()->select("EXEC a_modalidadAtencionSeleccionarTodos ", []);
		return $data;
	}

	public static function a_tipoDocumentoSeleccionarTodos() {
		$data = self::DB()->select("EXEC a_tipoDocumentoSeleccionarTodos ", []);
		return $data;
	}

	public static function m_medicamentosAgregar($med_CodMed, $med_Nombre, $med_FormaFarmaceutica, $med_Presen, $med_Concen, $med_Costo, $med_Petitorio, $med_Petitorio2005, $med_Petitorio2010, $med_FecBaja, $med_FFDigemid, $med_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_medicamentosAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$med_CodMed, $med_Nombre, $med_FormaFarmaceutica, $med_Presen, $med_Concen, $med_Costo, $med_Petitorio, $med_Petitorio2005, $med_Petitorio2010, $med_FecBaja, $med_FFDigemid, $med_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_medicamentosModificar($med_CodMed, $med_Nombre, $med_FormaFarmaceutica, $med_Presen, $med_Concen, $med_Costo, $med_Petitorio, $med_Petitorio2005, $med_Petitorio2010, $med_FecBaja, $med_FFDigemid, $med_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_medicamentosModificar ?,?,?,?,?,?,?,?,?,?,?,?,?", [$med_CodMed, $med_Nombre, $med_FormaFarmaceutica, $med_Presen, $med_Concen, $med_Costo, $med_Petitorio, $med_Petitorio2005, $med_Petitorio2010, $med_FecBaja, $med_FFDigemid, $med_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_medicamentosEliminar($med_CodMed, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_medicamentosEliminar ?,?", [$med_CodMed, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_medicamentosSeleccionarPorId($med_CodMed) {
		$data = self::DB()->select("EXEC m_medicamentosSeleccionarPorId ?", [$med_CodMed]);
		return $data;
	}

	public static function m_insumosAgregar($ins_CodIns, $ins_Nombre, $ins_FormaFarmaceutica, $ins_Presen, $ins_Concen, $ins_Costo, $ins_Observacion, $ins_Petitorio, $ins_FecBaja, $ins_DocBaja, $ins_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_insumosAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$ins_CodIns, $ins_Nombre, $ins_FormaFarmaceutica, $ins_Presen, $ins_Concen, $ins_Costo, $ins_Observacion, $ins_Petitorio, $ins_FecBaja, $ins_DocBaja, $ins_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_insumosModificar($ins_CodIns, $ins_Nombre, $ins_FormaFarmaceutica, $ins_Presen, $ins_Concen, $ins_Costo, $ins_Observacion, $ins_Petitorio, $ins_FecBaja, $ins_DocBaja, $ins_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_insumosModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$ins_CodIns, $ins_Nombre, $ins_FormaFarmaceutica, $ins_Presen, $ins_Concen, $ins_Costo, $ins_Observacion, $ins_Petitorio, $ins_FecBaja, $ins_DocBaja, $ins_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_insumosEliminar($ins_CodIns, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_insumosEliminar ?,?", [$ins_CodIns, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_insumosSeleccionarPorId($ins_CodIns) {
		$data = self::DB()->select("EXEC m_insumosSeleccionarPorId ?", [$ins_CodIns]);
		return $data;
	}

	public static function m_eessAgregar($pre_IdEESS, $pre_Nombre, $pre_Afilia, $pre_UCI, $pre_IdCategoriaEESS, $pre_IdDisa, $pre_IdOdsis, $pre_IdUbigeo, $pre_CodEjeAdm, $pre_Vrae, $pre_Umbral, $pre_Aisped, $pre_esmn, $pre_IdEstado, $pre_CodigoRENAES, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_eessAgregar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$pre_IdEESS, $pre_Nombre, $pre_Afilia, $pre_UCI, $pre_IdCategoriaEESS, $pre_IdDisa, $pre_IdOdsis, $pre_IdUbigeo, $pre_CodEjeAdm, $pre_Vrae, $pre_Umbral, $pre_Aisped, $pre_esmn, $pre_IdEstado, $pre_CodigoRENAES, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_eessModificar($pre_IdEESS, $pre_Nombre, $pre_Afilia, $pre_UCI, $pre_IdCategoriaEESS, $pre_IdDisa, $pre_IdOdsis, $pre_IdUbigeo, $pre_CodEjeAdm, $pre_Vrae, $pre_Umbral, $pre_Aisped, $pre_esmn, $pre_IdEstado, $pre_CodigoRENAES, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_eessModificar ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?", [$pre_IdEESS, $pre_Nombre, $pre_Afilia, $pre_UCI, $pre_IdCategoriaEESS, $pre_IdDisa, $pre_IdOdsis, $pre_IdUbigeo, $pre_CodEjeAdm, $pre_Vrae, $pre_Umbral, $pre_Aisped, $pre_esmn, $pre_IdEstado, $pre_CodigoRENAES, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_eessEliminar($pre_IdEESS, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC m_eessEliminar ?,?", [$pre_IdEESS, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function m_eessSeleccionarPorId($pre_IdEESS) {
		$data = self::DB()->select("EXEC m_eessSeleccionarPorId ?", [$pre_IdEESS]);
		return $data;
	}

	public static function m_eessXcodigoRenaes($lcCodigoRenaes) {
		$data = self::DB()->select("EXEC m_eessXcodigoRenaes ?", [$lcCodigoRenaes]);
		return $data;
	}

	public static function a_presentacionesSeleccionarPorId($tpre_IdPresentacion) {
		$data = self::DB()->select("EXEC a_presentacionesSeleccionarPorId ?", [$tpre_IdPresentacion]);
		return $data;
	}

	public static function a_presentacionesAgregar($tpre_IdPresentacion, $tpre_Descripcion, $tpre_Abreviatura, $tpre_TopeMinimo, $tpre_TopeNoHosp, $tpre_TopeHosp, $tpre_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC a_presentacionesAgregar ?,?,?,?,?,?,?,?", [$tpre_IdPresentacion, $tpre_Descripcion, $tpre_Abreviatura, $tpre_TopeMinimo, $tpre_TopeNoHosp, $tpre_TopeHosp, $tpre_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function a_presentacionesModificar($tpre_IdPresentacion, $tpre_Descripcion, $tpre_Abreviatura, $tpre_TopeMinimo, $tpre_TopeNoHosp, $tpre_TopeHosp, $tpre_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC a_presentacionesModificar ?,?,?,?,?,?,?,?", [$tpre_IdPresentacion, $tpre_Descripcion, $tpre_Abreviatura, $tpre_TopeMinimo, $tpre_TopeNoHosp, $tpre_TopeHosp, $tpre_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function a_presentacionesEliminar($tpre_IdPresentacion, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC a_presentacionesEliminar ?,?", [$tpre_IdPresentacion, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function a_resatencionSeleccionarPorId($pers_IdResAtencion, $pers_IdTipoDocumento) {
		$data = self::DB()->select("EXEC a_resatencionSeleccionarPorId ?,?", [$pers_IdResAtencion, $pers_IdTipoDocumento]);
		return $data;
	}

	public static function a_resatencionAgregar($pers_IdResAtencion, $pers_IdTipoDocumento, $pers_ApePaterno, $pers_ApeMaterno, $pers_PriNombre, $pers_OtrNombre, $pers_IdTipoPersonalSalud, $pers_Colegiatura, $pers_IdEspecialidad, $pers_NroEspecialidad, $pers_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC a_resatencionAgregar ?,?,?,?,?,?,?,?,?,?,?,?", [$pers_IdResAtencion, $pers_IdTipoDocumento, $pers_ApePaterno, $pers_ApeMaterno, $pers_PriNombre, $pers_OtrNombre, $pers_IdTipoPersonalSalud, $pers_Colegiatura, $pers_IdEspecialidad, $pers_NroEspecialidad, $pers_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function a_resatencionModificar($pers_IdResAtencion, $pers_IdTipoDocumento, $pers_ApePaterno, $pers_ApeMaterno, $pers_PriNombre, $pers_OtrNombre, $pers_IdTipoPersonalSalud, $pers_Colegiatura, $pers_IdEspecialidad, $pers_NroEspecialidad, $pers_IdEstado, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC a_resatencionModificar ?,?,?,?,?,?,?,?,?,?,?,?", [$pers_IdResAtencion, $pers_IdTipoDocumento, $pers_ApePaterno, $pers_ApeMaterno, $pers_PriNombre, $pers_OtrNombre, $pers_IdTipoPersonalSalud, $pers_Colegiatura, $pers_IdEspecialidad, $pers_NroEspecialidad, $pers_IdEstado, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function a_resatencionEliminar($pers_IdResAtencion, $pers_IdTipoDocumento, $IdUsuarioAuditoria) {
		$data = self::DB()->select("EXEC a_resatencionEliminar ?,?,?", [$pers_IdResAtencion, $pers_IdTipoDocumento, $IdUsuarioAuditoria]);
		return $data;
	}

	public static function CompruebaDatos($Tabla, $Campo, $Valor) {
		$data = self::DB()->select("EXEC CompruebaDatos ?,?,?", [$Tabla, $Campo, $Valor]);
		return $data;
	}

	public static function Rc01SeleccionarCodigo($lcFiltro) {
		$data = self::DB()->select("EXEC Rc01SeleccionarCodigo ?", [$lcFiltro]);
		return $data;
	}

	public static function m_eessSeleccionarPorcodigoRenaes($lcCodigoRenaes) {
		$data = self::DB()->select("EXEC m_eessSeleccionarPorcodigoRenaes ?", [$lcCodigoRenaes]);
		return $data;
	}

	public static function m_eessSelecionarXcodigoRenaes($lcCodigoRenaes) {
		$data = self::DB()->select("EXEC m_eessSelecionarXcodigoRenaes ?", [$lcCodigoRenaes]);
		return $data;
	}

	public static function a_presentacionesSeleccionarMaximoCodigo() {
		$data = self::DB()->select("EXEC a_presentacionesSeleccionarMaximoCodigo ", []);
		return $data;
	}

	public static function a_presentacionesSeleccionarPorAbreviatura($tpre_Abreviatura) {
		$data = self::DB()->select("EXEC a_presentacionesSeleccionarPorAbreviatura ?", [$tpre_Abreviatura]);
		return $data;
	}

	public static function TipoFormatoSIS() {
		$data = self::DB()->select("EXEC TipoFormatoSIS ", []);
		return collect($data);
	}

	public static function EstablecimientosSinRENAESenSIS() {
		$data = self::DB()->select("EXEC EstablecimientosSinRENAESenSIS ", []);
		return $data;
	}

	public static function m_pinstalacionSeleccionarPorId($pin_IdPPDD) {
		$data = self::DB()->select("EXEC m_pinstalacionSeleccionarPorId ?", [$pin_IdPPDD]);
		return $data;
	}

	public static function ObtenerLoteTablaSiaSIS($IdComponente, $Lote) {
		$data = self::DB()->select("EXEC ObtenerLoteTablaSiaSIS ?,?", [$IdComponente, $Lote]);
		return $data;
	}

	public static function m_IIEESeleccionarTodo($colegioCodigo, $colegio) {
		$data = self::DB()->select("EXEC m_IIEESeleccionarTodo ?,?", [$colegioCodigo, $colegio]);
		return $data;
	}

	public static function m_IIEE_NivelSeleccionarTodo() {
		$data = self::DB()->select("EXEC m_IIEE_NivelSeleccionarTodo ", []);
		return $data;
	}

	public static function m_IIEE_GradoSeleccionarPorIdNivel($IdNivel) {
		$data = self::DB()->select("EXEC m_IIEE_GradoSeleccionarPorIdNivel ?", [$IdNivel]);
		return $data;
	}

}
