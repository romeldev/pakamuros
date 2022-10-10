<?php

namespace App\SIGH\SIGHNegocios;

use App\Models\Facturacion\Paciente;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\AtencionDatosAdicionales;
use App\SIGH\SIGHCommon\AtencionEmergencia;
use App\SIGH\SIGHCommon\Auditoria;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\EstanciaHospitalaria;
use App\SIGH\SIGHCommon\FactCatalogoServiciosHosp;
use App\SIGH\SIGHCommon\FactOrdenServicio;
use App\SIGH\SIGHCommon\FactOrdenServicioPago;
use App\SIGH\SIGHCommon\FacturacionServicioDespacho;
use App\SIGH\SIGHCommon\FacturacionServicioFinanciamiento;
use App\SIGH\SIGHCommon\FacturacionServicioPago;
use App\SIGH\SIGHCommon\HistoriaSolicitada;
use App\SIGH\SIGHSis\ReglasFacturacion;
use App\SIGH\SIGHSis\ReglasSISgalenhos;
use Carbon\Carbon;
use sghEstadoCuenta;
use sghFuenteFinanciamiento;
use sghTipoNumeracionDeNroHistoria;
use sghTipoProducto;
use sghTipoServicio;

class AtencionEmerg {
    
    public $request;

    public $paciente;

    public $financiamientoGeneraPago;

    public CuentaAtencion $cuentaAtencion;

    public Atencion $atencion;

    public function registrar($request)
    {
        $this->request = $request;

        $this->paciente = Paciente::find($request->IdPaciente);


        $this->financiamientoGeneraPago = ReglasFacturacion::TiposFinanciamientoGeneraReciboPago($request->IdFormaPago); 


        // 'Agregar cuenta atencion
        $this->saveCuentaAtencion();

        // 'Agregar atencion
        $this->saveAtencion();

        // 'Agregar solicitud de prestamo
        $this->saveSolicitudPrestamo();

        // 'Modificar la atencion asociada si es que la tuviera

        // 'Coloca los datos de alta

        // 'Agregar diagnosticos

        // '**************************Solo para el caso de CONSULTORIO DE EMERGENCIA*******************
        $this->saveSoloEmergencia();

        // 'Agregar estancia en el servicio
        $this->saveEstanciaIngreso();

        // 'En el caso de consultorios de emrgencia no se registra nro de cama
        $this->saveCama();

        // 'Agregar causa externa de morbilidad para paciente de emergencia
        $this->saveCausasEM();

        // '****Actualiza Dato del Recien Nacido (que est� en la Cuenta de la Madre)....tabla: AtencionesNacimiento (ANALIZAR EN ESTE PROCESO)

        // 'datos adicionales
        $this->saveDatosAdicionales();
    }

    public function saveDatosAdicionales()
    {
        if( $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios){
            $factOrdenServicio = new FactOrdenServicio();
            $factOrdenServicio->FechaCreacion = now();
            $factOrdenServicio->IdCuentaAtencion = $this->atencion->IdCuentaAtencion;
            $factOrdenServicio->IdServicioPaciente = $this->atencion->IdServicioIngreso;
            $factOrdenServicio->IdEstadoFacturacion = 1;               //'Registrado
            $factOrdenServicio->IdPaciente = $this->atencion->IdPaciente;
            $factOrdenServicio->IdPuntoCarga = 1;   //'Consumo Servicio
            $factOrdenServicio->idTipoFinanciamiento = $this->atencion->IdFormaPago;             //'(Contado,sis,soat,convenio,exonerado)
            $factOrdenServicio->idFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento;
            $factOrdenServicio->IdUsuario = auth()->id();
            $factOrdenServicio->FechaDespacho = now();
            $factOrdenServicio->IdUsuarioDespacho = auth()->id();
            $factOrdenServicio->FechaHoraRealizaCpt = now();
            // $factOrdenServicio->save();
            //TODO: no se guarda este modelo, solo se settea para ejecutar los procedimientos alamacenados acontinuacion

            // dd('factOrdenServicio', $factOrdenServicio->toArray());
            if($this->financiamientoGeneraPago){
                // TODO: no existe procedimiento en db jaen
                // exec GenerarEnfermeriaParticular
                // oFactOrdenesServicio.InsertarPrioridadParticular(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad) Then
            }else{
                // TODO: no existe procedimiento en db jaen
                // exec FactOrdenServicioAgregarPrioridad
                // $Orden = oFactOrdenesServicio.InsertarPrioridad(oDoFactOrdenServEmer, oDoAtencion.IdTipoGravedad)
            }
        }

        $atencionDatosAdicionales = new AtencionDatosAdicionales();
        $atencionDatosAdicionales->IdMedicoRespNacimiento = $this->request->IdMedicoNacimiento;
        $atencionDatosAdicionales->IdTipoReferenciaOrigen = $this->request->IdTipoReferenciaOrigen;

        if( $this->request->IdTipoReferenciaOrigen == 1){
            $atencionDatosAdicionales->IdEstablecimientoOrigen = $this->request->IdEstablecimientoOrigen;
            $atencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = null;
        }else{
            $atencionDatosAdicionales->IdEstablecimientoOrigen = null;
            $atencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = $this->request->IdEstablecimientoOrigen;
        }

        $atencionDatosAdicionales->RecienNacido = $this->request->RecienNacido == 1;
        $atencionDatosAdicionales->HuboInfeccionIntraHospitalaria = false;
        $atencionDatosAdicionales->nroReferenciaOrigen = $this->request->NroReferenciaOrigen;
        $atencionDatosAdicionales->DireccionDomicilio = $this->paciente->DireccionDomicilio;
        $atencionDatosAdicionales->NombreAcompaniante = $this->request->NombreAcompaniante;

        if( $this->request->IdFuenteFinanciamiento == sghFuenteFinanciamiento::sghFFSIS){
            $lnAfiliacionSIS4 = null;
            $lcSIScodigo = null;
            $lcCodigoEstablecimientoAdscripcionSIS = null;
            
            $sisFiliacion = ReglasSISgalenhos::SisFiliacionesDevuelveKEY(
                $this->paciente->ApellidoPaterno,
                $this->paciente->ApellidoMaterno,
                $this->paciente->PrimerNombre,
                $this->paciente->FechaNacimiento
            );

            if($sisFiliacion){
                $lnAfiliacionSIS4 = $sisFiliacion->idSiasis;
                $lcSIScodigo = $sisFiliacion->Codigo;
                $lcCodigoEstablecimientoAdscripcionSIS = substr('00000'.$sisFiliacion->CodigoEstablAdscripcion, -5);
            }

            $atencionDatosAdicionales->IdSiaSis = $lnAfiliacionSIS4;
            $atencionDatosAdicionales->SisCodigo = $lcSIScodigo;
            $atencionDatosAdicionales->FuaCodigoPrestacion = $this->request->CodigoPrestacion;

            //TODO: este procedimiento no existe en la version anterior
            // $row = Procedure::ObtenerCodPrestacion($request['registroIdServicioIngreso'], $this->atencion->IdAtencion)[0]?? null;
        }else{
            $atencionDatosAdicionales->IdSiaSis = null;
            $atencionDatosAdicionales->SisCodigo = null;
            $atencionDatosAdicionales->FuaCodigoPrestacion = null;
        }

        $atencionDatosAdicionales->idAtencion = $this->atencion->IdAtencion;
        // $atencionDatosAdicionales->NroExpediente = $this->request->NroExpediente; //NOTE: no implementado en la vista
        $atencionDatosAdicionales->save();
        
        if( $atencionDatosAdicionales->IdSiaSis > 0){
            Auditoria::AgregarV(auth()->id(), "A", $this->atencion->IdCuentaAtencion, "FUA", 1345, deviceName(), "Cod.Prestacion FUA: ".$atencionDatosAdicionales->FuaCodigoPrestacion." N° Cuenta: ".$this->atencion->IdCuentaAtencion);
        }
        // dd('atencionDatosAdicionales', $atencionDatosAdicionales->toArray());
    }

    public function saveCausasEM()
    {
        $atencionEmergencia = new AtencionEmergencia(); //NOTE: actualizar modelo db
        $atencionEmergencia->IdAtencion = $this->atencion->IdAtencion;
        $atencionEmergencia->IdCausaExternaMorbilidad = $this->request->IdCausaExternaMorbilidad;
        $atencionEmergencia->IdClaseAccidente = $this->request->IdClaseAccidente;
        $atencionEmergencia->IdGrupoOcupacionalALAB = $this->request->IdGrupoOcupacionalALAB;
        $atencionEmergencia->IdLugarEvento = $this->request->IdLugarEvento;
        $atencionEmergencia->IdPosicionLesionadoALAB = $this->request->IdPosicionLesionadoALAB;
        $atencionEmergencia->IdRelacionAgresorVictima = $this->request->IdRelacionAgresorVictima;
        $atencionEmergencia->IdSeguridad = $this->request->IdSeguridad;
        $atencionEmergencia->IdTipoAgenteAGAN = $this->request->IdTipoAgenteAGAN;
        $atencionEmergencia->IdTipoEvento = $this->request->IdTipoEvento;
        $atencionEmergencia->IdTipoTransporte = $this->request->IdTipoTransporte;
        $atencionEmergencia->IdTipoVehiculo = $this->request->IdTipoVehiculo;
        $atencionEmergencia->IdUbicacionLesionado = $this->request->IdUbicacionLesionado;
        // 'PJLLE 20022017
        // .TiempoEnfermedad = Me.txtTE.Text
        // .MotivoConsulta = Me.txtMC.Text
        // .Relato = Me.txtRE.Text
        // .Antecedentes = Me.txtAN.Text
        // .EFGeneral = Me.txtGE.Text
        // .EFRespiratorio = Me.txtRES.Text
        // .EFCardiovascular = Me.txtCA.Text
        // .EFAbdomen = Me.txtAB.Text
        // .EFNeurologico = Me.txtNE.Text
        // .EFGenitorurinario = Me.txtGEN.Text
        // .EFLocomotor = Me.txtLO.Text
        // .EFOtros = Me.txtOT.Text
        // .Evolucion = Me.txtEvolucion.Text
        $atencionEmergencia->save();
        // dd('atencionEmergencia', $atencionEmergencia->toArray());
    } 

    public function saveCama()
    {
        if($this->atencion->IdTipoServicio==sghTipoServicio::sghHospitalizacion || $this->atencion->servicioIngreso->EsObservacionEmergencia ){
            // exec CamasLimpiaIdPaciente
            Cama::where('IdPaciente', $this->request->IdPaciente)->update([
                'IdPaciente' => null,
                'IdEstadoCama' => 1,
            ]);
            // exec CamasActualizaIdPaciente
            Cama::where('IdCama', $this->request->IdCamaIngreso)->update([
                'IdEstadoCama' => 3,
                'idCondicionOcupacion' => 1,
                'IdPaciente' => $this->request->IdPaciente
            ]);
        }
    }

    public function saveEstanciaIngreso()
    {
        $FechaHoraRegistro = Carbon::parse($this->request->FechaHoraIngreso);

        $ocupacion = new  EstanciaHospitalaria();
        $ocupacion->IdServicio = $this->request->IdServicioIngreso;
        $ocupacion->IdMedicoOrdena = $this->request->IdMedicoIngreso;
        $ocupacion->FechaOcupacion = $FechaHoraRegistro->format('d-m-Y');
        $ocupacion->HoraOcupacion = $FechaHoraRegistro->format('H:i');
        $ocupacion->IdCama = $this->request->IdCamaIngreso;

        $ocupacion->Secuencia = 1;
        $ocupacion->FechaDesocupacion = null;
        $ocupacion->HoraDesocupacion = null;
        $ocupacion->DiasEstancia = 0;
        $ocupacion->IdFacturacionServicio = null;
        $ocupacion->LlegoAlServicio = true;
        $ocupacion->save();
        // dd('ocupacion', $ocupacion->toArray());
    }

    public function saveSoloEmergencia()
    {
        $oDoCatalogoServicioHosp = new FactCatalogoServiciosHosp();
        $lnIdServicio = ReglasFacturacion::ObtenerCodigoDeConsultaDeEmergencia();

        if( $lnIdServicio > 0) {
            $lnPrecioUnitario = 0;
            $oDoCatalogoServicioHosp->PrecioUnitario = 0;
            $lnIdTipoFinanciamiento = $this->atencion->IdFormaPago;

            $lnIdFuenteFinanciamiento = $this->atencion->idFuenteFinanciamiento;
            $oDoCatalogoServicioHosp = ReglasFacturacion::CatalogoServiciosHospSeleccionarPorId($lnIdServicio, $lnIdTipoFinanciamiento);
            
            if( $oDoCatalogoServicioHosp->PrecioUnitario == 0 && $oDoCatalogoServicioHosp->SeUsaSinPrecio == false){
                $lcCodigoNombre = ReglasComunes::DevuelveNombreMedicamentoOServicioSegunId($lnIdServicio, sghTipoProducto::sghServicio);
                $errorMessage = "Tiene problemas con el ID SERVICIO: ".$lcCodigoNombre." para el PRODUCTO/PLAN: ".$this->atencion->IdFormaPago." ...consulte al ADMINISTRADOR DEL SISTEMA....";
                throw new \Exception($errorMessage);
            }else{
                $lnPrecioUnitario = $oDoCatalogoServicioHosp->PrecioUnitario;
            }

            // 'Crear orden de servicio
            $factOrdenServicio = new FactOrdenServicio(); //NOTE: compara model db
            $factOrdenServicio->FechaCreacion = now();
            $factOrdenServicio->IdCuentaAtencion = $this->atencion->IdCuentaAtencion;
            $factOrdenServicio->IdServicioPaciente = $this->atencion->IdServicioIngreso;
            $factOrdenServicio->IdEstadoFacturacion = 1;               //'Registrado
            $factOrdenServicio->IdPaciente = $this->atencion->IdPaciente;
            $factOrdenServicio->IdPuntoCarga = 10;                      //'Admision de emergencia
            $factOrdenServicio->idTipoFinanciamiento = $lnIdTipoFinanciamiento;
            $factOrdenServicio->idFuenteFinanciamiento = $lnIdFuenteFinanciamiento;
            $factOrdenServicio->IdUsuario = auth()->id();
            $factOrdenServicio->FechaDespacho = $factOrdenServicio->FechaCreacion;
            $factOrdenServicio->IdUsuarioDespacho = auth()->id();
            $factOrdenServicio->save();
            // dd($factOrdenServicio->toArray());
          
            if( $this->financiamientoGeneraPago){
                // '***********Contado ***********
                $factOrdenServicioPago = new FactOrdenServicioPago();   //NOTE: comparar model db
                $factOrdenServicioPago->FechaCreacion = $factOrdenServicio->FechaCreacion;
                $factOrdenServicioPago->IdEstadoFacturacion = 1;   //'Registrado
                $factOrdenServicioPago->idOrden = $factOrdenServicio->IdOrden;
                $factOrdenServicioPago->IdUsuario = auth()->id();
                $factOrdenServicioPago->ImporteExonerado = 0;
                $factOrdenServicioPago->save();
                // dd('factOrdenServicioPago', $factOrdenServicioPago->toArray());
            }

            // 'Despachos
            $facturacionServicioDespacho = new FacturacionServicioDespacho(); //NOTE: compara model db
            $facturacionServicioDespacho->cantidad = 1;
            $facturacionServicioDespacho->idOrden = $factOrdenServicio->IdOrden;
            $facturacionServicioDespacho->IdProducto = $lnIdServicio;
            $facturacionServicioDespacho->Precio = $lnPrecioUnitario;
            $facturacionServicioDespacho->Total = $lnPrecioUnitario;
            // $facturacionServicioDespacho->idReceta = 0; //NOTE: no exite en db antigua (descomentar)
            $facturacionServicioDespacho->save();
            // dd('facturacionServicioDespacho', $facturacionServicioDespacho->toArray());
           
            // 'Crear Detalle de servicio
            if($this->financiamientoGeneraPago){
                // '***********Contado ***********
                $facturacionServicioPago = new FacturacionServicioPago();
                $facturacionServicioPago->Cantidad = 1;
                $facturacionServicioPago->idOrdenPago = $factOrdenServicioPago->idOrdenPago;
                $facturacionServicioPago->idProducto = $lnIdServicio;
                $facturacionServicioPago->Precio = $lnPrecioUnitario;
                $facturacionServicioPago->Total = $lnPrecioUnitario;
                $facturacionServicioPago->save();
                // dd('facturacionServicioPago', $facturacionServicioPago->toArray());
            }else{
                // '***********Sis,Soat,exoneracion, convenio ***********
                $facturacionServicioFinanciamiento = new FacturacionServicioFinanciamiento();
                $facturacionServicioFinanciamiento->CantidadFinanciada = 1;
                $facturacionServicioFinanciamiento->FechaAutoriza = now();
                $facturacionServicioFinanciamiento->idorden = $factOrdenServicio->IdOrden;
                $facturacionServicioFinanciamiento->idproducto = $lnIdServicio;
                $facturacionServicioFinanciamiento->IdTipoFinanciamiento = $lnIdTipoFinanciamiento;
                $facturacionServicioFinanciamiento->IdUsuarioAutoriza = auth()->id();
                $facturacionServicioFinanciamiento->PrecioFinanciado = $lnPrecioUnitario;
                $facturacionServicioFinanciamiento->TotalFinanciado = $lnPrecioUnitario;
                $facturacionServicioFinanciamiento->idFuenteFinanciamiento = $lnIdFuenteFinanciamiento;
                $facturacionServicioFinanciamiento->save();
                // dd('facturacionServicioFinanciamiento', $facturacionServicioFinanciamiento->toArray());
            }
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
        $this->atencion->idFuenteFinanciamiento = $this->request->IdFuenteFinanciamiento; 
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
        $this->cuentaAtencion->IdEstado = 1;   // 'Estado de la cuenta = ABIERTO
        // $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghAbierto;   // 'Estado de la cuenta = ABIERTO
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

    // EXTERNAS

    public function verSiTieneServicioAutomaticoPorEstancia()
    {
        // VerSiTieneServicioAutomaticoPorEstancia = ""
        $oRsTmp = Procedure::FactOrdenServicioPagosPorIdAtencion($this->atencion->IdAtencion);
        
        if($this->atencion->IdTipoServicio == 3){
            $oRsTmpFilter = $oRsTmp->where('IdPuntoCarga', 9);
        }else{
            $oRsTmpFilter = $oRsTmp->where('IdPuntoCarga', 10);
        }

        if( $oRsTmpFilter->count() > 0){
            $pagos = $oRsTmpFilter->pluck('idOrdenPago')->implode(", ");

            if($pagos){
                return "(Ord.Pago)= $pagos";
            }else{
                return "Pago Consulta";
            }
        }else {
            return "Pago Consulta";
        }
    }
}