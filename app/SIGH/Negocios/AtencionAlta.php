<?php

namespace App\SIGH\Negocios;

use App\Services\Procedure;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\AtencionDiagnostico;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Episodio;
use App\SIGH\Models\Common\EpisodioDetalle;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Maestra\ClasificacionDx;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\EstadoCuenta;
use App\SIGH\Models\Maestra\TipoAlta;
use Carbon\Carbon;

class AtencionAlta extends Atencion {

    public $request;

    function __construct() {
        $this->request = request();
    }

    public function revertAlta($request)
    {
        $this->MotivoEliminarAlta->motivo = $request->Motivo;
        $this->MotivoEliminarAlta->idusuario = auth()->id();
        $this->MotivoEliminarAlta->fecha = now();
        $this->MotivoEliminarAlta->save();
        // dd('MotivoEliminarAlta', $this->MotivoEliminarAlta->toArray());

        $this->update([
            'IdDestinoAtencion' => null,
            'IdMedicoEgreso' => null,
            'FechaEgreso' => null,
            'HoraEgreso' => null,
            'IdCondicionAlta' => null,
            'IdTipoAlta' => null,
            'idEstadoAtencion' => EstadoAtencion::REGISTRADO,
        ]);

        $this->cuenta()->update([
            'IdEstado' => EstadoCuenta::ABIERTO,
        ]);

        $diagnosticosAlta = $this->atencionDiagnosticos()->where('IdClasificacionDx', ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA)->delete();
        // dd('diagnosticosAlta', $diagnosticosAlta);

        $datosAdicionalesAlta = $this->datosAdicionalesAlta()->delete();
        // dd('datosAdicionalesAlta', $datosAdicionalesAlta);
    }

    public function saveAlta()
    {
        // GUARDAR DATOS DE LA ATENCION
        $this->saveAtencion();

        // CARGA DATOS DEL PACIENTE (nada)

        // COMPLETA LOS DATOS DE LA ATENCION
        // $this->saveAtencionDatosAdicionales();

        // GUARDAR DATOS ADICIONALES DEL ALTA
        $this->saveDatosAdicionalesAlta();

        // CARGA DATOS DE DIAGNOSTICOS DE INGRESO
        // (ya no sobreescribir)

        // CARGA DATOS DE DIAGNOSTICOS DE EGRESO
        $dxEgreso = $this->saveDiagnosticos(ClasificacionDx::EGRESO_HOSPITALIZACION_EMERGENCIA, $this->request->DiagnosticosEgreso);

        // CARGA DATOS DE DIAGNOSTICOS DE MORTALIDAD
        // $this->saveDiagnosticos(sghTiposDiagnostico_sghHospitalizacionMortalidad, $this->request->DiagnosticosMortalidad);

        // CARGA DATOS DE NACIMIENTO
        // $this->saveDatosNacimiento();

        // CARGA DATOS DE DIAGNOSTICOS DE NACIMIENTO
        // $this->saveDiagnosticos(sghTiposDiagnostico_sghHospitalizacionNacimiento, $this->request->DiagnosticosNacimientos);

        // CARGA DATOS DE DIAGNOSTICOS DE COMPLICACIONES
        // $this->saveDiagnosticos(sghTiposDiagnostico_sghHospitalizacionComplicaciones, $this->request->DiagnosticosComplicaciones);

        // CARGA DATOS DE TRANSFERENCIAS
        $this->updateEstanciaActual();

        return $this;

        // modificarDatos:
        // $this->RegistrarCuentasEmerHosp(); //NOTE: no se ejecuta en emergencia
        // $this->saveEpisodio();
    }


    public function saveDatosNacimiento()
    {
        //cargar
        // Me.ucNacimientoDetalle1.IdUsuario = ml_IdUsuario
        // Me.ucNacimientoDetalle1.CargarNacimientosAlObjetoDatos mo_Nacimientos

        // 'Agregar nacimientos
        // If Not oAtencionesNacimientos.ActualizarNacimientosAtencion(oNacimientos, $this->idAtencion) Then
        //     bProcesoOK = False: ms_MensajeError = oAtencionesNacimientos.MensajeError: GoTo Terminar
        // End If
    }


    public function EpisodioClinicoActualizar()
    {
        if( $this->request->EpisodioNuevo == true) {
            $ultimoEpisodio = $this->paciente->ultimoEpisodio;

            $episodio = Episodio::create([
                'idEpisodio' => $ultimoEpisodio? $ultimoEpisodio->idEpisodio+1: 1,
                'FechaApertura' => now()->format('Y-m-d'),
                'FechaCierre' => $this->request->EpisodioCerrar==true? $this->FechaEgreso: null,
                'idPaciente' => $this->IdPaciente
            ]);

            $ed = EpisodioDetalle::updateOrCreate(
                [
                    'idEpisodio' => $episodio->idEpisodio,
                    'idPaciente' => $episodio->idPaciente,
                    'idAtencion' => $this->IdAtencion,
                ],
                [
                    'idEpisodio' => $episodio->idEpisodio,
                    'idPaciente' => $episodio->idPaciente,
                    'idAtencion' => $this->IdAtencion,
                ]
            );
        }else {
            $ed = EpisodioDetalle::firstWhere([
                'idEpisodio' => $this->request->IdEpisodio,
                'idPaciente' => $this->IdPaciente,
                'idAtencion' => $this->IdAtencion,
            ]);

            $ed->episodio->update([
                'FechaCierre' => $this->request->EpisodioCerrar==true? $this->FechaEgreso: now(),
            ]);
        }
    }

    //OK
    public function saveDatosAdicionalesAlta()
    {

        $this->datosAdicionalesAlta->Pronostico = $this->request->Pronostico;
        $this->datosAdicionalesAlta->RecomendacionesyTratamiento = $this->request->RecomendacionesyTratamiento;
        $this->datosAdicionalesAlta->EnfermedadActual = $this->request->EnfermedadActual;
        $this->datosAdicionalesAlta->NroActaDef = $this->request->NroActaDef;
        $this->datosAdicionalesAlta->ProcQuirurgicos = $this->request->ProcQuirurgicos;
        $this->datosAdicionalesAlta->save();
        // dd('datosAdicionalesAlta', $this->datosAdicionalesAlta->toArray());
    }

    //OK
    public function RegistrarCuentasEmerHosp()
    {
        $x = Procedure::GenerarCuentasEmergHospi($this->IdPaciente, $this->IdCuenta);
        return $x;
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
            $ultimoEpisodio = $this->paciente->ultimoEpisodio;

            $episodioNuevo = new Episodio([
                'idEpisodio' => $ultimoEpisodio? $ultimoEpisodio->idEpisodio+1: 1,
                'FechaApertura' => now()->format('Y-m-d'),
                'FechaCierre' => null,
            ]);

            $this->paciente->episodios()->save($episodioNuevo);
            $episodioNuevo->detalles()->save(new EpisodioDetalle([
                'idAtencion' => $this->IdAtencion
            ]));
            // $episodioNuevo->load('detalles');
            // dd('episodioNuevo', $episodioNuevo->toArray());
        }
    }

    public function updateEstanciaActual()
    {
        //finalizar ultima ocupacion
        $estancia = $this->estanciaActual;

        $estancia->FechaDesocupacion = $this->FechaEgreso;
        $estancia->HoraDesocupacion = $this->HoraEgreso;
        $estancia->DiasEstancia = $estancia->calDiasEstancia();
        $estancia->IdUsuarioAuditoria = auth()->id();

        if($estancia->IdCama) {
            $x = Cama::desocupar($estancia->IdCama);
        }

        $estancia->save();
        // dd('estancia actual', $estancia->toArray());
    }

    public function saveAtencion()
    {
        $fechaHoraEgreso = Carbon::parse($this->request->FechaHoraEgreso);
        $fechaHoraEgresoAdm = $this->request->FechaHoraEgresoAdm? Carbon::parse($this->request->FechaHoraEgresoAdm): null;

        $this->IdDestinoAtencion = $this->request->IdDestinoAtencion;
        $this->IdTipoAlta = $this->request->IdTipoAlta;
        $this->IdMedicoEgreso = $this->request->IdMedicoEgreso;
        $this->IdCondicionAlta = $this->request->IdCondicionAlta;

        $this->FechaEgreso = $fechaHoraEgreso->format('Y-m-d');;
        $this->HoraEgreso = $fechaHoraEgreso->format('H:i');
        $this->FechaEgresoAdministrativo = $fechaHoraEgresoAdm? $fechaHoraEgresoAdm: null;
        $this->HoraEgresoAdministrativo = $fechaHoraEgresoAdm? $fechaHoraEgresoAdm->format('H:i'): '__:__';
        $this->IdCamaEgreso = $this->request->IdCamaEgreso; // TODO: falta verificar si es observacion y si tiene cama recivida

        $this->IdCamaEgreso = $this->request->IdCamaEgreso;
        $this->IdServicioEgreso = $this->request->IdServicioEgreso;
        // $this->idEstadoAtencion = EstadoAtencion::CERRADO; //TODO: analizar en que momento cambia el estado de la atencion
        $this->save();
        // dd('atencion', $this->toArray());

        Auditoria::AgregarV(auth()->id(), "M", $this->IdAtencion, "Atenciones", 0, deviceName(), "");
        // dd('atencion', $this->toArray());

        if($this->FechaEgreso) {
            if($this->IdTipoAlta == TipoAlta::TRASLADO_OBS_EMERGENCIA){
                // dd('No se cierra cuenta porque continua en emergencia');
            }else {
                $this->cuenta->IdEstado = EstadoCuenta::CON_ALTA_MEDICA;
            }
        }
        $this->cuenta->IdUsuarioModifica = auth()->id();
        $this->cuenta->save();
        // dd('cuenta', $this->cuenta->toArray());
    }

    public function saveAtencionDatosAdicionales2()
    {
        $this->datosAdicionales->IdMedicoRespNacimiento = $this->request->IdMedicoRespNacimiento;
        $this->datosAdicionales->IdTipoReferenciaDestino = $this->request->IdTipoReferenciaDestino;

        if($this->request->IdTipoReferenciaDestino==1){ // es minsa
            $this->datosAdicionales->IdEstablecimientoDestino = $this->request->IdEstablecimientoDestino;
            $this->datosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        }else {
            $this->datosAdicionales->IdEstablecimientoDestino = null;
            $this->datosAdicionales->IdEstablecimientoNoMinsaDestino = $this->request->IdEstablecimientoDestino;
        }

        $this->datosAdicionales->TieneNecropsia = $this->request->TieneNecropsia? true: false;
        $this->datosAdicionales->HuboInfeccionIntraHospitalaria = false; //TODO: verificar como se genera
        $this->datosAdicionales->NroReferenciaDestino = $this->request->NroReferenciaDestino;

        if($this->servicioEgreso->UsaFUA) {

            if( ($this->datosAdicionales->IdSiaSis==0 || trim($this->datosAdicionales->SisCodigo)=='') && parametro(302) == 'S'){
                $paciente = $this->paciente;
                $filiacion = SisFiliacion::buscarPorPaciente(
                    $paciente->PrimerNombre,
                    $paciente->SegundoNombre,
                    $paciente->ApellidoPaterno,
                    $paciente->ApellidoMaterno,
                    $paciente->FechaNacimiento,
                );

                if($filiacion) {
                    $this->datosAdicionales->IdSiaSis = $filiacion->idSiasis;
                    $this->datosAdicionales->SisCodigo = $filiacion->Codigo;
                }
            }
        }

        dd('datosAdicionales', $this->datosAdicionales->toArray());
    }

    public function saveDiagnosticos($IdClasificacion, $diagnosticos)
    {
        $diagnosticos = $diagnosticos?? [];

        $diagnosticos = collect($diagnosticos)->map(function($row) use($IdClasificacion) {
            $body = [
                'IdClasificacionDx' => $IdClasificacion,
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubClasificacionDx'],
                'idordenDx' => $row['IdOrdenDx'],
                'labConfHIS' => null,
                'GrupoHIS' => 0,
                'SubGrupoHIS' => 0,
            ];
            return new AtencionDiagnostico($body);
        });

        $this->diagnosticos()->where('IdClasificacionDx', $IdClasificacion)->delete();
        $this->diagnosticos()->saveMany($diagnosticos);
        // dd("Diagnosticos tipo: $IdClasificacion", $diagnosticos->toArray());
        return $diagnosticos;
    }
}
