<?php

namespace App\SIGH\SIGHGalen;

use App\Services\Parametros;
use App\Services\Procedure;
use App\SIGH\SIGHCommon\Atencion;
use App\SIGH\SIGHCommon\AtencionDatosAdicionales;
use App\SIGH\SIGHCommon\AtencionDiagnostico;
use App\SIGH\SIGHCommon\AtencionEmergencia;
use App\SIGH\SIGHCommon\Auditoria;
use App\SIGH\SIGHCommon\Autogenerado;
use App\SIGH\SIGHCommon\Cama;
use App\SIGH\SIGHCommon\CuentaAtencion;
use App\SIGH\SIGHCommon\EstanciaHospitalaria;
use App\SIGH\SIGHCommon\HistoriaClinica;
use App\SIGH\SIGHCommon\Paciente;
use App\SIGH\SIGHCommon\PacienteDatosAdd;
use App\SIGH\SIGHCommon\FactOrdenServicio;
use App\SIGH\SIGHCommon\FactOrdenServicioPago;
use App\SIGH\SIGHCommon\FacturacionServicioDespacho;
use App\SIGH\SIGHCommon\FacturacionServicioFinanciamiento;
use App\SIGH\SIGHCommon\FacturacionServicioPago;
use App\SIGH\SIGHCommon\FinanciamientoCatalogoServicio;
use App\SIGH\SIGHCommon\HistoriaSolicitada;
use App\SIGH\SIGHCommon\Parametro;
use App\SIGH\SIGHCommon\SunasaPacienteHistorico;
use App\SIGH\SIGHNegocios\ReglasAdmision;
use App\SIGH\SIGHNegocios\ReglasComunes;
use App\SIGH\SIGHSis\ReglasFacturacion;
use App\SIGH\SIGHSis\ReglasSISgalenhos;
use sghEstadoCuenta;
use sghFuenteFinanciamiento;
use sghOpciones;
use sghTipoAccionEmergenciaYHospitalizacion;
use sghTipoNumeracionDeNroHistoria;
use sghTiposDiagnostico;
use sghTipoServicio;
use sghTipoCondicion;
use sghTipoProducto;


class AtencionEmergenciaModificar
{
    public Atencion $atencion; // set

    public CuentaAtencion $cuentaAtencion; // set

    public AtencionEmergencia $atencionEmergencia; // set

    public Paciente $paciente;  // set

    public SunasaPacienteHistorico $sunasa; //set

    public HistoriaClinica $historia;   //set

    public HistoriaSolicitada $historiaSolicitada;

    public PacienteDatosAdd $pacienteDatosAdd;

    public AtencionDatosAdicionales $atencionDatosAdicionales;  //set

    public EstanciaHospitalaria $ocupacionIngreso; //set

    public array $ocupaciones; // ||trasferencias set

    public $diagnosticosIngreso = [];   //set

    public $request;

    // nuevos
    public $validaPrioridad; //tmp

    public $editMode; //ctrl

    public bool $pacienteNuevo = false;

    public function __construct($request, $IdAtencion=null)
    {
        $this->request = $request;
        $this->atencion = $IdAtencion? Atencion::find($IdAtencion): new Atencion();

        if($this->atencion==null){
            $this->editMode = false;
            $this->atencionEmergencia = new AtencionEmergencia();
            $this->cuentaAtencion = new CuentaAtencion();
            $this->atencionDatosAdicionales = new AtencionDatosAdicionales();
        }else {
            $this->editMode = true;
            $this->atencionEmergencia = $this->atencion->atencionEmergencia;
            $this->cuentaAtencion = $this->atencion->cuentaAtencion;
            $this->atencionDatosAdicionales = $this->atencion->datosAdicionales;
        }
    }

    public function cargar()
    {
        // dd($this->cuentaAtencion->toArray());

        // CARGA DATOS DE LA CUENTA ATENCION

        // CARGA DATOS DE LA ATENCION
        $this->cargarAtencion();

        // CARGA DATOS DE LA ATENCION
        $this->cargarPaciente();

        // COMPLETA LOS DATOS DE LA ATENCION
        $this->completaAtencion();

        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        $this->cargarDiagnosticos(sghTiposDiagnostico::sghHospitalizacionIngreso, $this->diagnosticosIngreso);


        // CARGA DATOS DE NACIMIENTO                    TODO: estudiar proceso
        // CARGA DATOS DE DIAGNOSTICOS DE NACIMIENTO    TODO: estudiar proceso

        // CARGA DATOS DE TRANSFERENCIAS    TODO: falta analizar variables de control
        $this->cargarTransferencias();

        // CARGA DATOS DE ATENCIONES DE EMERGENCIA
        $this->cargarAtencionEmergencia();
    }

    public function agregar()
    {

        dd('agregar paciente');
        
        $this->agregarPaciente();
    }

    // FUNCIONES DE GUARDADO
    public function agregarPaciente()
    {
        $IdTipoNumeracionAnterior = $this->historia->getOriginal('IdTipoNumeracion');
        $lIdHistoriaAnterior = $this->historia->getOriginal('HistoriaAnterior');
        $lIdTipoNumeracionAnterior = $this->historia->getOriginal('TipoNumeracion');

        // 'Agregar historia clinica (Si es tenia historia temporal y ahora tiene historia definitiva)
        if(in_array($IdTipoNumeracionAnterior, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])){
            if( $IdTipoNumeracionAnterior ==sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual) {
                $this->historia->save();
            }
        }else if(in_array($this->historia->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada])){
            // 'Si era temporal y ahora es definitiva => Genera y agrega la historia
            
            if( $this->historia->IdTipoNumeracion != sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual){
                $this->historia->NroHistoriaClinica = HistoriaClinica::GenerarNroHistoria($this->paciente->IdTipoNumeracion);
            }

            if( $this->historia->NroHistoriaClinica == 0 && $this->historia->IdTipoNumeracion == sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada){
                throw new \Exception("No se pudo generar el nro de de historia clinica reciclada", 501);
            }
            
            $this->paciente->NroHistoriaClinica = $this->historia->NroHistoriaClinica;
            $this->historia->NroHistoriaClinicaAnterior = $lIdHistoriaAnterior;
            $this->historia->IdTipoNumeracionAnterior = $lIdTipoNumeracionAnterior;
            $this->historia->save();
        }

        // 'Modificar paciente
        $this->paciente->save();

        dd('paciente', $this->paciente->toArray());


        // 'Modificar solicitud de prestamo
        if( in_array( $this->historia->IdTipoNumeracion, [sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaManual, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaAutomatica, sghTipoNumeracionDeNroHistoria::sghHistoriaDefinitivaReciclada]) ) {
            // InicializarPrestamoAutomaticoHosp oDoAtencion, oDOPaciente, oDOHistoriaSolicitada, False
            // NOTE: se corrige ya que se esta llamando la funcion de prestamo de hospitalizacion
            $historiaSolicitada = $this->inicializarPrestamoAutomaticoEmerg($this->atencion, $this->paciente, $this->pacienteNuevo);
            if( $this->atencion->IdEstadoAtencion == sghEstadoTabla::sghAnulado){
                $historiaSolicitada->delete();
            }else{
                $historiaSolicitada->save();
            }
        }

        // 'Sunasa
        // TODO: seguimiento a parametro NuevoSeguro
        if( $this->sunasa->NuevoSeguro==true){ //NuevoSeguro no tiene columna en DB
            $this->sunasa->idPaciente = $this->IdPaciente;
            $this->sunasa->save();
        }else{
            $this->sunasa->save();
        }

        // 'Modificar atencion
    //     ml_idAtencion = oDoAtencion.idAtencion
        $this->atencion->IdPaciente = $this->paciente->IdPaciente;

        // TODO: AtencionesDatosAltaMedica-> procedimiento no existe en DB 
    //     Set oRsTmp3 = oAtencion.ObtenerDatosAltaMedica(ml_idAtencion)
    //     'oDoAtencion.fechaEgreso = IIf(IsNull(oRsTmp3!fechaEgreso), NULO, oRsTmp3!fechaEgreso)
    //     If Not (IsNull(oRsTmp3!iddestinoatencion)) Then
    //         oDoAtencion.fechaEgreso = oRsTmp3!fechaEgreso
    //     End If

        $oRsTmp3 = (object)[];
        
        $this->atencion->IdDestinoAtencion = $oRsTmp3->IdDestinoAtencion;
        $this->atencion->IdMedicoEgreso = $oRsTmp3->IdMedicoEgreso;
        $this->atencion->HoraEgreso = $oRsTmp3->HoraEgreso;
        $this->atencion->IdCondicionAlta = $oRsTmp3->IdCondicionAlta;
        $this->atencion->IdTipoAlta = $oRsTmp3->IdTipoAlta;
    //    'oDoAtencion.IdServicioEgreso = IIf(IsNull(oRsTmp3!IdServicioEgreso), 0, oRsTmp3!IdServicioEgreso)
    //    ' IIf(IsNull(oRecordset.Fields!segundoNombre), ""
        $this->atencion->IdCamaEgreso = $oRsTmp3->IdCamaEgreso;
        $this->atencion->save();

        // Auditoria::AgregarV(auth()->id(), "M", $this->atencion->IdAtencion, "Atenciones", '0', deviceName(), 'lcObservacionesAuditoria');
        

        if( $this->atencion->FechaEgreso) {
            $this->cuentaAtencion->IdEstado = sghEstadoCuenta::sghConAltaMedica;
        }

        $this->cuentaAtencion->FechaCreacion = $this->atencion->FechaIngreso." ".$this->atencion->HoraIngreso;
        // $this->cuentaAtencion->FechaModificacion = now(); // Note: oclumna no existe en db
        $this->cuentaAtencion->save();

        if( $this->atencion->IdEstadoAtencion == sghEstadoTabla::sghAnulado){
            // 'Eliminar Id paciente de las camas ocupadas
            if( $this->atencion->IdTipoServicio == sghTipoServicio::sghHospitalizacion || $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaObservacion){
                Cama::where('IdPaciente', $this->atencion->IdPaciente)->update('IdPaciente', null);

                Cama::ActualizarIdPaciente($this->atencion->IdPaciente, null);

            }
        }else{
            Cama::ActualizarIdPaciente($this->atencion->IdPaciente, $this->atencion->IdCamaIngreso);
        }

        // 'Agregar diagnosticos
        if(!$this->atencion->IdTipoalta) {
            // oAtencionesDx.ActualizarDiagnosticosAtencion(oDiagnosticos, oDoAtencion.idAtencion)
            // exec AtencionesDiagnosticosEliminarXIdAtencion
            // AtencionDiagnostico::where('IdAtencion', $this->atencion->IdAtencion)->detele();
            // foreach exec AtencionesDiagnosticosAgregar
            $this->atencion->diagnosticos()->delete();
            $this->atencion->diagnosticos->saveMany( $this->diagnosticosIngreso );
        }

        // 'Modificar estancias hospitalaria solo si la cuenta aun esta abierta
        if($this->cuentaAtencion->IdEstado == sghEstadoCuenta::sghAbierto || 'lcUltimoCodigoDeServicioTransferido' != ""){
            // If Not oEstanciaHospitalaria.ActualizarEstanciaHospitalaria(oOcupaciones, oDoAtencion) Then
        }

        // 'Actualizar ocupacion o desocupacion de cama
        if( $this->tencion->IdTipoServicio == sghTipoServicio::sghHospitalizacion || 'lbElServicioEsObservacionDeEmergencia' == true ){
            $IdCama = $this->ObtenerUltimaCamaOcupada($this->atencion->IdCamaIngreso, $this->ocupaciones, $this->cuentaAtencion->IdEstado);
            Cama::ActualizarIdPaciente($this->atencion->IdPaciente, $IdCama);
        }

        // 'Agregar nacimientos
        $this->atencion->nacimientos()->delete();
        $this->atencion->nacimientos()->saveMany($this->nacimientos);


        // 'Modifica la causa externa de morbilidad para los pacientes de emergencia
        if( $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios || $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaObservacion){
            $this->atencionEmergencia->save();
        }
    }
    

    // FUNCIONES DE CARGA DE DATOS
    public function cargarAtencion()
    {
        // $this->atencion->IdEspecialidadMedico = ml_IdEspecialidad //TODO: no se recupera en la edicion
        $this->atencion->IdMedicoIngreso = $this->request['registro.IdMedicoIngreso'];
        $this->atencion->IdMedicoEgreso = 0;
        $this->atencion->IdServicioIngreso = $this->request['registro.IdServicioIngreso'];
        $this->atencion->IdOrigenAtencion = $this->request['registro.IdServicioIngreso'];
        $this->atencion->IdDestinoAtencion = 0;

        $this->atencion->HoraIngreso = $this->request['registro.HoraIngreso'];
        $this->atencion->FechaIngreso = $this->request['registro.FechaIngreso'];
        $this->atencion->FechaEgreso = 0;
        $this->atencion->HoraEgreso = "";

        $this->atencion->IdTipoServicio = $this->request['registro.IdTipoServicio'];
        $this->atencion->Edad = $this->request['registro.Edad'];
        $this->atencion->IdTipoEdad = $this->request['registro.Edad'];
        $this->atencion->IdPaciente = $this->request['paciente.datos.IdPaciente'];

        // 'Estos datos llenaran  en el modulo de registro de atenciones
        $IdTipoCondicionALEstab = 1;
        $IdTipoCondicionAlServicio = 1;
        if(!$this->request['PacienteNuevo']){ // si no es paciente nuevo
            ReglasComunes::TiposCondicionPacienteCondicionAlEstablecimientoYservicio(
                $IdTipoCondicionALEstab,    //byRef
                $IdTipoCondicionAlServicio, //byRef
                $this->atencion->FechaIngreso,
                $this->atencion->IdAtencion,
                $this->atencion->IdServicioIngreso,
                $this->atencion->IdPaciente
            );

            $this->atencion->IdTipoCondicionALEstab = $IdTipoCondicionALEstab;
            $this->atencion->IdTipoCondicionAlServicio = $IdTipoCondicionAlServicio;
        }

        // No existe en version db Jaen
        // .idcondicionMAterna = CargaCondicionMaterna(chkGestante.Value, chkPuerpera.Value, chkNinguna.Value)
        $this->atencion->FechaEgresoAdministrativo = 0;

        // .IdCamaIngreso = Val(Me.txtNroCamaIngreso.Tag)            .HoraEgresoAdministrativo = ""
        // If Me.txtCamaTransf.Visible = False Then
        //     .IdCamaEgreso = Val(Me.txtNroCamaIngreso.Tag)
        // Else
        //     .IdCamaEgreso = Val(Me.txtCamaTransf.Tag)
        // End If

        // .IdCondicionAlta = 0
        // If mi_Opcion = sghModificar Then
        //     If lcUltimoCodigoDeServicioTransferido <> "" Then
        //         Dim oDOServicioH As New doServicio
        //         Set oDOServicioH = mo_AdminSErviciosHosp.ServiciosSeleccionarPorCodigo(lcUltimoCodigoDeServicioTransferido)
        //         .IdServicioEgreso = oDOServicioH.IdServicio
        //         .IdCamaEgreso = 0
        //         Set oDOServicioH = Nothing
        //     Else
        //         '.IdServicioEgreso = Val(Me.txtIdServicioIngreso.Tag)
        //     End If
        // ElseIf mi_Opcion = sghAgregar Then
        //     .IdServicioEgreso = Val(Me.txtIdServicioIngreso.Tag)
        // End If

        $this->atencion->IdTipoAlta = 0;

        $this->validaPrioridad = $this->atencion->IdTipoGravedad != $this->request['registro.IdTipoGravedad'];

        $this->atencion->IdTipoGravedad = $this->request['registro.IdTipoGravedad'];
        $this->atencion->IdFormaPago = $this->request['financiamiento.IdFormaPago'];
        $this->atencion->idFuenteFinanciamiento = $this->request['financiamiento.IdFuenteFinanciamiento'];
        $this->atencion->IdEstadoAtencion = 1;


        if($this->editMode && $this->getIdServicioUltimaTransferencia()==0){
            $this->atencion->IdServicioEgreso = $this->atencion->IdServicioIngreso;
        }
    }

    public function cargarPaciente()
    {
        $IdPaciente = $this->request['paciente.datos.IdPaciente'];
        $this->pacienteNuevo = !$IdPaciente;
        $this->paciente = $IdPaciente? Paciente::find($IdPaciente): new Paciente();

        $this->paciente->ApellidoPaterno = $this->request['paciente.datos.ApellidoPaterno'];
        $this->paciente->ApellidoMaterno = $this->request['paciente.datos.ApellidoMaterno'];
        $this->paciente->PrimerNombre = $this->request['paciente.datos.PrimerNombre'];
        $this->paciente->SegundoNombre = $this->request['paciente.datos.SegundoNombre'];
        $this->paciente->TercerNombre = $this->request['paciente.datos.TercerNombre'];

        if( !$this->request['paciente.datos.FechaNacimiento'] ){
            $this->paciente->FechaNacimiento = 0;
        }else {
            $fechaNac = $this->request['paciente.datos.FechaNacimiento'];
            $horaNac = $this->request['paciente.datos.HoraNacimiento'];
            $fechaHoraNac = $horaNac? $fechaNac.' '.$horaNac: $fechaNac;
            $this->paciente->FechaNacimiento = $fechaHoraNac;
        }

        $this->paciente->NroDocumento = $this->request['paciente.historia.NroDocumento'];
        $this->paciente->Telefono = $this->request['paciente.datos.Telefono'];
        $this->paciente->NroHistoriaClinica = $this->request['paciente.historia.NroHistoriaClinica'];
        $this->paciente->DireccionDomicilio = $this->request['paciente.ubigeo.DireccionDomicilio'];
        $this->paciente->IdTipoSexo = $this->request['paciente.datos.IdTipoSexo'];
        // '.IdProcedencia = Val(mo_cmbIdProcedencia.BoundText)
        $this->paciente->IdProcedencia = $this->request['paciente.datos.IdProcedencia'];
        $this->paciente->IdGradoInstruccion = $this->request['paciente.datos.IdGradoInstruccion'];
        $this->paciente->IdEstadoCivil = $this->request['paciente.datos.IdEstadoCivil'];
        $this->paciente->IdDocIdentidad = $this->request['paciente.historia.IdDocIdentidad'];
        $this->paciente->IdTipoOcupacion = $this->request['paciente.datos.IdTipoOcupacion'];

        $this->paciente->IdPaisNacimiento = $this->request['paciente.ubigeo.IdPaisNacimiento'];
        $this->paciente->IdDistritoNacimiento = $this->request['paciente.ubigeo.IdDistritoNacimiento'];
        $this->paciente->IdCentroPobladoNacimiento = $this->request['paciente.ubigeo.IdCentroPobladoNacimiento'];
        $this->paciente->IdPaisDomicilio = $this->request['paciente.ubigeo.IdPaisDomicilio'];
        $this->paciente->IdDistritoDomicilio = $this->request['paciente.ubigeo.IdDistritoDomicilio'];
        $this->paciente->IdCentroPobladoDomicilio = $this->request['paciente.ubigeo.IdCentroPobladoDomicilio'];
        $this->paciente->IdPaisProcedencia = $this->request['paciente.ubigeo.IdPaisProcedencia'];
        $this->paciente->IdDistritoProcedencia = $this->request['paciente.ubigeo.IdDistritoProcedencia'];
        $this->paciente->IdCentroPobladoProcedencia = $this->request['paciente.ubigeo.IdCentroPobladoProcedencia'];

        $this->paciente->NombrePadre = $this->request['paciente.datos.NombrePadre'];
        $this->paciente->NombreMadre = $this->request['paciente.datos.NombreMadre'];
        $this->paciente->IdTipoNumeracion = $this->request['paciente.historia.IdTipoNumeracion'];
        $this->paciente->Autogenerado = $this->paciente->makeAutogenerado();
        $this->paciente->Observacion = $this->request['paciente.datos.Observacion'];

        //  If Len(Trim(txtFichaFamiliar1.Text)) > 0 And Len(Trim(txtFichaFamiliar2.Text)) > 0 And Len(Trim(txtFichaFamiliar3.Text)) > 0 Then
        //     .FichaFamiliar = txtFichaFamiliar1.Text & "-" & txtFichaFamiliar2.Text & "-" & txtFichaFamiliar3.Text
        //  Else
        //     .FichaFamiliar = ""
        //  End If

        $this->paciente->IdEtnia = $this->request['paciente.datos.IdEtnia'];
        $this->paciente->IdIdioma = $this->request['paciente.datos.IdIdioma'];

        $this->paciente->UsoWebReniec = $this->request['UsoWebReniec'];
        $this->paciente->Email = $this->request['paciente.datos.Email'];
        $this->paciente->NroOrdenHijo = $this->request['paciente.datos.NroOrdenHijo'];
        $this->paciente->madreTipoDocumento = $this->request['paciente.tutor.TutorTipoDocumento'];
        $this->paciente->madreDocumento = $this->request['paciente.tutor.TutorDocumento'];
        $this->paciente->madreApellidoPaterno = $this->request['paciente.tutor.TutorApellidoPaterno'];
        $this->paciente->madreApellidoMaterno = $this->request['paciente.tutor.TutorApellidoMaterno'];
        $this->paciente->madrePrimerNombre = $this->request['paciente.tutor.TutorPrimerNombre'];
        $this->paciente->madreSegundoNombre = $this->request['paciente.tutor.TutorSegundoNombre'];

        //  If mi_Opcion <> sghAgregar Then
        //     .UsoWebReniec = lbUsoWebReniec_SinMostrar
        //     .FactorRh = lcFactorRh_SinMostrar
        //     .GrupoSanguineo = lcGrupoSanguineo_SinMostrar
        //  End If
        //  If fraSector.Enabled = True Then
        //     .sector = txtSector.Text
        //     .sectorista = Val(txtSectorista.Text)
        //  End If

        $this->ActualizaTipoYnroDocumentoDelPaciente($this->paciente);

        // CARGA DATOS DE LA HISTORIA CLINICA

        $this->historia = $this->paciente->historia?? new HistoriaClinica();
        $this->historia->NroHistoriaClinica = $this->request['paciente.historia.NroHistoriaClinica'];
        $this->historia->IdTipoNumeracion = $this->request['paciente.historia.IdTipoNumeracion'];
        $this->historia->FechaCreacion = $this->request['paciente.historia.FechaCreacion'];
        $this->historia->FechaPasoAPasivo = 0;
        $this->historia->IdEstadoHistoria = 1;
        // $this->historia->IdPaciente = Me.IdPaciente
        $this->historia->idTipoHistoria = 1; //normal

        // CARGAR PACIENTE DATOS ADICIONALES
        $this->pacienteDatosAdd = $this->paciente->datosAdicionales?? new PacienteDatosAdd();
        $this->pacienteDatosAdd->FNacimientoCalculada = false; // TODO: 'IIf(chkSinFechaNacimiento.Value = 1, True, False)';

        // CARGAR DATOS PACIENTE SUNASA
        $this->sunasa = $this->paciente->sunasa?? new SunasaPacienteHistorico();
        $this->cargarSunasaPaciente();
    }

    public function completaAtencion()
    {
        // $this->atencionDatosAdicionales->IdMedicoRespNacimiento = Val(Me.txtIdMedicoNacimiento.Tag); // NOTE: no existe db jaen
        $this->atencionDatosAdicionales->IdTipoReferenciaOrigen = $this->request['referencia.IdTipoReferenciaOrigen'];

        if($this->atencionDatosAdicionales->IdTipoReferenciaOrigen == 1 ){
            $this->atencionDatosAdicionales->IdEstablecimientoOrigen = $this->request['referencia.IdEstablecimientoOrigen'];
            $this->atencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = 0;
        }else{
            $this->atencionDatosAdicionales->IdEstablecimientoOrigen = 0;
            $this->atencionDatosAdicionales->IdEstablecimientoNoMinsaOrigen = $this->request['referencia.IdEstablecimientoOrigen'];
        }
        
        $this->atencionDatosAdicionales->RecienNacido = !!$this->request['registro.RecienNacido'];
        // '.TieneNecropsia = IIf(Me.chkSeRealizoNecropsia.Value, True, False)
        $this->atencionDatosAdicionales->HuboInfeccionIntraHospitalaria = false;
        $this->atencionDatosAdicionales->NroReferenciaOrigen = $this->request['registro.NroReferenciaOrigen'];
        // '.NroReferenciaDestino = txtReferenciaD.Text
        
        $this->atencionDatosAdicionales->DireccionDomicilio = $this->paciente->DireccionDomicilio;
        $this->atencionDatosAdicionales->NombreAcompaniante = $this->request['registro.NombreAcompaniante'];

        if( $this->request['financiamiento.IdFuenteFinanciamiento'] == sghFuenteFinanciamiento::sghFFSIS) {
            $lnAfiliacionSIS4 = null;
            $lcSIScodigo = null;
            $lcCodigoEstablecimientoAdscripcionSIS = null;
            $sisFiliacion = ReglasSISgalenhos::SisFiliacionesDevuelveKEY(
                $this->paciente->ApellidoPaterno, $this->paciente->ApellidoMaterno,
                $this->paciente->PrimerNombre, $this->paciente->FechaNacimiento
            );

            if($sisFiliacion){
                $lnAfiliacionSIS4 = $sisFiliacion->idSiasis;
                $lcSIScodigo = $sisFiliacion->Codigo;
                $lcCodigoEstablecimientoAdscripcionSIS = substr('00000'.$sisFiliacion->CodigoEstablAdscripcion, -5);
            }

            if( 'lnAfiliacionSIS4' == 0 || 'lcCodigoEstablecimientoAdscripcionSIS' == ""){
            //    mo_ReglasSISgalenhos.SisFiliacionesDevuelveKEY lnAfiliacionSIS4, lcSIScodigo,
            //                         mo_Pacientes.ApellidoPaterno, mo_Pacientes.ApellidoMaterno,
            //                         mo_Pacientes.PrimerNombre, mo_Pacientes.FechaNacimiento,
            //                         lcCodigoEstablecimientoAdscripcionSIS
            }

            $this->atencionDatosAdicionales->IdSiaSis = $lnAfiliacionSIS4;
            // 'if( wxParametro302 = "S" Then
                //TODO: este procedimiento no existe en la version anterior
                // $row = Procedure::ObtenerCodPrestacion($request['registroIdServicioIngreso'], $this->atencion->IdAtencion)[0]?? null;
                $row = null; //dev
                if( $row ){
                //    '.FuaCodigoPrestacion = Me.ucSISfuaCodPrestacion1.CodigoPrestacion
                    $this->atencionDatosAdicionales->FuaCodigoPrestacion = $row->FuaCodigoPrestacion;
                }else{
                    $this->atencionDatosAdicionales->FuaCodigoPrestacion = "";
                }
            // 'End If
            //propio
            $this->atencionDatosAdicionales->FuaCodigoPrestacion = $this->request['financiamiento.CodigoPrestacion'];
            $this->atencionDatosAdicionales->SisCodigo = $lcSIScodigo;
        }
        // '.Observacion

        // $this->atencionDatosAdicionales->NroExpediente = $this->request['registro.NroExpediente'];// no existe en db jaen
    }

    public function cargarDiagnosticos($tipoDiagnostico, &$diagnosticos)
    {
        $rows = collect($this->request['DiagnosticosIngreso'][0]? $this->request['DiagnosticosIngreso']: []);
        $diagnosticos = $rows->map(function($row, $index) use($tipoDiagnostico) {
            $data = [
                'IdAtencion' => $this->atencion->IdAtencion,
                'IdDiagnostico' => $row["IdDiagnostico"],
                'IdClasificacionDx' => $tipoDiagnostico,
                'IdSubclasificacionDx' => $row['IdTipoDiagnostico']?? null,
                'labConfHIS' => $row['labConfHIS']?? "",
                // 'idOrdenDx' => $row['idordenDx']?? ($index==0? "0": "3") //NOTE: no existe en db jaen
            ];
            return new AtencionDiagnostico($data);
        });
        return $diagnosticos;
    }

    public function cargarTransferencias()
    {

        

        // oOcupacionCamas As Collection,
        // oDOOcupacionIngreso As DOEstanciaHospitalaria,
        // sFechaEgreso As String,
        // sHoraEgreso As String,
        // lnLlegoServicioIngreso As Long,
        // lnLlegoAlServicioTransferido As Long,
        // lnSecuenciaTransferido As Long,
        // lnCamaAlServicioTransferido As Long,
        // lnIdCamaEgreso As Long
        $secuencia = 1;

        // CARGAR OCUPACION DE INGRESO
        $this->ocupacionIngreso = new EstanciaHospitalaria();
        $this->ocupacionIngreso->IdServicio = $this->request['registro.IdServicioIngreso'];
        $this->ocupacionIngreso->IdMedicoOrdena = $this->request['registro.IdMedicoIngreso'];
        $this->ocupacionIngreso->FechaOcupacion = $this->request['registro.FechaIngreso'];
        $this->ocupacionIngreso->HoraOcupacion = $this->request['registro.HoraIngreso'];
        $this->ocupacionIngreso->IdCama = $this->request['registro.IdCamaIngreso'];
        $this->ocupacionIngreso->IdEstanciaHospitalaria = 0;
        $this->ocupacionIngreso->Secuencia = $secuencia;
        $this->ocupacionIngreso->FechaDesocupacion = null;
        $this->ocupacionIngreso->HoraDesocupacion = null;
        $this->ocupacionIngreso->DiasEstancia = 0;
        $this->ocupacionIngreso->IdFacturacionServicio = 0;
        $this->ocupacionIngreso->LlegoAlServicio = 'lnLlegoServicioIngreso';

        // CARGA DATOS DE LAS OCUPACIONES
        $this->ocupaciones = []; //limpiar
        $this->ocupaciones[] = $this->ocupacionIngreso;
        $ocupacionAnterior = $this->ocupacionIngreso; //temporal

        $ocupaciones = isset($this->request['ocupaciones'][0])? $this->request['ocupaciones']: [];
        $ocupaciones = collect($ocupaciones)->reverse();

        foreach($ocupaciones as $row)
        {
            $secuencia++;
            $ocupacionAnterior->FechaDesocupacion = $row['FechaOcupacion']?? null;
            $ocupacionAnterior->HoraDesocupacion = $row['HoraOcupacion']?? null;
            $ocupacionAnterior->DiasEstancia = $ocupacionAnterior->calDiasEstancia();
        
            $ocupacion = new EstanciaHospitalaria();
            $ocupacion->Secuencia = $secuencia;
            // $ocupacion->IdEstanciaHospitalaria = 0;
            $ocupacion->IdServicio = $row['IdServicio'];
            $ocupacion->IdMedicoOrdena = $row['IdMedicoOrdena'];
            $ocupacion->IdMedicoOrdenaOrigen = $row['idMedicoOrdenaOrigen']?? null;
            // 'carlos ramirez 05092016
            // $ocupacion->IdDiagnosticoTrasferencia = $row['IdDiagnostico']?? null; // NOTE: no existe en db jaen
            // 'fin carlos 05092016
            $ocupacion->FechaOcupacion = $row['FechaOcupacion']?? null;
            $ocupacion->HoraOcupacion = $row['HoraOcupacion']?? null;
            $ocupacion->FechaDesocupacion = null;
            $ocupacion->HoraDesocupacion = null;
            $ocupacion->IdCama = $row['IdCama']?? null;
            $ocupacion->IdFacturacionServicio = null;
            $ocupacion->DiasEstancia = null;

            dd('primera ocupacion', $ocupacion->toArray());

            if( 'lnSecuenciaTransferido' == $secuencia){
                $ocupacion->LlegoAlServicio = 'lnLlegoAlServicioTransferido';
                $ocupacion->IdCama = 'lnCamaAlServicioTransferido';
            }else{
                $ocupacion->LlegoAlServicio = $row['LlegoAlServicio']?? 0;
            }
            $ocupacionAnterior = $ocupacion;
            $this->ocupaciones[] = $ocupacion;
        }
        
        if( 'lnIdCamaEgreso' > 0) {
           $ocupacionAnterior->IdCama = 'lnIdCamaEgreso';
        }
        $ocupacionAnterior->FechaDesocupacion = $sFechaEgreso?? 0;
        $ocupacionAnterior->HoraDesocupacion = $sHoraEgreso?? "";
        
        if( $ocupacionAnterior->FechaDesocupacion){
            $ocupacionAnterior->DiasEstancia = $ocupacionAnterior->calDiasEstancia();
        }
    }

    public function cargarAtencionEmergencia()
    {
        // $this->atencionEmergencia->IdAtencion = ml_IdAtencion
        // $this->atencionEmergencia->IdAtencionEmergencia = ml_IdAtencionEmergencia
        $this->atencionEmergencia->IdCausaExternaMorbilidad = $this->request['causas.IdCausaExternaMorbilidad'];
        $this->atencionEmergencia->IdClaseAccidente = $this->request['causas.IdClaseAccidente'];
        $this->atencionEmergencia->IdGrupoOcupacionalALAB = $this->request['causas.IdGrupoOcupacionalALAB'];
        $this->atencionEmergencia->IdLugarEvento = $this->request['causas.IdLugarEvento'];
        $this->atencionEmergencia->IdPosicionLesionadoALAB = $this->request['causas.IdPosicionLesionadoALAB'];
        $this->atencionEmergencia->IdRelacionAgresorVictima = $this->request['causas.IdRelacionAgresorVictima'];
        $this->atencionEmergencia->IdSeguridad = $this->request['causas.IdSeguridad'];
        $this->atencionEmergencia->IdTipoAgenteAGAN = $this->request['causas.IdTipoAgenteAGAN'];
        $this->atencionEmergencia->IdTipoEvento = $this->request['causas.IdTipoEvento'];
        $this->atencionEmergencia->IdTipoTransporte = $this->request['causas.IdTipoTransporte'];
        $this->atencionEmergencia->IdTipoVehiculo = $this->request['causas.IdTipoVehiculo'];
        $this->atencionEmergencia->IdUbicacionLesionado = $this->request['causas.IdUbicacionLesionado'];

        $this->atencionEmergencia->idEstadoLlegada = $this->request['registro.idEstadoLlegada']; //NOTE: propio
        $this->atencionEmergencia->comoLlego = $this->request['registro.comoLlego']; //NOTE: propio
        $this->atencionEmergencia->tipoAtencion = $this->request['registro.tipoAtencion'];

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
    }

    public function cargarSunasaPaciente()
    {
        $this->sunasa->idPaciente = $this->paciente->IdPaciente;
        // No se guardan datos en sisgalen jaen solo el idpaciente y idSunasaPacienteHistorico

        // .AnteriorIdTipoDocumentoAsegurado = Val(mo_cmbDocumentoAnterior.BoundText)
        // .AnteriorNroDocumentoAsegurado = txtNroDocumentoAnterior.Text
        // .ApellidoCasada = txtApellidoCasada.Text
        // .CodigoEstablecimientoIAFA = txtCodEstablecIAFA.Text
        // .CodigoEstablecimientoRENAES = txtCodEstablecRENAES.Text
        // .CodigoIAFA = txtCodigoIAFA.Text
        // .DNIusarioOperacion = txtDNIusuario.Text
        // .EstadoDelSeguro = IIf(cmbEstadoSeguro.Text = "", 0, cmbEstadoSeguro.ListIndex + 1)
        // If txtFechaEnvio.Text <> sighEntidades.FECHA_VACIA_DMY And txtHoraEnvio.Text <> sighEntidades.HORA_VACIA_HM Then
        //    .FechaEnvio = CDate(txtFechaEnvio.Text & " " & txtHoraEnvio.Text)
        // Else
        //    .FechaEnvio = 0
        // End If
        // If txtFechaFinalAfiliacion.Text <> sighEntidades.FECHA_VACIA_DMY Then
        //    .FechaFinalAfiliacion = CDate(txtFechaFinalAfiliacion.Text)
        // Else
        //    .FechaFinalAfiliacion = 0
        // End If
        // If txtFechaInicioAfiliacion.Text <> sighEntidades.FECHA_VACIA_DMY Then
        //    .FechaInicioAfiliacion = CDate(txtFechaInicioAfiliacion.Text)
        // Else
        //    .FechaInicioAfiliacion = 0
        // End If
        // .IdAfiliacion = Val(mo_cmbTipoAfiliacion.BoundText)
        // .idOperacion = Val(mo_cmbTipoOperacion.BoundText)
        // .idPaciente = ml_idPaciente
        // .idPaisTitular = Val(mo_cmbPaisTitular.BoundText)
        // .idParentesco = Val(mo_cmbParentescoTitular.BoundText)
        // .idRegimen = Val(mo_cmbRegimen.BoundText)
        // .idSunasaPacienteHistorico = ml_idSunasaPacienteHistorico
        // .idTipoDocumentoTitular = Val(mo_cmdDocumentoTitular.BoundText)
        // .IdUsuarioAuditoria = ml_idUsuario
        // .NroCarnetIdentidad = txtCarnetIdentidad.Text
        // .NroDocumentoTitular = txtNdocumentoTitular.Text
        // If txtProductoPlan1.Text <> "" And txtProductoPlan2.Text <> "" Then
        //    .ProductoYplan = Right("     " & txtProductoPlan1.Text, 3) & txtProductoPlan2.Text
        // Else
        //    .ProductoYplan = ""
        // End If
        // .RUCempleador = txtRUCempleador.Text
        // If txtNroAfiliacion1.Text <> "" And txtNroAfiliacion2.Text <> "" And txtNroAfiliacion3.Text <> "" Then
        //    .SisNroAfiliacion = txtNroAfiliacion1.Text & "-" & txtNroAfiliacion2.Text & "-" & txtNroAfiliacion3.Text
        // Else
        //    .SisNroAfiliacion = ""
        // End If
        // .SisSepelioDni = txtSepelioDNI.Text
        // If txtSepelioFnacimiento.Text <> sighEntidades.FECHA_VACIA_DMY Then
        //    .SisSepelioFnacimiento = CDate(txtSepelioFnacimiento.Text)
        // Else
        //    .SisSepelioFnacimiento = 0
        // End If
        // .SisSepelioParienteEncargado = txtSepelioApellidosYnombre.Text
        // If cmbSepelioSexo.Text <> "" Then
        //    .SisSepelioSexo = mo_cmbSepelioSexo.BoundText + 1
        // Else
        //    .SisSepelioSexo = 0
        // End If
        // If cmbValidacionRegIden.Text = "" Then
        //    .ValidacionRegIdentidad = 0
        // Else
        //    .ValidacionRegIdentidad = cmbValidacionRegIden.ListIndex
        // End If
        // .YaNoTieneSeguro = chkNoTieneSeguro.Value
        // .NuevoSeguro = chkNuevoSeguro.Value      'No se graba en la BD
        // '
        // If mi_Opcion = sghModificar Then
        //    If mb_YaNoTieneSeguroUltimoRegistroGrabado = False And chkNoTieneSeguro.Value = 1 Then
        //       .NuevoSeguro = True
        //    End If
    }

    // FUNCTIONS HELPER

    public function obtenerUltimaCamaOcupada(int $IdCamaIngreso, array $ocupaciones, int $EstadoCuenta)
    {
        $IdUltimaCama = null;

        if( $EstadoCuenta != 1){
            // 'No hay camas ocupadas por el paciente
            $IdUltimaCama = null;
        }else{
            // 'por defecto se considera la cama de ingreso
            $IdUltimaCama = $IdCamaIngreso;
            
            // 'Y en el caso haya transferencias
            foreach( $ocupaciones as $ocupacion){
                $IdUltimaCama = $ocupacion->IdCama;
            }
        }

        return $IdUltimaCama;
    }

    public function inicializarPrestamoAutomaticoEmerg(Atencion $atencion, Paciente $paciente, bool $pacienteNuevo): HistoriaSolicitada
    {
        $historiaSolicitada = new HistoriaSolicitada();
        $historiaSolicitada->IdPaciente = $this->paciente->IdPaciente;
        $historiaSolicitada->FechaSolicitud = now()->format('d-m-Y');
        $historiaSolicitada->HoraSolicitud = now()->format('H:i');
        $historiaSolicitada->FechaRequerida = $this->atencion->FechaIngreso;
        $historiaSolicitada->HoraRequerida = $this->atencion->HoraIngreso;
        $historiaSolicitada->IdMotivo = 1;
        $historiaSolicitada->IdServicio = $this->atencion->IdServicioIngreso;
        $historiaSolicitada->Observacion = "ADMISION EMERGENCIA: " . ($pacienteNuevo? "PACIENTE NUEVO": "") . " Fecha Ingreso: ".$this->atencion->FechaIngreso;
        $historiaSolicitada->IdAtencion = $this->atencion->IdAtencion;
        return $historiaSolicitada;
    }

    public function inicializarPrestamoAutomaticoHosp(Atencion $atencion, Paciente $paciente, bool $pacienteNuevo): HistoriaSolicitada
    {
        $historiaSolicitada = new HistoriaSolicitada();
        $historiaSolicitada->IdPaciente = $paciente->IdPaciente;
        $historiaSolicitada->FechaSolicitud = now()->format('d-m-Y');
        $historiaSolicitada->HoraSolicitud = now()->format('H:i');
        $historiaSolicitada->FechaRequerida = $atencion->FechaIngreso;
        $historiaSolicitada->HoraRequerida = $atencion->HoraIngreso;
        $historiaSolicitada->IdMotivo = 1;
        $historiaSolicitada->IdServicio = $atencion->IdServicioIngreso;
        $historiaSolicitada->Observacion = "ADMISION EMERGENCIA: " . ($pacienteNuevo? "PACIENTE NUEVO": "") . " Fecha Ingreso: ".$this->atencion->FechaIngreso;
        $historiaSolicitada->IdAtencion = $this->atencion->IdAtencion;
        return $historiaSolicitada;


        // Dim oBuscaHistoriaSolicitada As New SIGHNegocios.ReglasArchivoClinico
        // Dim oRsTmp As New ADODB.Recordset
        // Set oRsTmp = oBuscaHistoriaSolicitada.HistoriasSolicitadasSeleccionarPorIdAtencion(oDoAtencion.idAtencion)
        // If oRsTmp.RecordCount > 0 Then
        //     oDOHistoriaSolicitada.IdHistoriaSolicitada = oRsTmp.Fields!IdHistoriaSolicitada
        // End If
        // Set oRsTmp = Nothing
        // Set oBuscaHistoriaSolicitada = Nothing
    }

    public function ActualizaTipoYnroDocumentoDelPaciente(Paciente &$paciente){
        
        if( !$paciente->NroDocumento || $paciente->IdDocIdentidad == "8" || $paciente->IdDocIdentidad == "9"){
            if( $paciente->NroOrdenHijo > 0 && $paciente->madreDocumento) {
                $paciente->IdDocIdentidad = 8;
                $paciente->NroDocumento = trim($paciente->madreTipoDocumento) . substr("0000".trim($paciente->madreDocumento), -8) . substr("0".trim($paciente->NroOrdenHijo), -2);
            }else if( $paciente->madreApellidoPaterno && $paciente->madreApellidoMaterno && $paciente->madrePrimerNombre){
                $P1 = "";    //'Primer digito del apellido paterno
                $P4 = "";    //'Cuarto Digito del apellido paterno
                $M1 = "";    //'Primer digito del apellido materno
                $M4 = "";    //'Cuarto digito del apellido materno
                $N11 = "";   //'Primer digito del primer nombre
                $N41 = "";   //'Cuarto digito del primer materno
                $N12 = "";   //'Primer digito del Ultimo materno
                $N42 = "";   //'Cuarto digito del Ultimo materno
                Autogenerado::DevuelvePrimeryCuartoCaracter($paciente->madreApellidoPaterno, $P1, $P4);
                Autogenerado::DevuelvePrimeryCuartoCaracter($paciente->madreApellidoMaterno, $M1, $M4);
                Autogenerado::DevuelvePrimeryCuartoCaracter($paciente->madrePrimerNombre, $N11, $N41);
                Autogenerado::DevuelvePrimeryCuartoCaracter($paciente->madreSegundoNombre, $N12, $N42);
                $paciente->IdDocIdentidad = 9;
                $paciente->NroDocumento = $P1 . $P4 . $M1 . $M4 . $N11 . $N41 . $N12 . $N42 . trim($paciente->NroOrdenHijo);
            }
        }
    }

    public function getIdServicioUltimaTransferencia()
    {
        $ultimaOcupacion = isset($this->request['ocupaciones'][0])? $this->request['ocupaciones'][0]: null;
        return $ultimaOcupacion? $ultimaOcupacion['IdServicio']: 0;
    }
}
