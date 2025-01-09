<?php

namespace Modules\Refcon\Models;

use App\Services\ServicioRefcon;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Services\Reporter;

class Contrareferencia extends Solicitud {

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
    }

    public function saveData($request)
    {
        if(!$this->IdSolicitud) {
            $this->IdEstado = Estado::REGISTRADO;
            $this->EstadoDescripcion = $this->Estado->Descripcion;
            $this->FechaCreacion = now();
        }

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

        $this->saveTransportes($request->Transportes);
        $this->saveCita($request->Cita);
        $this->savePaciente($request->Paciente);
        $this->saveResponsable($request->Responsable);
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveTratamientos($request->Tratamientos);

        $this->load([
            'solicitudTransportes',
            'solicitudCita',
            'solicitudPaciente',
            'SolicitudResponsable',
            'SolicitudDiagnosticos',
            'SolicitudTratamientos',
        ]);
        dd('contrareferencia', $this->toArray());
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

    public function buildTrama()
    {
        $data['cita'] = [
            'fecha_vencimiento_sis' => $this->SolicitudCita->FechaVenceSeguro? $this->SolicitudCita->FechaVenceSeguro->format('Ymd') : null,
            'id_financiador' => $this->SolicitudCita->IdFinanciador,
            'num_afil' => $this->SolicitudCita->NroSeguro,
        ];

        $idTipoTransporte = $this->SolicitudTransportes->pluck('IdTipoTransporte')->toArray();
        $idTipoTransporte = count($idTipoTransporte)==1? $idTipoTransporte[0] : $idTipoTransporte;

        $data['datosContrareferencia'] = [
            'codEspecialidad' => $this->Especialidad->Codigo,
            'condicion' => $this->condicionPacienteCon->Codigo,
            'desc_cartera_servicio' => null,
            'fechacontrareferencia' => $this->FechaRegistro->format('Ymd'),
            'fgRegistro' => $this->IdTipoRegistro,
            'horaContrareferencia' => $this->FechaRegistro->format('H:i:s'),
            'idCarteraServicio' => null,
            'idEnvio' => $this->TipoEnvio->Codigo,
            'idTipoAtencion' => $this->TipoAtencion->Codigo,
            'idTipoTransporte' => $idTipoTransporte,
            'idestabDestino' => fill($this->EstabDestino->Codigo, '0', 6),
            'idestabOrigen' => fill($this->EstabOrigen->Codigo, '0', 6),
            'idreferencia' => $this->IdReferencia,
            'idupsOrigen' => $this->IdServicioOrigen,
            'idupsdestino' => $this->IdServicioDestino,
            'recomendacion' => $this->Recomendaciones,
            'notasobs' => $this->NotasObs,

            'calificacionReferencia' => [
                'calificacion' => $this->CalificacionReferencia->Codigo,
                'calificacionComentario' => $this->CalificacionReferenciaComentario, 
            ],
        ];

        $data['diagnostico'] = $this->SolicitudDiagnosticos->map(function($item, $key){
            return [
                'diagnostico' => $item->Codigo,
                'nro_diagnostico' => $item->NumeroDx,
                'tipo_diagnostico' => $item->TipoDx->Codigo,
            ];
        })->toArray();
        

        $data['paciente'] = [
            'apelmatpac' =>  $this->SolicitudPaciente->ApellidoMaterno,
            'apelpatpac' =>  $this->SolicitudPaciente->ApellidoPaterno,
            'direccion' =>  $this->SolicitudPaciente->Direccion,
            'fechnacpac' =>  $this->SolicitudPaciente->FechaNacimiento? $this->SolicitudPaciente->FechaNacimiento->format('Ymd'): null,
            'idsexo' =>  $this->SolicitudPaciente->TipoSexo->Codigo,
            'idtipodoc' =>  $this->SolicitudPaciente->CodigoDocumento,
            'nombpac' =>  $this->SolicitudPaciente->Nombres,
            'nrohis' =>  $this->SolicitudPaciente->NroHistoria,
            'numdoc' =>  $this->SolicitudPaciente->NroDocumento,
            'ubigeoactual' =>  fill( $this->SolicitudPaciente->DistritoActual->IdReniec, '0', 6),
            'ubigeoreniec' =>  fill( $this->SolicitudPaciente->DistritoActual->IdReniec, '0', 6),
            'celularpac' =>  $this->SolicitudPaciente->Celular,
        ];

        $data['responsableContrareferencia'] = [
            'apelmatrefiere' => $this->SolicitudResponsable->ApellidoMaterno,
            'apelpatrefiere' => $this->SolicitudResponsable->ApellidoPaterno,
            'fechanacrefiere' => $this->SolicitudResponsable->FechaNacimiento? $this->SolicitudResponsable->FechaNacimiento->format('Ymd'): null,
            'CodigoColegioref' => $this->SolicitudResponsable->CodigoColegio? fill($this->SolicitudResponsable->CodigoColegio, '0', 2): '00',
            'CodigoProfesionref' => $this->SolicitudResponsable->CodigoProfesion,
            'idsexorefiere' => $this->SolicitudResponsable->TipoSexo->Codigo,
            'idtipodocref' => $this->SolicitudResponsable->CodigoDocumento,
            'nombperrefiere' => $this->SolicitudResponsable->Nombres,
            'numdocref' => $this->SolicitudResponsable->NroDocumento,
        ];

        $data['tratamiento'] = $this->SolicitudTratamientos->map(function($detalle){
            return [
                'nro_tratamiento' => null,
                'cantidad' => $detalle->Cantidad,
                'codigo_medicamento' => $detalle->Codigo,
                'frecuencia' => $detalle->Frecuencia,
                'periodo' => $detalle->Periodo,
                'unidad_tiempo' => $detalle->UnidadTiempo->Codigo,
                'nro_diagnostico' => $detalle->NumeroDx,
            ];
        })->toArray();

        // dd($data);
        return $data;
    }

    public function enviar()
    {
        $trama = $this->buildTrama();
        $servicio = new ServicioRefcon();
        $res = $servicio->generarContrareferencia($trama);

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

