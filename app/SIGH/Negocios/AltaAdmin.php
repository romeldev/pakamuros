<?php

namespace App\SIGH\Negocios;

use App\Models\Diagnostico;
use App\SIGH\Models\Caja\ComprobantePago;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Episodio;
use App\SIGH\Models\Common\EpisodioDetalle;
use App\SIGH\Models\Common\Parametro;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Facturacion\CatalogoServicioHosp;
use Carbon\Carbon;
use sghEmergenciaConsultorios;
use sghEstadoCuenta;
use sghTiposDiagnostico;
use sghTipoServicio;

class AltaAdmin {

    protected $atencion;

    public $request;

    function __construct($IdAtencion) {

        $this->atencion = Atencion::find($IdAtencion);

        $this->request = request();
    }

    public static function save($IdAtencion): Atencion
    {
        $alta = new AltaAdmin($IdAtencion);

        // CARGA DATOS DE LA CUENTA ATENCION
        $alta->saveCuenta();

        // CARGA DATOS DE LA CUENTA ATENCION
        $alta->saveAtencion();


        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        // $alta->saveAtencion();

        // CARGA DATOS DE DIAGNOSTICOS DE EGRESO

        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionEgreso, $alta->request->diagnosticosEgreso);
        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionNacimiento, $alta->request->diagnosticosNacimientos);
        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionComplicaciones, $alta->request->diagnosticosComplicaciones);
        $alta->saveDiagnosticos(sghTiposDiagnostico::sghHospitalizacionMortalidad, $alta->request->diagnosticosMortalidad);

        // CARGA DATOS DE TRANSFERENCIAS
        $alta->updateEstanciaActual();

        // ACTUALIZAR DATOS
        $alta->modificarDatos();
        // $alta->saveEpisodio();

        return $alta->getAtencion();
    }

    public function modificarDatos()
    {
        $this->saveEpisodio();

        // ModificarDatos = oDatosAltaMedica.AltaMedicaDatosAdicionalesAgregar(txtcuenta.Text, txtpronostico.Text, txtratamiento.Text, txtEnfermedadActual.Text, txtNroActaDef.Text)
        // ModificarDatos = mo_AdminAdmision.RegistrarCuentasEmerHosp(Me.idCuentaAtencion, Me.IdPaciente)

        
        // exec AtencionesDatosAdicionalesAltaInsertar
        $this->saveDatosAdicionalesAlta();

        // exec GenerarCuentasEmergHospi
        // $this->RegistrarCuentasEmerHosp(); //NOTE: no se ejecuta en emergencia


        // 'Chequea si hay Boleta  Activa, sino crear PAGO DE CONSULTA EMERGENCIA  (DEBB 27/04/2012)
        $IdServicio = Parametro::CodigoConsultaEmergencia();

        // CajaComprobantesPagoChequeaSiYaPago
        $boletaPagada = ComprobantePago::query()
            // ->where('IdCuentaAtencion', 362251)
            ->where('IdCuentaAtencion', $this->atencion->IdCuenta)
            ->where('IdEstadoComprobante', 4) //pagado
            ->whereHas('ordenServicioPago.servicioPagos', function($query) use($IdServicio) {
                return $query->where('idProducto', $IdServicio);
            })
            ->with(['ordenServicioPago.servicioPagos' => function($query) use($IdServicio) {
                return $query->where('idProducto', $IdServicio);
            }])
            ->get();

        if($boletaPagada->count() > 0) {
            $IdServicio = 0;
        }

        // 'Modificar atencion, cuenta (OK)

        // 'Eliminar Id paciente de las camas ocupadas (OK)

        // 'Agregar diagnosticos (OK)

        // 'Modificar estancias hospitalaria solo si la cuenta aun esta abierta (TODO: ANALIZAR)
        if($this->atencion->cuenta->IdEstado==sghEstadoCuenta::sghAbierto || $this->atencion->cuenta->IdEstado==sghEstadoCuenta::sghConAltaMedica){
            // oEstanciaHospitalaria.ActualizarEstanciaHospitalaria(oOcupaciones, oDoAtencion)
        }


        // 'Agregar nacimientos TODO: no diseñado aun



        // '***************Si el Paciente tiene ALTA MEDICA se genera
        // '***************un SERVICIO a su CUENTA por los 'DIAS DE ESTANCIA'

        if( $this->atencion->FechaEgreso) {
            // 'Desocupa cama
            $desocuparCama = $this->atencion->IdTipoServicio==sghTipoServicio::sghHospitalizacion? parametro(213): parametro(214);
            if($desocuparCama==1) {
                $camaDesocupada = Cama::desocupar($this->atencion->IdPaciente);
                // dd('camaDesocupada', $camaDesocupada->toArray());
            }

            // 'Genera Facturacion por ESTADIA
            if('ldFechaEgresoMedicoAnterior' <> 'oDoAtencion.fechaEgreso') {
                $lnDiasEstancia = 0;
                $lnHorasEstancia = 0;
                // Dim lcCodServicio As String
                $lbEliminaConsultaEmerg = false;
                $lnHorasEstancia = 16;
                $lcHoraEstanciaMax = 1; //TODO: buscar valor real (ejm: despues de la 1am se cuenta un dia mas)


                // 'Dias de Estancia
                // '19062017
                $lnDiasEstancia = $this->DiasDelPacienteEnHospitalizacionEmergencia1(
                    $this->atencion->FechaIngreso,
                    $this->atencion->HoraIngreso,
                    $this->atencion->FechaEgreso,
                    $this->atencion->HoraEgreso,
                    $lcHoraEstanciaMax
                );
                if($lnDiasEstancia==0) $lnDiasEstancia = 1;

                // 'Horas de Estancia
                $lnHorasEstancia = $this->HorasDelPacienteEnHospitalizacionEmergencia(
                    $this->atencion->FechaIngreso,
                    $this->atencion->HoraIngreso,
                    $this->atencion->FechaEgreso,
                    $this->atencion->HoraEgreso,
                );
                // dd($lnDiasEstancia, $lnHorasEstancia);
                
                // 'Codigo Servicio
                if( $this->atencion->IdTipoServicio == sghTipoServicio::sghHospitalizacion){
                    $lnIdServicio = parametro(202);
                }else if( $lnHorasEstancia < 12) { //'Emergencia Menor a 12 horas
                    $lnIdServicio = parametro(203);
                    // dd($lnIdServicio);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) { //'solo SOAT
                        $lbEliminaConsultaEmerg = true;
                    }
                 }else if( $lnHorasEstancia <= 24) {  //'Emergencia Entre 12 y 24 horas
                    $lnIdServicio = parametro(204);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) {  //'solo SOAT
                        $lbEliminaConsultaEmerg = true;
                    }
                }else {                               //'Emergencia >24 horas
                    $lnIdServicio = parametro(204);
                    if( $this->atencion->IdFuenteFinanciamiento == 4) {  //'solo SOAT
                        $lbEliminaConsultaEmerg = true;
                    }
                }

                dd('lnIdServicio', $lnIdServicio);
            }
        }

        dd('IdServicio', $IdServicio);


    }

    public function DiasDelPacienteEnHospitalizacionEmergencia1(
        $fechaIngreso,
        $horaIngreso,
        $fechaAlta,
        $horaAlta,
        $horaEstanciaMax
    ){
        // $horaAlta = "01:00";
        // dd($horaAlta);
        $fechaInicial = Carbon::create($fechaIngreso->format('Y-m-d').' '.$horaIngreso);
        $fechaFinal = Carbon::create($fechaAlta->format('Y-m-d').' '.$horaAlta);
        $horaAltaInt =  (int)$fechaFinal->format('h');

        $diasEstancia = $fechaFinal->diffInDays($fechaInicial);
        // dd( $horaAltaInt, $horaEstanciaMax, $diasEstancia );
        if($horaAltaInt > $horaEstanciaMax) {
            $diasEstancia++;
        }

        return $diasEstancia;
    }

    public function HorasDelPacienteEnHospitalizacionEmergencia(
        $fechaIngreso,
        $horaIngreso,
        $fechaAlta,
        $horaAlta
    ){
        $fechaInicial = Carbon::create($fechaIngreso->format('Y-m-d').' '.$horaIngreso);
        $fechaFinal = Carbon::create($fechaAlta->format('Y-m-d').' '.$horaAlta);
        $horasEstancia = $fechaFinal->diffInHours($fechaInicial);
        return $horasEstancia;
    }

    public function saveDatosAdicionalesAlta()
    {
        $this->atencion->datosAdicionalesAlta->Pronostico = $this->request->Pronostico;
        $this->atencion->datosAdicionalesAlta->RecomendacionesyTratamiento = $this->request->RecomendacionesyTratamiento;
        $this->atencion->datosAdicionalesAlta->EnfermedadActual = $this->request->EnfermedadActual;
        $this->atencion->datosAdicionalesAlta->NroActaDef = $this->request->NroActaDef;
        $this->atencion->datosAdicionalesAlta->save();
        // dd('datosAdicionalesAlta', $this->atencion->datosAdicionalesAlta->toArray());
    }

    public function RegistrarCuentasEmerHosp()
    {

        dd('no se ejecuta en emergencia');
        // exec GenerarCuentasEmergHospi idPaciente, idCuenta
        $IdTipoServicio = $this->atencion->IdTipoServicio;

        if($IdTipoServicio==3) {

        }else {

        }

        dd($IdTipoServicio);
    }

    public function saveEpisodio()
    {
        // Dim oEpisodioClinico As EpisodioClinico
        // oEpisodioClinico.idEpisodio = Me.UcEpisodioClinico1.idEpisodio
        // oEpisodioClinico.lbCierreEpisodio = Me.UcEpisodioClinico1.lbCierreEpisodio
        // oEpisodioClinico.lbNuevoEpisodio = Me.UcEpisodioClinico1.lbNuevoEpisodio
        // EpisodioClinicoDevuelveDatos = oEpisodioClinico
        if($this->request->IdEpisodio) {
            dd('cerrar episodio existente');
        }else {
            $ultimoEpisodio = $this->atencion->paciente->ultimoEpisodio;

            $episodioNuevo = new Episodio([
                'idEpisodio' => $ultimoEpisodio? $ultimoEpisodio->idEpisodio+1: 1,
                'FechaApertura' => now()->format('Y-m-d'),
                'FechaCierre' => null,
            ]);

            $this->atencion->paciente->episodios()->save($episodioNuevo);
            $episodioNuevo->detalles()->save(new EpisodioDetalle([
                'idAtencion' => $this->atencion->IdAtencion
            ]));
            // $episodioNuevo->load('detalles');
            // dd('episodioNuevo', $episodioNuevo->toArray());
        }
    }

    public function updateEstanciaActual()
    {
        //finalizar ultima ocupacion
        $estancia = $this->atencion->estanciaActual;

        $estancia->FechaDesocupacion = $this->atencion->FechaEgreso;
        $estancia->HoraDesocupacion = $this->atencion->HoraEgreso;
        $estancia->DiasEstancia = $estancia->calDiasEstancia();
        $estancia->IdUsuarioAuditoria = auth()->id();

        if($estancia->IdCama) {
            $x = Cama::ocupar($estancia->IdCama, $this->atencion->IdPaciente);
        }

        $estancia->save();
        // dd('estancia actual', $estancia->toArray());

        // Dim oDOOcupacion As New DOEstanciaHospitalaria
        // oDOOcupacion.IdServicio = mo_Atenciones.IdServicioIngreso
        // oDOOcupacion.IdMedicoOrdena = mo_Atenciones.IdMedicoIngreso
        // oDOOcupacion.FechaOcupacion = mo_Atenciones.FechaIngreso
        // oDOOcupacion.HoraOcupacion = mo_Atenciones.HoraIngreso
        // oDOOcupacion.idCama = mo_Atenciones.IdCamaIngreso
        // oDOOcupacion.IdUsuarioAuditoria = ml_IdUsuario

        // Me.ucTransferenciasDetalle1.IdUsuario = ml_IdUsuario
        // Me.ucTransferenciasDetalle1.CargaTransferenciasAlObjetosDatos
        //     mo_OcupacionCamas,
        //     oDOOcupacion,
        //     Me.txtFechaEgreso.Text,
        //     Me.txtHoraEgreso.Text,
        //     1,
        //     0,
        //     lnSecuenciaTransferencia,
        //     0,
        //     mo_Atenciones.IdCamaEgreso
    
    }

    public function saveCuenta()
    {
        $ultimaEstancia = $this->atencion->ultimaEstancia;
        // dd($ultimaEstancia->toArray(), $ultimaEstancia->servicio->toArray());
        if($ultimoServicio = $ultimaEstancia->servicio){
            if( $this->atencion->IdTipoServicio == sghTipoServicio::sghEmergenciaConsultorios ){
                if($ultimoServicio->EsObservacionEmergencia) {
                    $this->atencion->cuenta->IdEstado = sghEstadoCuenta::sghNoLlegaAlServicioHospitalizado;
                }else {
                    $this->atencion->cuenta->IdEstado = sghEstadoCuenta::sghAbierto;
                }
            }else {
                $this->atencion->cuenta->IdEstado = sghEstadoCuenta::sghNoLlegaAlServicioHospitalizado;
            }
        }
        // dd('cuenta', $this->atencion->cuenta->toArray());
    }

    public function saveAtencion()
    {
        $fechaHoraEgreso = Carbon::parse($this->request->FechaHoraEgreso);
        $fechaHoraEgresoAdm = Carbon::parse($this->request->FechaHoraEgresoAdm);

        $this->atencion->IdDestinoAtencion = $this->request->IdDestinoAtencion;
        $this->atencion->FechaEgreso = $fechaHoraEgreso;
        $this->atencion->HoraEgreso = $fechaHoraEgreso->format('H:i');
        $this->atencion->FechaEgresoAdministrativo = $fechaHoraEgresoAdm;
        $this->atencion->HoraEgresoAdministrativo = $fechaHoraEgresoAdm->format('H:i');
        $this->atencion->IdCamaEgreso = $this->request->IdCamaEgreso; //TODO: falta
        $this->atencion->IdCondicionAlta = $this->request->IdCondicionAlta;

        if($ultimaEstancia = $this->atencion->ultimaEstancia) {
            $this->atencion->IdServicioEgreso = $ultimaEstancia->IdServicio;
            $this->atencion->IdCamaEgreso = null;
        }else {
            // TODO: verificar de donde cargan el servicio de egreso a la vista
            $this->atencion->IdServicioEgreso = $this->request->IdServicioEgreso;
        }

        $this->atencion->IdTipoAlta = $this->request->IdTipoAlta;
        $this->atencion->IdMedicoEgreso = $this->request->IdMedicoEgreso;
        $this->atencion->save();

        Auditoria::AgregarV(auth()->id(), "M", $this->atencion->IdAtencion, "Atenciones", 0, deviceName(), "");
        // dd('atencion', $this->atencion->toArray());


        if($this->atencion->FechaEgreso) {
            $this->atencion->cuenta->IdEstado = sghEstadoCuenta::sghConAltaMedica;
        }
        $this->atencion->cuenta->IdUsuarioModifica = auth()->id();
        $this->atencion->cuenta->save();
        // dd('cuenta', $this->atencion->cuenta->toArray());



        // COMPLETA LOS DATOS DE LA ATENCION
        $this->atencion->datosAdicionales->IdMedicoRespNacimiento = $this->request->IdMedicoRespNacimiento;
        $this->atencion->datosAdicionales->IdTipoReferenciaDestino = $this->request->IdTipoReferenciaDestino;

        if($this->request->IdTipoReferenciaDestino==1){ // es minsa
            $this->atencion->datosAdicionales->IdEstablecimientoDestino = $this->request->IdEstablecimientoDestino;
            $this->atencion->datosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        }else {
            $this->atencion->datosAdicionales->IdEstablecimientoDestino = null;
            $this->atencion->datosAdicionales->IdEstablecimientoNoMinsaDestino = $this->request->IdEstablecimientoDestino;
        }

        $this->atencion->datosAdicionales->TieneNecropsia = $this->request->TieneNecropsia? true: false;
        $this->atencion->datosAdicionales->HuboInfeccionIntraHospitalaria = false; //TODO: verificar como se genera
        $this->atencion->datosAdicionales->NroReferenciaDestino = $this->request->NroReferenciaDestino;

        if($this->atencion->servicioEgreso->UsaFUA) {
            if( ($this->atencion->datosAdicionales->IdSiaSis==0 || trim($this->atencion->datosAdicionales->SisCodigo)=='') && parametro(302) == 'S'){
                $paciente = $this->atencion->paciente;
                $filiacion = SisFiliacion::buscarPorPaciente(
                    $paciente->PrimerNombre,
                    $paciente->SegundoNombre,
                    $paciente->ApellidoPaterno,
                    $paciente->ApellidoMaterno,
                    $paciente->FechaNacimiento,
                );
                if($filiacion) {
                    $this->atencion->datosAdicionales->IdSiaSis = $filiacion->idSiasis;
                    $this->atencion->datosAdicionales->SisCodigo = $filiacion->Codigo;
                }
            }
        }
        // dd('datosAdicionales', $this->atencion->datosAdicionales->toArray());
    }

    public function saveDiagnosticos($IdClasificacion, $diagnosticos)
    {
        $diagnosticos = $diagnostico?? [];

        $diagnosticos = collect($diagnosticos)->map(function($row) use($IdClasificacion) {
            $body = [
                'IdClasificacionDx' => $IdClasificacion,
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'idordenDx' => $row['IdOrdenDx'],
                'labConfHIS' => null,
                'GrupoHIS' => 0,
                'SubGrupoHIS' => 0,
            ];
            return new AtencionDiagnostico($body);
        });

        $dxDeletes = $this->atencion->diagnosticos()->where('IdClasificacionDx', $IdClasificacion)->delete();

        if($diagnosticos->count()){
            $this->atencion->diagnosticos()->saveMany($diagnosticos);
        }
        // dd("Diagnosticos tipo: $IdClasificacion", $diagnosticos->toArray());

        // '---------------------------------------------------------------------------------
        // '           CARGA DATOS DE LOS DIAGNOSTICOS
        // '---------------------------------------------------------------------------------
        // Dim oRow As SSRow
        // Dim oDiagnostico As DOAtencionDiagnostico
        // Set oRow = UserControl.grdDiagnosticos.GetRow(ssChildRowFirst)
        // 'Modificado por JR
        // If Not oRow Is Nothing Then
        //     'Para el primero
        //     If oDiagnosticos.Count < 1 Or (oDiagnosticos.Count > 0 And ml_TipoDiagnostico = 3) Then
        //     Set oDiagnostico = New DOAtencionDiagnostico
        //     oDiagnostico.IdAtencionDiagnostico = 0
        //     oDiagnostico.IdAtencion = ml_IdAtencion
        //     oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //     oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //     oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //     oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //     oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //     oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 0, oRow.Cells("idordenDx").Value)
        //     oDiagnosticos.Add oDiagnostico
        //     End If

        //     'Para los siguientes
        //     Dim diag As Object
        //     Dim nameList As String
        //     Dim valido As Integer
            
        //     Do While oRow.HasNextSibling
        //         Set oRow = oRow.GetSibling(ssSiblingRowNext)
        //         Set oDiagnostico = New DOAtencionDiagnostico
        //         valido = 1
        //         For Each diag In oDiagnosticos
        //         nameList = diag.IdDiagnostico
        //             If oRow.Cells("IdDiagnostico").Value = nameList Then
        //                 valido = 0
        //             End If
        //         Next diag

        //         If valido = 1 Then
        //         oDiagnostico.IdAtencionDiagnostico = 0
        //             oDiagnostico.IdAtencion = ml_IdAtencion
        //             oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //             oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //             oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //             oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //             oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //             oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 3, oRow.Cells("idordenDx").Value)
        //             oDiagnosticos.Add oDiagnostico
        //         End If
        //     Loop
        // End If

    }

    public function saveDiagnosticos2()
    {
        $diagnosticosEgreso = collect($this->request->diagnosticosEgreso);
        $diagnosticosComplicaciones = collect($this->request->diagnosticosComplicaciones);
        $diagnosticosNacimientos = collect($this->request->diagnosticosNacimientos);
        $diagnosticosMortalidad = collect($this->request->diagnosticosMortalidad);


        //cargar a memoria todos los diagnosticos que se van a utilizar (para optimizar la operacion en db)
        $dxIds = collect([])
        ->merge($diagnosticosEgreso->pluck('IdDiagnostico'))
        ->merge($diagnosticosComplicaciones->pluck('IdDiagnostico'))
        ->merge($diagnosticosNacimientos->pluck('IdDiagnostico'))
        ->merge($diagnosticosMortalidad->pluck('IdDiagnostico'));

        $diagnosticosDB = Diagnostico::whereIn('IdDiagnostico', $dxIds)->get();

        $diagnosticosEgreso = $diagnosticosEgreso->map(function($row) use($diagnosticosDB) {

            $diagnostico = $diagnosticosDB->firstWhere('IdDiagnostico', $row['IdDiagnostico']);

            dd($diagnostico->toArray());

            return new AtencionDiagnostico([
                'IdClasificacionDx' => $row['IdClasificacionDx'],
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
                'labConfHIS' => $row['labConfHIS'],
                'GrupoHIS' => $row['GrupoHIS'],
                'SubGrupoHIS' => $row['SubGrupoHIS'],
                'idordenDx' => $row['IdOrdenDx'],
            ]);
        });

        dd($diagnosticosDB);
        // '---------------------------------------------------------------------------------
        // '           CARGA DATOS DE LOS DIAGNOSTICOS
        // '---------------------------------------------------------------------------------
        // Dim oRow As SSRow
        // Dim oDiagnostico As DOAtencionDiagnostico
        // Set oRow = UserControl.grdDiagnosticos.GetRow(ssChildRowFirst)
        // 'Modificado por JR
        // If Not oRow Is Nothing Then
        //     'Para el primero
        //     If oDiagnosticos.Count < 1 Or (oDiagnosticos.Count > 0 And ml_TipoDiagnostico = 3) Then
        //     Set oDiagnostico = New DOAtencionDiagnostico
        //     oDiagnostico.IdAtencionDiagnostico = 0
        //     oDiagnostico.IdAtencion = ml_IdAtencion
        //     oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //     oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //     oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //     oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //     oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //     oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 0, oRow.Cells("idordenDx").Value)
        //     oDiagnosticos.Add oDiagnostico
        //     End If

        //     'Para los siguientes
        //     Dim diag As Object
        //     Dim nameList As String
        //     Dim valido As Integer

        //     Do While oRow.HasNextSibling
        //         Set oRow = oRow.GetSibling(ssSiblingRowNext)
        //         Set oDiagnostico = New DOAtencionDiagnostico
        //         valido = 1
        //         For Each diag In oDiagnosticos
        //         nameList = diag.IdDiagnostico
        //             If oRow.Cells("IdDiagnostico").Value = nameList Then
        //                 valido = 0
        //             End If
        //         Next diag

        //         If valido = 1 Then
        //         oDiagnostico.IdAtencionDiagnostico = 0
        //             oDiagnostico.IdAtencion = ml_IdAtencion
        //             oDiagnostico.IdDiagnostico = oRow.Cells("IdDiagnostico").Value
        //             oDiagnostico.IdClasificacionDx = ml_TipoDiagnostico
        //             oDiagnostico.IdSubclasificacionDx = IIf(IsNull(oRow.Cells("IdTipoDiagnostico").Value), 0, oRow.Cells("IdTipoDiagnostico").Value)
        //             oDiagnostico.IdUsuarioAuditoria = ml_IdUsuario
        //             oDiagnostico.labConfHIS = IIf(IsNull(oRow.Cells("labConfHIS").Value), "", oRow.Cells("labConfHIS").Value)
        //             oDiagnostico.idOrdenDx = IIf(IsNull(oRow.Cells("idordenDx").Value), 3, oRow.Cells("idordenDx").Value)
        //             oDiagnosticos.Add oDiagnostico
        //         End If
        //     Loop
        // End If


    }

    public function getAtencion(): Atencion
    {
        return $this->atencion;
    }
}
