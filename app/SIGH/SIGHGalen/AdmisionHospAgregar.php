<?php

namespace App\SIGH\SIGHGalen;

use App\Services\Procedure;
use App\SIGH\SIGHCommon\AtencionDiagnostico;
use App\SIGH\SIGHCommon\AtencionHijoMadre;
use App\SIGH\SIGHCommon\AtencionNacimiento;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\DOAtencion;
use App\SIGH\SIGHCommon\DoAtencionDatosAdicionales;
use App\SIGH\SIGHCommon\DOAtencionEmergencia;
use App\SIGH\SIGHCommon\DOCuentaAtencion;
use App\SIGH\SIGHCommon\DOEstanciaHospitalaria;
use App\SIGH\SIGHCommon\DOHistoriaClinica;
use App\SIGH\SIGHCommon\DOPaciente;
use App\SIGH\SIGHCommon\DoPacienteDatosAdd;
use App\SIGH\SIGHCommon\FactOrdenServicio;
use App\SIGH\SIGHCommon\HistoriaSolicitada;
use App\SIGH\SIGHSis\ReglasFacturacion;
use sghTipoNumeracionDeNroHistoria;
use sghTipoServicio;

class AdmisionHospAgregar
{
    public function PacientesAgregar(DOPaciente $oDOPaciente, DoPacienteDatosAdd $oDOPacienteDatosAdd=null)
    {
        if( DOPaciente::Insertar($oDOPaciente) ) {
            if($oDOPacienteDatosAdd) {
                $oDOPacienteDatosAdd->IdPaciente = $oDOPaciente->IdPaciente;
            }
            $this->PacientesDatosAdicionalesPersonalesAgregar($oDOPacienteDatosAdd);
            return true;
            // 'mgaray201411f
            // '        Dim o_ReglasIntegracion As New ReglasIntegracion
            // '        Call o_ReglasIntegracion.EnviarDatosPacienteRisPacs(oDoPaciente)
        } else {
            return false;
        }
    }

    public function PacientesDatosAdicionalesPersonalesAgregar(DoPacienteDatosAdd $oDOPacienteAdd){
        if ($oDOPacienteAdd) {
            $PacientesDatosAdicionalesPersonalesAgregar = DoPacienteDatosAdd::DatosPersonalesAgregar($oDOPacienteAdd);
            return $PacientesDatosAdicionalesPersonalesAgregar;
        }
    }

    public function PacientesModificar(DOPaciente $oDOPaciente, bool $lbVerificaPacientesRepetidosAntesDeGrabarDatos, DoPacienteDatosAdd $oDOPacienteDatosAdd=null)
    {
        if( DOPaciente::Modificar($oDOPaciente, $lbVerificaPacientesRepetidosAntesDeGrabarDatos) ) {
            if( $oDOPacienteDatosAdd){
                $oDOPacienteDatosAdd->IdPaciente = $oDOPaciente->IdPaciente;
            }
            $this->PacientesDatosAdicionalesPersonalesAgregar($oDOPacienteDatosAdd);
            return true;
            // 'mgaray201411f
            // 'Dim o_ReglasIntegracion As New ReglasIntegracion
            // 'Call o_ReglasIntegracion.EnviarDatosPacienteRisPacs(oDoPaciente)
        } else {
            return false;
        }
    }

    public function InicializarPrestamoAutomaticoHosp(DOAtencion $oDoAtencion, DOPaciente $oDOPaciente, HistoriaSolicitada &$oDOHistoriaSolicitada , bool $bPacienteNuevo)
    {
        $oDOHistoriaSolicitada->IdPaciente = $oDOPaciente->IdPaciente;
        $oDOHistoriaSolicitada->FechaSolicitud = now()->format('d/m/Y');
        $oDOHistoriaSolicitada->HoraSolicitud = now()->format('h:i');
        $oDOHistoriaSolicitada->FechaRequerida = $oDoAtencion->FechaIngreso;
        $oDOHistoriaSolicitada->HoraRequerida = $oDoAtencion->HoraIngreso;
        $oDOHistoriaSolicitada->IdMotivo = 1;
        $oDOHistoriaSolicitada->IdServicio = $oDoAtencion->IdServicioIngreso;
        $oDOHistoriaSolicitada->Observacion = "ADMISION HOSP: " + ($bPacienteNuevo? "PACIENTE NUEVO": "") . " Fecha Ingreso: " . $oDoAtencion->FechaIngreso;
        $oDOHistoriaSolicitada->idAtencion = $oDoAtencion->IdAtencion;
        
        $oRsTmp = HistoriaSolicitada::firstWhere('IdAtencion', $oDoAtencion->IdAtencion);
        if($oRsTmp){
            $oDOHistoriaSolicitada->IdHistoriaSolicitada = $oRsTmp->IdHistoriaSolicitada;
        }
    }

    public function InicializarPrestamoAutomaticoEmerg(DOAtencion $oDoAtencion, DOPaciente $oDOPaciente, DOHistoriaSolicitada &$oDOHistoriaSolicitada, bool $bPacienteNuevo)
    {
        $oDOHistoriaSolicitada->IdPaciente = $oDOPaciente->IdPaciente;
        $oDOHistoriaSolicitada->FechaSolicitud = now()->format('d/m/Y');
        $oDOHistoriaSolicitada->HoraSolicitud = now()->format('h:i');
        $oDOHistoriaSolicitada->FechaRequerida = $oDoAtencion->FechaIngreso;
        $oDOHistoriaSolicitada->HoraRequerida = $oDoAtencion->HoraIngreso;
        $oDOHistoriaSolicitada->IdMotivo = 1;
        $oDOHistoriaSolicitada->IdServicio = $oDoAtencion->IdServicioIngreso;
        $oDOHistoriaSolicitada->Observacion = "ADMISION EMERGENCIA: " + ($bPacienteNuevo? "PACIENTE NUEVO": "") . " Fecha Ingreso: " . $oDoAtencion->FechaIngreso;
        $oDOHistoriaSolicitada->idAtencion = $oDoAtencion->IdAtencion;
    }

    public function ObtenerUltimaCamaOcupada($lIdCamaIngreso, array $oOcupaciones, $lEstadoCuenta)
    {
        $lIdUltimaCama = 0; 
        $oDOOcupacion = new DOEstanciaHospitalaria();
        if ($lEstadoCuenta == 1) {
            // 'No hay camas ocupadas por el paciente
            $lIdUltimaCama = 0;
        } else {
            // 'por defecto se considera la cama de ingreso
            $lIdUltimaCama = $lIdCamaIngreso;
            // 'Y en el caso haya transferencias
            //TODO: verificar 
            foreach($oOcupaciones as $oDOOcupacion){
                $lIdUltimaCama = $oDOOcupacion->IdCama;
            }
        }
        return $lIdUltimaCama;
    }

    public function agregegar(
        DOCuentaAtencion $oDOCuentaAtencion,
        DOAtencion $oDoAtencion,
        DOPaciente $oDOPaciente,
        DOHistoriaClinica $oDoHistoria,
        int $lIdTipoNumeracionAnterior, //sghTipoNumeracionDeNroHistoria,
        array $oOcupaciones,
        array $oDiagnosticos,
        array $oProcedimientos,
        array $oExamenes,
        array $oNacimientos,
        string $lIdHistoriaAnterior,
        DOAtencionEmergencia $oDOAtencionEmergencia,
        DOAtencion $oDOAtencionPadre,
        bool $lbPacienteNN,
        int $lnIdTablaLISTBARITEMS,
        string $lcNombrePc,
        string $lcObservacionesAuditoria,
        int $lnIdNacimientoSeleccionado,
        DoSunasaPacientesHistoricos $oDoSunasaPacientesHistoricos,
        DoAtencionDatosAdicionales $mo_DoAtencionDatosAdicionales,
        bool $lbElServicioEsObservacionDeEmergencia,
        DoPacienteDatosAdd $oDOPacienteDatosAdd=null
    ): bool {
        // Dim oConexion As New ADODB.Connection
        // Dim oPaciente As New Pacientes
        // Dim oCuentaAtencion As New CuentasAtencion
        // Dim oAtencion As New Atenciones
        // Dim bProcesoOK As Boolean
        // Dim oDOHistoriaSolicitada As New DOHistoriaSolicitada
        // Dim oHistoriaSolicitada As New HistoriasSolicitadas
        // Dim bPacienteNuevo As Boolean
        // Dim oHistoria As New HistoriasClinicas
        // Dim oCama As New Camas
        // Dim oAtencionesDx As New AtencionesDiagnosticos
        // Dim oEstanciaHospitalaria As New AtencionesEstanciaHosp
        // Dim oAtencionDiagnostico As New AtencionesDiagnosticos
        // Dim oAtencionesNacimientos As New AtencionesNacimientos
        // 'WCG_20060320
        // Dim oFacturacionServicioDespacho As New FacturacionServicioDespacho
        // Dim oFacturacionServicioPagos As New FacturacionServicioPagos
        // Dim oFacturacionServicioFinan As New FacturacionServicioFin
        // Dim oFactServicioPagos As New FactOrdenServicioPagos
        // Dim oCatalogoServicios As New CatalogoServicios
        // Dim oDOFacturacionServicios As New DOFacturacionServicios
        // Dim mo_ReglasFacturacion As New ReglasFacturacion
        // Dim oFactOrdenesServicio As New FactOrdenServicio
        // Dim oSunasaPacientesHistoricos As New SunasaPacientesHistoricos
        // Dim oAtencionesDatosAdicionales As New AtencionesDatosAdicionales
        // Dim oBuscaCodigoNombre As New SIGHNegocios.ReglasComunes
        // Dim oDOAtencionNacimiento As New DOAtencionNacimiento
        // Dim oDoAtencionesHijoMadre As New DoAtencionesHijoMadre, oAtencionesHijoMadre As New AtencionesHijoMadre
        // Dim lcCodigoNombre As String
        // Dim oRsTmp As New Recordset
        // Dim ml_ReglasFacturacion As New SIGHNegocios.ReglasFacturacion

        //     oConexion.Open sighEntidades.CadenaConexion
        //     oConexion.BeginTrans
        //     bProcesoOK = True

        $bPacienteNuevo = $oDOPaciente->IdPaciente==0;

        // 'Paciente nuevo
        if($bPacienteNuevo) {
            if($$oDoHistoria->IdTipoNumeracion != sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual){
                $$oDoHistoria->NroHistoriaClinica = DOHistoriaClinica::GenerarNroHistoria($$oDoHistoria->IdTipoNumeracion);
            }
            
            if( $$oDoHistoria->NroHistoriaClinica == 0) {
                if( $$oDoHistoria->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada) {
                    dd("No se pudo generar el nro de de historia clinica reciclada", "AdmisionHospAgregar");
                }
            }
            
            //'Agregar paciente
            $oDOPaciente->IdTipoNumeracion = $oDoHistoria->IdTipoNumeracion;
            $oDOPaciente->NroHistoriaClinica = $oDoHistoria->NroHistoriaClinica;
            
            if (!$this->PacientesAgregar($oDOPaciente, $oDOPacienteDatosAdd)) {
                dd('bProcesoOK = False: GoTo Terminar');
            }
            
            // 'Agregar historia clinica (Si es historia definitiva)
            $oDoHistoria->idPaciente = $oDOPaciente->IdPaciente;
            $oDoHistoria->NroHistoriaClinica = $oDOPaciente->NroHistoriaClinica;


            if( in_array($oDoHistoria->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])) {
                if (!DOHistoriaClinica::Insertar($oDoHistoria)){
                    dd('HistoriaClinica::Insertar fail!');
                }
            }
        }else {
            //     'Paciente antiguo
            //      'Agregar historia clinica (Si es tenia historia temporal y ahora tiene historia definitiva)
            if( !in_array($lIdTipoNumeracionAnterior, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])) {
                // 'Si era temporal y ahora es definitiva => Genera y agrega la historia


                if( in_array($oDoHistoria->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])) {
                    if($oDoHistoria->IdTipoNumeracion != sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual){
                        $oDoHistoria->NroHistoriaClinica = DOHistoriaClinica::GenerarNroHistoria($oDOPaciente->IdTipoNumeracion);
                    }
                    
                    if( $oDoHistoria->NroHistoriaClinica == 0) {
                        if( $oDoHistoria->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada){
                            dd("No se pudo generar el nro de de historia clinica reciclada", "AdmisionHospAgregar");
                        }
                    }
                    
                    $oDOPaciente->NroHistoriaClinica = $oDoHistoria->NroHistoriaClinica;
                    $oDoHistoria->NroHistoriaClinicaAnterior = $lIdHistoriaAnterior;
                    $oDoHistoria->IdTipoNumeracionAnterior = $lIdTipoNumeracionAnterior;
                    
                    if (!DOHistoriaClinica::Insertar($oDoHistoria)){
                        dd('2HistoriaClinica::Insertar fail!');
                    }
                }
            }

            if( !$this->PacientesModificar($oDOPaciente, ($lbPacienteNN==true? false:true), $oDOPacienteDatosAdd)) {
                dd('No se pudo modificar paciente');
            }
        }
        
        // 'Agregar cuenta atencion
        $oDOCuentaAtencion->FechaCreacion = $oDoAtencion->FechaIngreso . " " . $oDoAtencion->HoraIngreso;

        $oDOCuentaAtencion->IdPaciente = $oDOPaciente->IdPaciente;
        if(!DOCuentaAtencion::Insertar($oDOCuentaAtencion)){
            dd('DOCuentaAtencion::Insertar FAIL');
        }

        // 'Sunasa
        if($oDoSunasaPacientesHistoricos->NuevoSeguro ==true){
            $oDoSunasaPacientesHistoricos->idPaciente = $oDOPaciente->IdPaciente;
            if(!DoSunasaPacientesHistoricos::Insertar($oDoSunasaPacientesHistoricos)){
                dd('DoSunasaPacientesHistoricos::Insertar FAIL');
            }
        }else {
            if( !DoSunasaPacientesHistoricos::Modificar($oDoSunasaPacientesHistoricos)){
                dd('DoSunasaPacientesHistoricos::Modificar FAIL');
            }
        }
        $oDoAtencion->idSunasaPacienteHistorico = $oDoSunasaPacientesHistoricos->idSunasaPacienteHistorico;
        
        // 'Agregar atencion
        $oDoAtencion->IdPaciente = $oDOPaciente->IdPaciente;
        $oDoAtencion->IdCuentaAtencion = $oDOCuentaAtencion->IdCuentaAtencion;
        if (!DOAtencion::Insertar($oDoAtencion)){
            dd('DOAtencion::Insertar FAIL');
        }

        Procedure::AuditoriaAgregarV(auth()->id(), "A", $oDoAtencion->idAtencion, "Atenciones", $oConexion, $lnIdTablaLISTBARITEMS, $lcNombrePc, $lcObservacionesAuditoria);
        // 'PJLLE 11052017 ATENCION DE ENFERMERIA DE ACUERDO A PRIORIDAD
        
        // 'Agregar solicitud de prestamo
        if( in_array($oDoHistoria->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])) {
            if ($oDoAtencion->idTipoServicio == 3){
                $this->InicializarPrestamoAutomaticoHosp( $oDoAtencion, $oDOPaciente, $oDOHistoriaSolicitada, $bPacienteNuevo);
            }else {
                $this->InicializarPrestamoAutomaticoEmerg( $oDoAtencion, $oDOPaciente, $oDOHistoriaSolicitada, $bPacienteNuevo);
            }
            if (!HistoriaSolicitada::Insertar($oDOHistoriaSolicitada)){
                dd('HistoriaSolicitada::Insertar FAIL');
            }
        }
            
        // 'Modificar la atencion asociada si es que la tuviera
        // 'Coloca los datos de alta
        if( $oDOAtencionPadre->idAtencion != 0){
            if( !DOAtencion::Modificar($oDOAtencionPadre)){
                dd('DOAtencion::Modificar FAIL');
            }
        }
            
        // 'Agregar diagnosticos
        if(!AtencionDiagnostico::ActualizarDiagnosticosAtencion($oDiagnosticos, $oDoAtencion->idAtencion)){
            dd('AtencionDiagnostico::ActualizarDiagnosticosAtencion FAIL');
        }
                
        //     '**************************Solo para el caso de CONSULTORIO DE EMERGENCIA*******************
        //     If $oDoAtencion->idTipoServicio = sghEmergenciaConsultorios Then
        //         Dim lnIdServicio As Long
        //         Dim lnPrecioUnitario As Double
        //         Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
        //         Dim lnIdtipoFinanciamiento As Long: Dim lnIdFuenteFinanciamiento As Long
        //         lnIdServicio = mo_ReglasFacturacion.ObtenerCodigoDeConsultaDeEmergencia()
        //         If lnIdServicio > 0 Then
        //             lnPrecioUnitario = 0
        //             oDoCatalogoServicioHosp.PrecioUnitario = 0
        //             lnIdtipoFinanciamiento = $oDoAtencion->IdFormaPago
        //             lnIdFuenteFinanciamiento = $oDoAtencion->idFuenteFinanciamiento
        //             Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
        //             If oDoCatalogoServicioHosp.PrecioUnitario = 0 And oDoCatalogoServicioHosp.SeUsaSinPrecio = False Then
        //                 lcCodigoNombre = oBuscaCodigoNombre.DevuelveNombreMedicamentoOServicioSegunId(lnIdServicio, sghServicio)
        //                 ms_MensajeError = "Tiene problemas con el ID SERVICIO: " & lcCodigoNombre & Chr(13) & "para el PRODUCTO/PLAN: " & $oDoAtencion->IdFormaPago & Chr(13) & "...consulte al ADMINISTRADOR DEL SISTEMA...."
        //                 bProcesoOK = False: GoTo Terminar
        //             Else
        //                 lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
        //             End If
        //             'If lnPrecioUnitario > 0 Then
        //                     'Crear orden de servicio
        //                     Dim oDoFactOrdenServ As New DoFactOrdenServ
        //                     Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
        //                     With oDoFactOrdenServ
        //                         .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
        //                         .IdCuentaAtencion = $oDoAtencion->IdCuentaAtencion
        //                         .IdServicioPaciente = $oDoAtencion->idServicioIngreso
        //                         .IdEstadoFacturacion = 1               'Registrado
        //                         .idPaciente = $oDoAtencion->idPaciente
        //                         .IdPuntoCarga = 10                      'Admisi�n de emergencia
        //                         .IdTipoFinanciamiento = lnIdtipoFinanciamiento
        //                         .idFuenteFinanciamiento = lnIdFuenteFinanciamiento
        //                         .idUsuario = $oDoAtencion->IdUsuarioAuditoria
        //                         .IdUsuarioAuditoria = $oDoAtencion->IdUsuarioAuditoria
        //                         .fechaDespacho = .FechaCreacion
        //                         .IdUsuarioDespacho = $oDoAtencion->IdUsuarioAuditoria
        //                     End With
        //                     If Not oFactOrdenesServicio.Insertar(oDoFactOrdenServ) Then
        //                         bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
        //                     End If
        //                     If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
        //                     '***********Contado ***********
        //                     With oDOFactOrdenServicioPagos
        //                         .FechaCreacion = oDoFactOrdenServ.FechaCreacion
        //                         .IdEstadoFacturacion = 1   'Registrado
        //                         .idorden = oDoFactOrdenServ.idorden
        //                         .idUsuario = $oDoAtencion->IdUsuarioAuditoria
        //                         .IdUsuarioAuditoria = $oDoAtencion->IdUsuarioAuditoria
        //                     End With
        //                     If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
        //                         bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
        //                     End If
        //                     End If
        //                     'Despachos
        //                     Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
        //                     If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = False Then
        //                     lnPrecioUnitario = 0
        //                     oDoCatalogoServicioHosp.PrecioUnitario = 0
        //                     Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
        //                     If oDoCatalogoServicioHosp.PrecioUnitario = 0 Then
        //                         lnPrecioUnitario = 0
        //                     Else
        //                         lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
        //                     End If
        //                     End If
        //                     With oDoFacturacionServicioDesp
        //                         .cantidad = 1
        //                         .idorden = oDoFactOrdenServ.idorden
        //                         .idproducto = lnIdServicio
        //                         .IdUsuarioAuditoria = $oDoAtencion->IdUsuarioAuditoria
        //                         .Precio = lnPrecioUnitario
        //                         .total = lnPrecioUnitario
        //                         .idReceta = 0
        //                     End With
        //                     If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
        //                         bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
        //                     End If
        //                     'Crear Detalle de servicio
        //                     If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
        //                     '***********Contado ***********
        //                     Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
        //                     With oDoFacturacionServicioPagos
        //                         .cantidad = 1
        //                         .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
        //                         .idproducto = lnIdServicio
        //                         .IdUsuarioAuditoria = $oDoAtencion->IdUsuarioAuditoria
        //                         .Precio = lnPrecioUnitario
        //                         .total = lnPrecioUnitario
        //                     End With
        //                     If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
        //                         bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
        //                     End If
        //                     Else
        //                     '***********Sis,Soat,exoneracion, convenio ***********
        //                     Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
        //                     With oDoFacturacionServicioFinanc
        //                         .CantidadFinanciada = 1
        //                         .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
        //                         .idorden = oDoFactOrdenServ.idorden
        //                         .idproducto = lnIdServicio
        //                         .IdTipoFinanciamiento = lnIdtipoFinanciamiento
        //                         .IdUsuarioAuditoria = $oDoAtencion->IdUsuarioAuditoria
        //                         .IdUsuarioAutoriza = $oDoAtencion->IdUsuarioAuditoria
        //                         .PrecioFinanciado = lnPrecioUnitario
        //                         .TotalFinanciado = lnPrecioUnitario
        //                         .idFuenteFinanciamiento = lnIdFuenteFinanciamiento
        //                     End With
        //                     If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
        //                         bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
        //                     End If
        //                     End If
        //             'End If
        //         End If
        //     End If
            
        //'Agregar estancia en el servicio
        if( !DOEstanciaHospitalaria::ActualizarEstanciaHospitalaria($oOcupaciones, $oDoAtencion)) {
            dd('DOEstanciaHospitalaria::ActualizarEstanciaHospitalaria FAIL');
        }
                
        // 'En el caso de consultorios de emrgencia no se registra nro de cama
        if( $oDoAtencion->idTipoServicio == sghTipoServicio::sghHospitalizacion || $lbElServicioEsObservacionDeEmergencia == true){
            // 'Actualizar cama
            if( Cama::ActualizarIdPaciente($oDOPaciente->idPaciente, $this->ObtenerUltimaCamaOcupada($oDoAtencion->IdCamaIngreso, $oOcupaciones, $oDOCuentaAtencion->IdEstado) ) ) {
                dd('Cama::ActualizarIdPaciente FAIL');
            }
        }
            
        if ($oDoAtencion->idTipoServicio == sghTipoServicio::sghHospitalizacion){
            // 'Agregar nacimientos
            if( !AtencionNacimiento::ActualizarNacimientosAtencion($oNacimientos, $oDoAtencion->idAtencion)){
                dd('AtencionNacimiento::ActualizarNacimientosAtencion FAIL');
            }
        }
            
        // 'Agregar causa externa de morbilidad para paciente de emergencia
        if ($oDoAtencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios || $oDoAtencion->idTipoServicio == sghTipoServicio::sghEmergenciaObservacion){
            $oDOAtencionEmergencia->IdAtencion = $oDoAtencion->IdAtencion;
            if( !DOAtencionEmergencia::Insertar($oDOAtencionEmergencia)){
                dd('DOAtencionEmergencia::Insertar FAIL');
            }
        }

        //     '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento
        //     '****Asocia la Cuenta de la madre con la cuenta con el hijo..................tabla: AtencionesHijoMadre
        if( AtencionNacimiento::AsignaNULLidPacienteNacido($oDOPaciente->idPaciente) == false){
            dd('AtencionNacimiento::AsignaNULLidPacienteNacido FAIL');
        }

        $oDoAtencionesHijoMadre->idAtencion = $oDoAtencion->idAtencion;
        if( !AtencionHijoMadre::Eliminar($oDoAtencionesHijoMadre)){
            dd('AtencionHijoMadre::Eliminar FAIL');
        }

        if( $lnIdNacimientoSeleccionado > 0){
            $lnIdAtencionMadre = null; //long
            $oDOAtencionNacimiento->IdNacimiento = $lnIdNacimientoSeleccionado;

            if (AtencionNacimiento::SeleccionarPorId($oDOAtencionNacimiento)==true){
                $lnIdAtencionMadre = $oDOAtencionNacimiento->IdAtencion;
                $oDOAtencionNacimiento->IdPacienteNacido = $oDOPaciente->IdPaciente;

                if(!AtencionNacimiento::Modificar($oDOAtencionNacimiento) ){
                    dd('AtencionHijoMadre::Eliminar FAIL');
                }

                $oDoAtencionesHijoMadre->idAtencion = $oDoAtencion->IdAtencion;

                if (AtencionHijoMadre::SeleccionarPorId($oDoAtencionesHijoMadre) == true){
                    $oDoAtencionesHijoMadre->idAtencionMadre = $lnIdAtencionMadre;
                    $oDoAtencionesHijoMadre->IdUsuarioAuditoria = $oDOPaciente->IdUsuarioAuditoria;
                    if( AtencionesHijoMadre::Modificar($oDoAtencionesHijoMadre) == true) {
                        dd('AtencionesHijoMadre::Modificar FAIL');
                    }
                }else {
                    $oDoAtencionesHijoMadre->idAtencion = $oDoAtencion->IdAtencion;
                    $oDoAtencionesHijoMadre->idAtencionMadre = $lnIdAtencionMadre;
                    if( AtencionHijoMadre::Insertar($oDoAtencionesHijoMadre) == true){
                        dd('AtencionHijoMadre::Insertar FAIL');
                    }
                }
            }
        }

        // 'datos adicionales
        // 'If $oDoAtencion->idTipoServicio = sghEmergenciaConsultorios And $oDoAtencion->idFuenteFinanciamiento = 3 Then
        
        $nowDB = nowDB();
        if ($oDoAtencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios){
            $oDoFactOrdenServEmer = new FactOrdenServicio();
            $orden = 0; //long
            $oDoFactOrdenServEmer->FechaCreacion = $nowDB->format('d/m/Y h:i');
            $oDoFactOrdenServEmer->IdCuentaAtencion = $oDoAtencion->IdCuentaAtencion;
            $oDoFactOrdenServEmer->IdServicioPaciente = $oDoAtencion->IdServicioIngreso;
            $oDoFactOrdenServEmer->IdEstadoFacturacion = 1;              //'Registrado
            $oDoFactOrdenServEmer->IdPaciente = $oDoAtencion->idPaciente;
            $oDoFactOrdenServEmer->IdPuntoCarga = 1;   //'Consumo Servicio;
            $oDoFactOrdenServEmer->IdTipoFinanciamiento = $oDoAtencion->IdFormaPago;             //'(Contado,sis,soat,convenio,exonerado);
            $oDoFactOrdenServEmer->idFuenteFinanciamiento = $oDoAtencion->idFuenteFinanciamiento;
            $oDoFactOrdenServEmer->idUsuario = auth()->id();
            $oDoFactOrdenServEmer->fechaDespacho = $nowDB->format('d/m/Y h:i');
            $oDoFactOrdenServEmer->IdUsuarioDespacho = $oDoAtencion->IdUsuarioAuditoria;
            $oDoFactOrdenServEmer->FechaHoraRealizaCpt = $nowDB->format('d/m/Y h:i');


            if( ReglasFacturacion::TiposFinanciamientoGeneraReciboPago($oDoAtencion->IdFormaPago) == true) {
                if( !FactOrdenServicio::InsertarPrioridadParticular($oDoFactOrdenServEmer, $oDoAtencion->IdTipoGravedad)) {
                    dd('FactOrdenServicio::InsertarPrioridadParticular FAIL');
                }
            } else {
                $orden = FactOrdenServicio::InsertarPrioridad($oDoFactOrdenServEmer, $oDoAtencion->IdTipoGravedad);
            }
        }
            
        $mo_DoAtencionDatosAdicionales->idAtencion = $oDoAtencion->IdAtencion;
        if( !DOAtencionDatosAdicionales::Insertar($mo_DoAtencionDatosAdicionales)){
            dd('DOAtencionDatosAdicionales::Insertar FAIL');
        }

        if( $mo_DoAtencionDatosAdicionales->idSiaSis > 0){
            Procedure::AuditoriaAgregarV(auth()->id(), "A", $oDoAtencion->IdCuentaAtencion, "FUA", 1345, $lcNombrePc, "Cod.Prestacion FUA: " . $mo_DoAtencionDatosAdicionales->FuaCodigoPrestacion . " Nro Cuenta: " . $oDoAtencion->IdCuentaAtencion);
        }
        
        if( !DoAtencionDatosAdicionales::AgregarDatosAdicionalesNroexp($mo_DoAtencionDatosAdicionales)) {
            dd('DoAtencionDatosAdicionales::AgregarDatosAdicionalesNroexp FAIL');
        }

        return true;
    }
}