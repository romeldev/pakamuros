<?php

namespace Modules\Refcon\Models;

use App\Services\ServicioRefcon;
use Modules\Common\Models\TipoEstablecimiento;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Services\RefconService;
use Modules\Reporte\Traits\ReporteHojaContrareferencia;
use App\SIGH\Models\Maestra\TipoReferencia;
use Modules\Refcon\Services\RefconServiceImpl;

class Contrareferencia extends Solicitud {

    use ReporteHojaContrareferencia;

    public $timestamps = false;

    public $attributes = [
        'Tipo' => Solicitud::TIPO_CONTRAREFERENCIA
    ];

    protected static function booted()
    {
        static::addGlobalScope('Contrareferencia', function ($query) {
            $query->where('Tipo', Solicitud::TIPO_CONTRAREFERENCIA);
        });
    }

    public function responsableSolicitud()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_CONTRAREFERENCIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_CONTRAREFERENCIA,
            ]);
    }

    public function getIsSignedAttribute()
    {
        return !!$this->reporteHojaContrareferencia->IdDoc && !!$this->reporteHojaContrareferencia->Firmado;
    }

    public function deleteData()
    {
        $this->clearAtencionEgreso();
        $this->delete();
        return true;
    }

    public function saveData($request)
    {
        if(!$this->IdSolicitud) {
            $this->IdEstado = Estado::REGISTRADO;
            $this->EstadoDescripcion = $this->Estado->Descripcion;
            $this->FechaCreacion = now();
        }

        $this->IdAtencion = $request->IdAtencion;
        $this->CodigoTipoRegistro = $request->CodigoTipoRegistro;
        $this->CodigoTipoAtencion = $request->CodigoTipoAtencion;
        $this->CodigoTipoEnvio = $request->CodigoTipoEnvio;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->CodigoIpressOrigen = $request->CodigoIpressOrigen;
        $this->CodigoUpssOrigen = $request->CodigoUpssOrigen;
        $this->CodigoCondicion = $request->CodigoCondicion;
        $this->CodigoMotivo = $request->CodigoMotivo;
        $this->CodigoCalificacion = $request->CodigoCalificacion;
        $this->CalificacionDescripcion = $request->CalificacionDescripcion;
        $this->Recomendaciones = $request->Recomendaciones;
        $this->NotasObs = $request->NotasObs;
        $this->IdReferenciaOrigen = $request->IdReferenciaOrigen;
        $this->NroReferenciaOrigen = $request->NroReferenciaOrigen;
        $this->CodigoIpressDestino = $request->CodigoIpressDestino;
        $this->CodigoUpssDestino = $request->CodigoUpssDestino;
        $this->CodigoEspecialidad = $request->CodigoEspecialidad;
        $this->save();

        $this->saveCita($request->Cita);
        $this->savePaciente($request->Paciente);
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveTratamientos($request->Tratamientos);
        $this->saveTransportes($request->Transportes);
        $this->saveResponsableSolicitud($request->Responsable);
        $this->saveResponsableRegistro();
        $this->updateAtencionEgreso();

        $this->load([
            'SolicitudCita',
            'SolicitudPaciente',
            'SolicitudDiagnosticos',
            'SolicitudTratamientos',
            'SolicitudTransportes',
            'ResponsableSolicitud',
            'ResponsableRegistro',
        ]);
        $this->saveReporteHojaContrareferencia();
        // dd('contrareferencia', $this->toArray());
        return $this;
    }

    public function updateAtencionEgreso()
    {
        $this->Atencion->DatosAdicionales->update([
            'IdTipoReferenciaDestino' => TipoReferencia::MINSA,
            'IdEstablecimientoDestino' => $this->IpressDestino->IdEstablecimiento,
            'NroReferenciaDestino' => null,
        ]);
    }

    public function clearAtencionEgreso()
    {
        $this->Atencion->DatosAdicionales->update([
            'IdTipoReferenciaDestino' => null,
            'IdEstablecimientoDestino' => null,
            'NroReferenciaDestino' => null,
        ]);
    }

    public function saveResponsableSolicitud($data)
    {
        $this->ResponsableSolicitud->IdEmpleado = $data['IdEmpleado'];
        $this->ResponsableSolicitud->CodigoDocumento = $data['CodigoDocumento'];
        $this->ResponsableSolicitud->NroDocumento = $data['NroDocumento'];
        $this->ResponsableSolicitud->ApellidoPaterno = $data['ApellidoPaterno'];
        $this->ResponsableSolicitud->ApellidoMaterno = $data['ApellidoMaterno'];
        $this->ResponsableSolicitud->Nombres = $data['Nombres'];
        $this->ResponsableSolicitud->CodigoProfesion = $data['CodigoProfesion'];
        $this->ResponsableSolicitud->CodigoColegio = $data['CodigoColegio'];
        $this->ResponsableSolicitud->CodigoSexo = $data['CodigoSexo'];
        $this->ResponsableSolicitud->FechaNacimiento = $data['FechaNacimiento'];
        $this->ResponsableSolicitud->save();
        // dd('ResponsableSolicitud', $this->ResponsableSolicitud->toArray());
    }

    public function buildTramaJson()
    {
        $data['cita'] = [
            'fecha_vencimiento_sis' => $this->SolicitudCita->FechaVenceSeguro? $this->SolicitudCita->FechaVenceSeguro->format('Ymd') : null,
            'id_financiador' => $this->SolicitudCita->CodigoFinanciador,
            'num_afil' => $this->SolicitudCita->NroSeguro,
        ];


        $CodigoTransporte = $this->SolicitudTransportes->pluck('CodigoTransporte')->toArray();
        $CodigoTransporte = count($CodigoTransporte)==1? $CodigoTransporte[0] : $CodigoTransporte;

        $data['datosContrareferencia'] = [
            'codEspecialidad' => $this->Especialidad->Codigo,
            'condicion' => $this->Condicion->Codigo,
            'idCarteraServicio' => null,
            'desc_cartera_servicio' => null,
            'fechacontrareferencia' => $this->FechaRegistro->format('Ymd'),
            'fgRegistro' => $this->CodigoTipoRegistro,
            'horaContrareferencia' => $this->FechaRegistro->format('H:i:s'),
            'idEnvio' => $this->CodigoTipoEnvio,
            'idTipoAtencion' => $this->CodigoTipoAtencion,
            'idTipoTransporte' => $CodigoTransporte,
            'idestabDestino' => (string) (int) $this->CodigoIpressDestino,
            'idestabOrigen' => (string) (int) $this->CodigoIpressOrigen,
            'idreferencia' => (String) $this->IdReferenciaOrigen,
            'idupsOrigen' => $this->CodigoUpssOrigen,
            'idupsdestino' => $this->CodigoUpssDestino,
            'recomendacion' => $this->Recomendaciones,
            'notasobs' => $this->NotasObs,

            'calificacionReferencia' => [
                'calificacion' => $this->CodigoCalificacion,
                'calificacionComentario' => $this->CalificacionDescripcion, 
            ],
        ];

        $data['diagnostico'] = $this->SolicitudDiagnosticos->map(function($item, $key){
            return [
                'diagnostico' => $item->Codigo,
                'nro_diagnostico' => $item->NumeroDx,
                'tipo_diagnostico' => $item->CodigoTipoDx,
            ];
        })->toArray();


        $data['paciente'] = [
            'apelmatpac' =>  $this->SolicitudPaciente->ApellidoMaterno,
            'apelpatpac' =>  $this->SolicitudPaciente->ApellidoPaterno,
            'direccion' =>  $this->SolicitudPaciente->Direccion,
            'fechnacpac' =>  $this->SolicitudPaciente->FechaNacimiento? $this->SolicitudPaciente->FechaNacimiento->format('Ymd'): null,
            'idsexo' =>  $this->SolicitudPaciente->CodigoSexo,
            'idtipodoc' =>  $this->SolicitudPaciente->CodigoDocumento,
            'nombpac' =>  $this->SolicitudPaciente->Nombres,
            'nrohis' =>  $this->SolicitudPaciente->NroHistoria,
            'numdoc' =>  $this->SolicitudPaciente->NroDocumento,
            'ubigeoactual' =>  $this->SolicitudPaciente->UbigeoActual,
            'ubigeoreniec' =>  $this->SolicitudPaciente->UbigeoActual,
            'celularpac' =>  $this->SolicitudPaciente->Celular,
        ];
  
        $data['responsableContrareferencia'] = [
            'apelmatrefiere' => $this->ResponsableSolicitud->ApellidoMaterno,
            'apelpatrefiere' => $this->ResponsableSolicitud->ApellidoPaterno,
            'fechanacrefiere' => $this->ResponsableSolicitud->FechaNacimiento? $this->ResponsableSolicitud->FechaNacimiento->format('Ymd'): null,
            'idcolegioref' => $this->ResponsableSolicitud->CodigoColegio,
            'idprofesionref' => $this->ResponsableSolicitud->CodigoProfesion,
            'idsexorefiere' => $this->ResponsableSolicitud->CodigoSexo,
            'idtipodocref' => $this->ResponsableSolicitud->CodigoDocumento,
            'nombperrefiere' => $this->ResponsableSolicitud->Nombres,
            'numdocref' => $this->ResponsableSolicitud->NroDocumento,
        ];

        $data['personal_registra'] = [
            'apellidoMaterno' => $this->ResponsableRegistro->ApellidoMaterno,
            'apellidoPaterno' => $this->ResponsableRegistro->ApellidoPaterno,
            'fechaNacimiento' => $this->ResponsableRegistro->FechaNacimiento? $this->ResponsableRegistro->FechaNacimiento->format('Ymd'): null,
            'idcolegio' => $this->ResponsableRegistro->CodigoColegio,
            'idprofesion' => $this->ResponsableRegistro->CodigoProfesion,
            'nombres' => $this->ResponsableRegistro->Nombres,
            'nroDocumento' => $this->ResponsableRegistro->NroDocumento,
            'sexo' => $this->ResponsableRegistro->CodigoSexo,
            'tipoDocumento' => $this->ResponsableRegistro->CodigoDocumento,
        ];

        $data['tratamiento'] = $this->SolicitudTratamientos->map(function($detalle){
            return [
                'nro_tratamiento' => $detalle->Numero,
                'cantidad' => $detalle->Cantidad,
                'codigo_medicamento' => $detalle->Codigo,
                'frecuencia' => $detalle->Frecuencia,
                'periodo' => $detalle->Periodo,
                'unidad_tiempo' => $detalle->CodigoUnidad,
                'nro_diagnostico' => $detalle->NumeroDx,
            ];
        })->toArray();

        // dd($data);
        return $data;
    }

    public function enviar()
    {
        // dd('listo para enviar');
        $trama = $this->buildTramaJson();
        //$service = new RefconService(true);
        $service = new RefconServiceImpl();
        $data = $service->saveContrareferencia($trama);

        // dd('para');

        $numero =  $data['data']['nroreferencia'] ?? $data['data']['nroReferencia'] ?? $data['data']['nroContrareferencia'] ?? $data['nro_contrareferencia']?? $data['nroContrareferencia']?? null;

        if($numero){
            $idRefcon = $data['data']['idreferencia'] ?? $data['data']['idReferencia'] ?? $data['idreferencia']?? $data['idReferencia']?? null;
            $this->IdRefcon = $idRefcon;
            $this->Numero = $numero;
            $this->ResEnvio = $data['res'];
            $this->FechaEnvio = now();
            $this->IdEstado = Estado::PENDIENTE;
            $this->save();
            $this->saveReporteHojaContrareferencia();

            $this->Atencion->DatosAdicionales->update([
                'NroReferenciaDestino' => $numero,
            ]);
        }

        return $data;
    }

    public function enviarReal()
    {
        $trama = $this->buildTramaJson();
        $servicio = new ServicioRefcon();
        // $res = $servicio->generarContrareferencia($trama);

        if($res['success']){
            $data = $res['data'];
            $this->NroContrareferencia = $data['nro_contrareferencia'];
            $this->ResEnvio = $res;
            $this->FechaEnvio = now();
            $this->IdEstado = Estado::PENDIENTE;
            $this->save();
        }
        return $res;
    }
    
    public static function formatNroReferencia($nroReferencia, $codEstab=null)
    {
        $nroParts = explode('-', $nroReferencia);
        $nroRef = isset($nroParts[1])? $nroParts[1] : $nroParts[0];
        $nroRef = (int) $nroRef;

        if(count($nroParts)==2){
            $nroRef = (int) $nroParts[1];
            $codEstab = (int) $nroParts[0];
        }

        if(count($nroParts)==1){
            $nroRef = (int) $nroParts[0];
            $codEstab = (int) $codEstab;
        }

        return "{$codEstab}-{$nroRef}";
    }
}

