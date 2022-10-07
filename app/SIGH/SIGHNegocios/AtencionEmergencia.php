<?php

namespace App\SIGH\SIGHNegocios;

use App\Models\Facturacion\Paciente;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\HistoriaSolicitada;
use App\SIGH\SIGHSis\ReglasFacturacion;
use Carbon\Carbon;
use sghEstadoCuenta;
use sghTipoNumeracionDeNroHistoria;

class AtencionEmergencia {
    
    public $request;

    public $paciente;

    public CuentaAtencion $cuentaAtencion;

    public Atencion $atencion;

    public function registrar($request)
    {
        $this->request = $request;

        $this->paciente = Paciente::find($request->IdPaciente);

        // 'Agregar cuenta atencion
        // $this->saveCuentaAtencion();

        // 'Agregar atencion
        // $this->saveAtencion();

        // 'Agregar solicitud de prestamo
        // $this->saveSolicitudPrestamo();

        // 'Modificar la atencion asociada si es que la tuviera

        // 'Coloca los datos de alta

        // 'Agregar diagnosticos

        // '**************************Solo para el caso de CONSULTORIO DE EMERGENCIA*******************

        $this->saveSoloEmergencia();

            // 'Agregar estancia en el servicio

            // 'En el caso de consultorios de emrgencia no se registra nro de cama

            // 'Agregar causa externa de morbilidad para paciente de emergencia

        // '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento (ANALIZAR EN ESTE PROCESO)
    }

    public function saveSoloEmergencia()
    {
        // Dim lnIdServicio As Long
        // Dim lnPrecioUnitario As Double
        // Dim oDoCatalogoServicioHosp As New DOFinanciamientoCatalogoServ
        // Dim lnIdtipoFinanciamiento As Long: Dim lnIdFuenteFinanciamiento As Long

        $lnIdServicio = ReglasFacturacion::ObtenerCodigoDeConsultaDeEmergencia();

        dd($lnIdServicio);

        if( $lnIdServicio > 0) {
            // lnPrecioUnitario = 0
            // oDoCatalogoServicioHosp.PrecioUnitario = 0
            // lnIdtipoFinanciamiento = oDoAtencion.IdFormaPago
            // lnIdFuenteFinanciamiento = oDoAtencion.idFuenteFinanciamiento
            // Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
            // If oDoCatalogoServicioHosp.PrecioUnitario = 0 And oDoCatalogoServicioHosp.SeUsaSinPrecio = False Then
            // lcCodigoNombre = oBuscaCodigoNombre.DevuelveNombreMedicamentoOServicioSegunId(lnIdServicio, sghServicio)
            // ms_MensajeError = "Tiene problemas con el ID SERVICIO: " & lcCodigoNombre & Chr(13) & "para el PRODUCTO/PLAN: " & oDoAtencion.IdFormaPago & Chr(13) & "...consulte al ADMINISTRADOR DEL SISTEMA...."
            // bProcesoOK = False: GoTo Terminar
            // Else
            // lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
            // End If

            // 'Crear orden de servicio
            // Dim oDoFactOrdenServ As New DoFactOrdenServ
            // Dim oDOFactOrdenServicioPagos As New DoFactOrdenServPagos
            // With oDoFactOrdenServ
            //     .FechaCreacion = lcBuscaParametro.RetornaFechaHoraServidorSQL()
            //     .IdCuentaAtencion = oDoAtencion.IdCuentaAtencion
            //     .IdServicioPaciente = oDoAtencion.idServicioIngreso
            //     .IdEstadoFacturacion = 1               'Registrado
            //     .idPaciente = oDoAtencion.idPaciente
            //     .IdPuntoCarga = 10                      'Admisi�n de emergencia
            //     .IdTipoFinanciamiento = lnIdtipoFinanciamiento
            //     .idFuenteFinanciamiento = lnIdFuenteFinanciamiento
            //     .idUsuario = oDoAtencion.IdUsuarioAuditoria
            //     .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            //     .fechaDespacho = .FechaCreacion
            //     .IdUsuarioDespacho = oDoAtencion.IdUsuarioAuditoria
            // End With
            // If Not oFactOrdenesServicio.Insertar(oDoFactOrdenServ) Then
            //     bProcesoOK = False: ms_MensajeError = oFactOrdenesServicio.MensajeError: GoTo Terminar
            // End If
            // If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
            //     '***********Contado ***********
            //     With oDOFactOrdenServicioPagos
            //         .FechaCreacion = oDoFactOrdenServ.FechaCreacion
            //         .IdEstadoFacturacion = 1   'Registrado
            //         .idorden = oDoFactOrdenServ.idorden
            //         .idUsuario = oDoAtencion.IdUsuarioAuditoria
            //         .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            //     End With
            //     If Not oFactServicioPagos.Insertar(oDOFactOrdenServicioPagos) Then
            //         bProcesoOK = False: ms_MensajeError = oFactServicioPagos.MensajeError: GoTo Terminar
            //     End If
            // End If
            // 'Despachos
            // Dim oDoFacturacionServicioDesp As New DoFacturacionServicioDespacho
            // If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = False Then
            //     lnPrecioUnitario = 0
            //     oDoCatalogoServicioHosp.PrecioUnitario = 0
            //     Set oDoCatalogoServicioHosp = mo_ReglasFacturacion.CatalogoServiciosHospSeleccionarPorId(lnIdServicio, lnIdtipoFinanciamiento)
            //     If oDoCatalogoServicioHosp.PrecioUnitario = 0 Then
            //         lnPrecioUnitario = 0
            //     Else
            //         lnPrecioUnitario = oDoCatalogoServicioHosp.PrecioUnitario
            //     End If
            // End If
            // With oDoFacturacionServicioDesp
            //     .cantidad = 1
            //     .idorden = oDoFactOrdenServ.idorden
            //     .idproducto = lnIdServicio
            //     .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            //     .Precio = lnPrecioUnitario
            //     .total = lnPrecioUnitario
            //     .idReceta = 0
            // End With
            // If Not oFacturacionServicioDespacho.Insertar(oDoFacturacionServicioDesp) Then
            //         bProcesoOK = False: ms_MensajeError = oFacturacionServicioDespacho.MensajeError: GoTo Terminar
            // End If
            // 'Crear Detalle de servicio
            // If mo_ReglasFacturacion.TiposFinanciamientoGeneraReciboPago(lnIdtipoFinanciamiento, oConexion) = True Then
            //     '***********Contado ***********
            //     Dim oDoFacturacionServicioPagos As New DoFacturacionServicioPagos
            //     With oDoFacturacionServicioPagos
            //         .cantidad = 1
            //         .idOrdenPago = oDOFactOrdenServicioPagos.idOrdenPago
            //         .idproducto = lnIdServicio
            //         .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            //         .Precio = lnPrecioUnitario
            //         .total = lnPrecioUnitario
            //     End With
            //     If Not oFacturacionServicioPagos.Insertar(oDoFacturacionServicioPagos) Then
            //         bProcesoOK = False: ms_MensajeError = oFacturacionServicioPagos.MensajeError: GoTo Terminar
            //     End If
            // Else
            //     '***********Sis,Soat,exoneracion, convenio ***********
            //     Dim oDoFacturacionServicioFinanc As New DoFacturacionServicioFin
            //     With oDoFacturacionServicioFinanc
            //         .CantidadFinanciada = 1
            //         .FechaAutoriza = lcBuscaParametro.RetornaFechaHoraServidorSQL()
            //         .idorden = oDoFactOrdenServ.idorden
            //         .idproducto = lnIdServicio
            //         .IdTipoFinanciamiento = lnIdtipoFinanciamiento
            //         .IdUsuarioAuditoria = oDoAtencion.IdUsuarioAuditoria
            //         .IdUsuarioAutoriza = oDoAtencion.IdUsuarioAuditoria
            //         .PrecioFinanciado = lnPrecioUnitario
            //         .TotalFinanciado = lnPrecioUnitario
            //         .idFuenteFinanciamiento = lnIdFuenteFinanciamiento
            //     End With
            //     If Not oFacturacionServicioFinan.Insertar(oDoFacturacionServicioFinanc) Then
            //         bProcesoOK = False: ms_MensajeError = oFacturacionServicioFinan.MensajeError: GoTo Terminar
            //     End If
            // End If
        }
    }

    public function saveSolicitudPrestamo()
    {
        if( in_array($this->paciente->IdTipoNumeracion, [
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica,
            sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada
            ])
        ){
            // InicializarPrestamoAutomaticoEmerg()
            $historiaSolicitada = new HistoriaSolicitada();
            $historiaSolicitada->IdPaciente = $this->paciente->IdPaciente;
            $historiaSolicitada->fechaSolicitud = now()->format('d-m-Y');
            $historiaSolicitada->horaSolicitud = now()->format('H:i');
            $historiaSolicitada->fechaRequerida = $this->atencion->FechaIngreso;
            $historiaSolicitada->horaRequerida = $this->atencion->HoraIngreso;
            $historiaSolicitada->IdMotivo = 1;
            $historiaSolicitada->IdServicio = $this->atencion->IdServicioIngreso;
            $historiaSolicitada->Observacion = "ADMISION EMERGENCIA: Fecha Ingreso: ".$this->atencion->FechaIngreso;
            $historiaSolicitada->IdAtencion = $this->atencion->IdAtencion;
            $historiaSolicitada->save();
        }
    }

    public function saveAtencion()
    {
        $FechaHoraRegistro = Carbon::parse($this->request->FechaHoraIngreso);
        $this->atencion = new Atencion();
        $this->atencion->IdCuentaAtencion = $this->cuentaAtencion->IdCuentaAtencion;
        $this->atencion->IdEspecialidadMedico = $this->request->IdEspecialidad;
        $this->atencion->IdMedicoIngreso = $this->request->IdMedicoIngreso;
        $this->atencion->IdMedicoEgreso = null;
        $this->atencion->IdServicioIngreso = $this->request->IdServicioIngreso;
        $this->atencion->IdOrigenAtencion = $this->request->IdOrigenAtencion;
        $this->atencion->IdPaciente = $this->request->IdPaciente;
        $this->atencion->IdDestinoAtencion = 0;
        $this->atencion->HoraIngreso = $FechaHoraRegistro->format('H:i');
        $this->atencion->FechaIngreso = $FechaHoraRegistro->format('d-m-Y');
        $this->atencion->FechaEgreso = null;
        $this->atencion->HoraEgreso = null;
        $this->atencion->IdTipoServicio = $this->request->IdTipoServicio;
        $this->atencion->Edad = $this->request->Edad;
        $this->atencion->IdTipoEdad = $this->request->IdTipoEdad;
        $this->atencion->IdPaciente = $this->request->IdPaciente;


        $IdTipoCondicionALEstab = null;
        $IdTipoCondicionAlServicio = null;

        // 'Estos datos llenaran  en el modulo de registro de atenciones
        ReglasComunes::TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
            $IdTipoCondicionALEstab,
            $IdTipoCondicionAlServicio,
            $this->atencion->FechaIngreso,
            $this->atencion->IdAtencion,
            $this->atencion->IdServicioIngreso,
            $this->atencion->IdPaciente,
        );
        // dd([
        //     'IdTipoCondicionALEstab' => $IdTipoCondicionALEstab,
        //     'IdTipoCondicionAlServicio' => $IdTipoCondicionAlServicio,
        // ]);

        $this->atencion->IdTipoCondicionALEstab = $IdTipoCondicionALEstab;
        $this->atencion->IdTipoCondicionAlServicio = $IdTipoCondicionAlServicio;
        // $this->atencion->idcondicionMAterna = CargaCondicionMaterna(chkGestante.Value, chkPuerpera.Value, chkNinguna.Value);
        $this->atencion->FechaEgresoAdministrativo = 0;
        $this->atencion->IdCamaIngreso = $this->request->IdCamaIngreso;
        $this->atencion->HoraEgresoAdministrativo = null;

        $this->atencion->IdCamaEgreso = $this->request->IdServicioIngreso;
        $this->atencion->IdCondicionAlta = 0;

        // If mi_Opcion = sghModificar Then
        //     If lcUltimoCodigoDeServicioTransferido <> "" Then
        //             Dim oDOServicioH As New doServicio
        //             Set oDOServicioH = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
        //             .IdServicioEgreso = oDOServicioH.IdServicio
        //             .IdCamaEgreso = 0
        //             Set oDOServicioH = Nothing
        //     Else
        //         '.IdServicioEgreso = Val(Me.txtIdServicioIngreso.Tag)
        //     End If
        // ElseIf
        $this->atencion->IdServicioEgreso = $this->request->IdServicioIngreso;
            
        $this->atencion->IdTipoAlta = 0;
        $this->validaPrioridad = true;
        if( $this->request->IdTipoGravedad == $this->atencion->IdTipoGravedad){
            $this->validaPrioridad = false;
        }
        
        $this->atencion->IdTipoGravedad = $this->request->IdTipoGravedad;
        $this->atencion->IdFormaPago = $this->request->IdFormaPago;            // 'Tiposfinanciamiento-->Credito Hospitalario
        $this->atencion->IdFuenteFinanciamiento = $this->request->IdFuenteFinanciamiento; 
        $this->atencion->IdEstadoAtencion = 1;

        // If mi_Opcion = sghModificar And Me.ucTransferenciasDetalleDiag1.getIdServicioUltimaTransferencia() = 0 Then
        //     .IdServicioEgreso = .IdServicioIngreso
        // End If
        $this->atencion->save();
        // dd($this->atencion->toArray());
    }

    public function saveCuentaAtencion()
    {
        $FechaHoraRegistro = Carbon::parse($this->request->FechaHoraIngreso);
        $this->cuentaAtencion = new CuentaAtencion();
        $this->cuentaAtencion->IdPaciente = $this->request->IdPaciente;
        $this->cuentaAtencion->TotalAsegurado = 0;
        $this->cuentaAtencion->TotalExonerado = 0;
        $this->cuentaAtencion->TotalPagado = 0;
        $this->cuentaAtencion->TotalPorPagar = 0;
        $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghAbierto;   // 'Estado de la cuenta = ABIERTO
        // 'WCG 10/06
        $this->cuentaAtencion->FechaApertura = $FechaHoraRegistro->format('d-m-Y');
        $this->cuentaAtencion->HoraApertura = $FechaHoraRegistro->format('H:i');
        $this->cuentaAtencion->fechaCierre = null;
        $this->cuentaAtencion->HoraCierre = null;
        $this->cuentaAtencion->save();
        // dd($this->cuentaAtencion->toArray());
        return $this->cuentaAtencion;
    }

    // SUB FUNCTIONS

    public function InicializarPrestamoAutomaticoEmerg()
    {
        
    }
}