<?php

namespace Modules\Refcon\Models;

use App\Services\ServicioRefcon;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Services\RefconService;
use Modules\Refcon\Services\Reporter;
use Modules\Reporte\Traits\ReporteHojaContrareferencia;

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

    public function solicitudResponsable()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_CONTRAREFERENCIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_CONTRAREFERENCIA,
            ]);
    }

    public function deleteData()
    {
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
        $this->saveResponsable($request->Responsable);
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveTratamientos($request->Tratamientos);
        $this->saveTransportes($request->Transportes);

        $this->load([
            'SolicitudCita',
            'SolicitudPaciente',
            'SolicitudResponsable',
            'SolicitudDiagnosticos',
            'SolicitudTratamientos',
            'solicitudTransportes',
        ]);
        // dd('contrareferencia', $this->toArray());
        return $this;
    }

    public function saveResponsable($data)
    {
        $this->solicitudResponsable->IdEmpleado = $data['IdEmpleado'];
        $this->solicitudResponsable->CodigoDocumento = $data['CodigoDocumento'];
        $this->solicitudResponsable->NroDocumento = $data['NroDocumento'];
        $this->solicitudResponsable->ApellidoPaterno = $data['ApellidoPaterno'];
        $this->solicitudResponsable->ApellidoMaterno = $data['ApellidoMaterno'];
        $this->solicitudResponsable->Nombres = $data['Nombres'];
        $this->solicitudResponsable->CodigoProfesion = $data['CodigoProfesion'];
        $this->solicitudResponsable->CodigoColegio = $data['CodigoColegio'];
        $this->solicitudResponsable->CodigoSexo = $data['CodigoSexo'];
        $this->solicitudResponsable->FechaNacimiento = $data['FechaNacimiento'];
        $this->solicitudResponsable->save();
        // dd('responsable', $this->solicitudResponsable->toArray());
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
            'idreferencia' => $this->IdReferenciaOrigen,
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
            'apelmatrefiere' => $this->SolicitudResponsable->ApellidoMaterno,
            'apelpatrefiere' => $this->SolicitudResponsable->ApellidoPaterno,
            'fechanacrefiere' => $this->SolicitudResponsable->FechaNacimiento? $this->SolicitudResponsable->FechaNacimiento->format('Ymd'): null,
            'idcolegioref' => $this->SolicitudResponsable->CodigoColegio,
            'idprofesionref' => $this->SolicitudResponsable->CodigoProfesion,
            'idsexorefiere' => $this->SolicitudResponsable->CodigoSexo,
            'idtipodocref' => $this->SolicitudResponsable->CodigoDocumento,
            'nombperrefiere' => $this->SolicitudResponsable->Nombres,
            'numdocref' => $this->SolicitudResponsable->NroDocumento,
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
        $trama = $this->buildTramaJson();
        $service = new RefconService(false);
        $service->saveContrareferencia($trama);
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

    public function makeDocumento($format='inline')
    {
        $path = "C:\\Users\\romel\\Desktop\\DisenoReportes\\HojaContrareferencia.html";

        $solicitud = $this;
        $paciente = $solicitud->SolicitudPaciente;
        $cita = $solicitud->SolicitudCita;
        $responsable = $solicitud->SolicitudResponsable;
        $condicion = $solicitud->CondicionPacienteCon->Codigo;

        
        $tratamiento = $solicitud->SolicitudTratamientos->count()
            ? $this->htmlTratamientos($solicitud->SolicitudTratamientos)
            : '<img src="'.url('img/rect-tachado.png').'" alt="" width="100%">';


        $dxEgreso = $solicitud->SolicitudDiagnosticos->count()
            ? $this->htmlDiagnosticos($solicitud->SolicitudDiagnosticos)
            : '<img src="'.url('img/rect-tachado.png').'" alt="" width="100%">';

        $dxOrigen = '<img src="'.url('img/rect-tachado.png').'" alt="" width="100%">';
        $dxIngreso = '<img src="'.url('img/rect-tachado.png').'" alt="" width="100%">';


        $values = [
            'logo' => '<img src="'.url('img/logo-minsa.png').'" alt="" height="60">',
            'nroContrareferencia' => $solicitud->NroContrareferencia,
            'genHora' => $solicitud->FechaEnvio? $solicitud->FechaEnvio->format('H:i:s') : null,
            'genNroReferencia' => $solicitud->NroReferencia,
            'genDia' => $solicitud->FechaEnvio? $solicitud->FechaEnvio->format('d') : null,
            'genMes' => $solicitud->FechaEnvio? $solicitud->FechaEnvio->format('m') : null,
            'genAnio' => $solicitud->FechaEnvio? $solicitud->FechaEnvio->format('Y') : null,
            'genCodIpressOrigen' => fill($solicitud->EstabOrigen->Codigo, '0', 6),
            'genDescIpressOrigen' => strtoupper($solicitud->EstabOrigen->Nombre),
            'genCodIpressDestino' => fill($solicitud->EstabDestino->Codigo, '0', 6),
            'genDescIpressDestino' => strtoupper($solicitud->EstabDestino->Nombre),
            'genServicioOrigen' => $solicitud->DescServicioOrigen,
            'genServicioDestino' => $solicitud->DescServicioDestino,

            'pacTipoDoc' => $paciente->TipoDocumento->Descripcion,
            'pacNroDoc' => $paciente->NroDocumento,
            'pacRn' => '&nbsp;&nbsp;',
            'pacFinanciador' => $cita->Financiador->Descripcion,
            'pacNroAfiliacion' => $cita->NroSeguro,
            'pacNroHistoria' => $paciente->NroHistoria,
            'pacApePaterno' => $paciente->ApellidoPaterno,
            'pacApeMaterno' => $paciente->ApellidoMaterno,
            'pacNombres' => $paciente->Nombres,
            'pacSexo' => $paciente->TipoSexo->Descripcion,
            'pacFechaNacimiento' => $paciente->FechaNacimiento? $paciente->FechaNacimiento->format('d/m/Y') : null,
            'pacEdad' => $paciente->edadTextDetail,
            'pacDomicilio' => $paciente->DistritoActualDescripcion,
            'pacDistrito' => $paciente->DistritoReniecDescripcion,

            'resumenDxOrigen' => $dxOrigen,
            'resumenDxIngreso' => $dxIngreso,
            'resumenDxEgreso' => $dxEgreso,
            'resumenTratamiento' => $tratamiento,

            'contraOrigenReferencia' => strtoupper($solicitud->EstabDestino->Nombre),
            'contraCalificacionReferencia' => $solicitud->CalificacionReferencia->Descripcion,
            'contraServicioContrarefiere' => $solicitud->DescServicioOrigen,
            'contraEspecialidadContrarefiere' => $solicitud->Especialidad->Descripcion,
            'contraRecomendaciones' => $solicitud->Recomendaciones,

            'condiC' => $condicion=='C'? 'x' : '&nbsp;&nbsp;',
            'condiMe' => $condicion=='ME'? 'x' : '&nbsp;&nbsp;',
            'condiAA' => $condicion=='AA'? 'x' : '&nbsp;&nbsp;',
            'condiD' => $condicion=='D'? 'x' : '&nbsp;&nbsp;',
            'condiRV' => $condicion=='RV'? 'x' : '&nbsp;&nbsp;',
            'condiF' => $condicion=='F'? 'x' : '&nbsp;&nbsp;',

            'responsableProfesion' => $responsable->Profesion->Descripcion,
            'responsableColegio' => $responsable->Colegio->Descripcion,
            'responsableFullname' => $responsable->ApellidosNombres,
        ];

        $reporter = new Reporter();
        $reporter->loadPath($path);
        $reporter->setValues($values);
        $reporter->setOptions([
            'margin-top' => '0mm',
            'margin-left' => '0mm',
            'margin-right' => '0mm',
            'margin-bottom' => '0mm',
        ]);

        return $reporter->generate('Hoja de Contrareferencia', $format);
    }

    public function htmlDiagnosticos($items) {
        $html ='<table width="100%" border="0">';
        foreach ($items as $item) {
            $html .= '<tr>';
                $html .= '<td width="50"><b>DX '.$item->NumeroDx.'</b></td>';
                $html .= '<td>'.$item->Codigo.' - '.$item->Diagnostico->Descripcion.'</td>';
                $html .= '<td width="150"><b>TIPO: '.$item->TipoDx->Descripcion.'</b></td>';
            $html .= '</tr>';
        }
        $html .= '</table>';
        return $html;
    }

    public function htmlTratamientos($items) {
        $html ='<table width="100%" border="0">';
            $html .= '<tr>';
                $html .= '<td><b>MEDICAMENTO</b></td>';
                $html .= '<td width="50"><b>CANT</b></td>';
                $html .= '<td><b>FRECUENCIA</b></td>';
                $html .= '<td width="100"><b>PERIODO</b></td>';
            $html .= '</tr>';
        foreach ($items as $item) {
            $unidad = $item->UnidadTiempo->Descripcion;
            $periodo = $item->Periodo.' '.$unidad;
            $html .= '<tr>';
                $html .= '<td>'.$item->Medicamento->Nombre.'</td>';
                $html .= '<td>'.$item->Cantidad.'</td>';
                $html .= '<td>'.$item->Frecuencia.'</td>';
                $html .= '<td>'.$periodo.'</td>';
            $html .= '</tr>';
        }
        $html .= '</table>';
        return $html;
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

