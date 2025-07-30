<?php

namespace Modules\Refcon\Models;

use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\ConsultaExterna\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Carbon\Carbon;
use Modules\Common\Models\Ups;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Services\RefconServiceImpl;
use Modules\Refcon\Services\Reporter;
use Modules\Reporte\Traits\ReporteHojaReferencia;

class Referencia extends Solicitud {

    use ReporteHojaReferencia;

    public $timestamps = false;

    public $attributes = [
        'Tipo' => Solicitud::TIPO_REFERENCIA
    ];

    protected static function booted()
    {
        static::addGlobalScope('Referencia', function ($query) {
            $query->where('Tipo', Solicitud::TIPO_REFERENCIA);
        });
    }

    public function getIsSignedAttribute()
    {
        return !!$this->reporteHojaReferencia->IdDoc && !!$this->reporteHojaReferencia->Firmado;
    }

    public function responsableSolicitud()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_REFERENCIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_REFERENCIA,
            ]);
    }

    public function responsableEstablecimiento()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_ESTABLECIMIENTO)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_ESTABLECIMIENTO,
            ]);
    }

    public function responsableTutor()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_TUTOR)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_TUTOR,
            ]);
    }

    public function responsableAcompania()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_ACOMPANIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_ACOMPANIA,
            ]);
    }

    public function deleteData()
    {
        $this->delete();
        $this->deleteReporteHojaReferencia();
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
        $this->MotivoDesripcion = $request->MotivoDescripcion;
        $this->CodigoCalificacion = $request->CodigoCalificacion;
        $this->CalificacionDescripcion = $request->CalificacionDescripcion;
        $this->Recomendaciones = $request->Recomendaciones;
        $this->NotasObs = $request->NotasObs;
        $this->IdReferenciaOrigen = $request->IdReferenciaOrigen;
        $this->NroReferenciaOrigen = $request->NroReferenciaOrigen;
        $this->CodigoIpressDestino = $request->CodigoIpressDestino;
        $this->CodigoUpssDestino = $request->CodigoUpssDestino;
        $this->CodigoEspecialidad = $request->CodigoEspecialidad;
        $this->TipoServicio = $request->TipoServicio ?? 1;

        $this->save();
        $this->saveTransportes($request->Transportes);
        $this->saveCita($request->Cita);
        $this->savePaciente($request->Paciente);
        $this->saveResponsable($request->ResponsableSolicitud,  $this->ResponsableSolicitud);
        $this->saveResponsable($request->ResponsableEstablecimiento, $this->ResponsableEstablecimiento);
        $this->saveResponsable($request->ResponsableAcompania, $this->ResponsableAcompania);
        $this->saveResponsable($request->ResponsableTutor, $this->ResponsableTutor);
        $this->saveResponsableRegistro();
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveTratamientos($request->Tratamientos);
        $this->saveProcedimientos($request->Procedimientos);

        // $this->load([
        //     'SolicitudResponsable',
        //     'SolicitudDiagnosticos',
        //     'SolicitudTratamientos',
        // ]);
        // dd('contrareferencia', $this->toArray());
        $this->saveReporteHojaReferencia();
        return $this;
    }

    public function saveResponsable($data, $modelo)
    {   
        $modelo->IdEmpleado = $data['IdEmpleado'];
        $modelo->CodigoDocumento = $data['CodigoDocumento'];
        $modelo->NroDocumento = $data['NroDocumento'];
        $modelo->ApellidoPaterno = $data['ApellidoPaterno'];
        $modelo->ApellidoMaterno = $data['ApellidoMaterno'];
        $modelo->Nombres = $data['Nombres'];
        $modelo->CodigoProfesion = $data['CodigoProfesion'] ?? null;
        $modelo->CodigoColegio = $data['CodigoColegio'] ?? null;
        $modelo->CodigoSexo = $data['CodigoSexo'];
        $modelo->FechaNacimiento = $data['FechaNacimiento'];
        $modelo->Celular = $data['Celular'] ?? null;

        if($modelo->NroDocumento) $modelo->save();

    }


    public function buildTrama()
    {
        $data['cita'] = [
            'fecha_vencimiento_sis' => (string) ($this->SolicitudCita->FechaVenceSeguro? $this->SolicitudCita->FechaVenceSeguro->format('Ymd') : null),
            'id_financiador' => (string) $this->SolicitudCita->CodigoFinanciador,
            'num_afil' => (string) $this->SolicitudCita->NroSeguro,

            "frecuencia_cardiaca"  =>  (string) $this->SolicitudCita->FrecuenciaCardiaca,
            "frecuencia_respiratoria" =>  (string) $this->SolicitudCita->FrecuenciaRespiratoria,
            "peso" =>  number_format((float)$this->SolicitudCita->Peso, 2, '.', ''),
            "presion_arterial_diastolica" =>  (string) $this->SolicitudCita->PresionDiastolica,
            "presion_arterial_sistolica" =>  (string) $this->SolicitudCita->PresionSistolica,
            "resumeanamnesis" =>  (string) $this->SolicitudCita->ResumenAnamnesis,
            "resumeexfisico" =>  (string) $this->SolicitudCita->ResumenExamenFisico,
            "talla" => number_format((float)$this->SolicitudCita->Talla, 2, '.', ''),
            "temperatura" => (string) $this->SolicitudCita->Temperatura,
        ];

        $CodigoTransporte = $this->SolicitudTransportes->pluck('CodigoTransporte')->toArray();
        $CodigoTransporte = count($CodigoTransporte)==1? $CodigoTransporte[0] : $CodigoTransporte;

        $data['datos_referencia'] = [
            'codEspecialidad' => (string) $this->Especialidad->Codigo,
            'condicion' => (string) $this->Condicion->Codigo,
            'idCarteraServicio' => (string) null,
            'desc_cartera_servicio' => (string) null,
            'fechaReferencia' => (string) $this->FechaRegistro->format('Ymd'),
            'fgRegistro' => (string) $this->CodigoTipoRegistro,
            'horaReferencia' => (string) $this->FechaRegistro->format('H:i:s'),
            'idEnvio' => (string) $this->CodigoTipoEnvio,
            'idTipoAtencion' => (string) $this->CodigoTipoAtencion,
            'idTipoTransporte' => (string) $CodigoTransporte,
            'idestabDestino' => (string) (int) $this->CodigoIpressDestino,
            'idestabOrigen' => (string) (int) $this->CodigoIpressOrigen,
            'idreferencia' => (String) $this->IdReferenciaOrigen,
            'idupsOrigen' => (string) $this->CodigoUpssOrigen,
            'idupsdestino' => (string) $this->CodigoUpssDestino,

            'motivo_referencia' => [
                "idmotivoref" => (string) $this->CodigoMotivo,
                "obsmotivoref" => (string) $this->MotivoDesripcion,
            ],
            'notasobs' => (string) $this->NotasObs,
        ];

        $data['diagnostico'] = $this->SolicitudDiagnosticos->map(function($item, $key){
            return [
                'diagnostico' => (string) $item->Codigo,
                'nro_diagnostico' => (string) $item->NumeroDx,
                'tipo_diagnostico' => (string) $item->CodigoTipoDx,
            ];
        })->toArray();
        
        $data['paciente'] = [
            'apelmatpac' =>  (string) $this->SolicitudPaciente->ApellidoMaterno,
            'apelpatpac' =>  (string) $this->SolicitudPaciente->ApellidoPaterno,
            'direccion' =>  (string) $this->SolicitudPaciente->Direccion,
            'fechnacpac' =>  (string) ($this->SolicitudPaciente->FechaNacimiento? $this->SolicitudPaciente->FechaNacimiento->format('Ymd'): null),
            'idsexo' =>  (string) $this->SolicitudPaciente->CodigoSexo,
            'idtipodoc' =>  (string) $this->SolicitudPaciente->CodigoDocumento,
            'nombpac' =>  (string) $this->SolicitudPaciente->Nombres,
            'nrohis' =>  (string) $this->SolicitudPaciente->NroHistoria,
            'numdoc' =>  (string) $this->SolicitudPaciente->NroDocumento,
            'ubigeoactual' =>  (string) $this->SolicitudPaciente->UbigeoActual,
            'ubigeoreniec' =>  (string) $this->SolicitudPaciente->UbigeoActual,
            'celularpac' =>  (string) $this->SolicitudPaciente->Celular,
            'correopac' => (string) null,
            'telefonopac' => (string) null,

        ];
        
        $data['responsable_referencia'] = [
            'apelmatrefiere' => (string) $this->ResponsableSolicitud->ApellidoMaterno,
            'apelpatrefiere' => (string) $this->ResponsableSolicitud->ApellidoPaterno,
            'fechanacrefiere' => (string) ($this->ResponsableSolicitud->FechaNacimiento? $this->ResponsableSolicitud->FechaNacimiento->format('Ymd'): null),
            'idcolegioref' => (string) $this->ResponsableSolicitud->CodigoColegio,
            'idprofesionref' => (string) $this->ResponsableSolicitud->CodigoProfesion,
            'idsexorefiere' => (string) $this->ResponsableSolicitud->CodigoSexo,
            'idtipodocref' => (string) $this->ResponsableSolicitud->CodigoDocumento,
            'nombperrefiere' => (string) $this->ResponsableSolicitud->Nombres,
            'numdocref' => (string) $this->ResponsableSolicitud->NroDocumento, //'08771800'
        ];
        
        $data['persona_establecimiento'] = [
            'apelmata' => (string) $this->ResponsableEstablecimiento->ApellidoMaterno,
            'apelpata' => (string) $this->ResponsableEstablecimiento->ApellidoPaterno,
            'fechanac' => (string) ($this->ResponsableEstablecimiento->FechaNacimiento? $this->ResponsableEstablecimiento->FechaNacimiento->format('Ymd'): null),
            'idcolegio' => (string) $this->ResponsableEstablecimiento->CodigoColegio,
            'idprofesion' => (string) $this->ResponsableEstablecimiento->CodigoProfesion,
            'idsexo' => (string) $this->ResponsableEstablecimiento->CodigoSexo,
            'idtipodoc' => (string) $this->ResponsableEstablecimiento->CodigoDocumento,
            'nombper' => (string) $this->ResponsableEstablecimiento->Nombres,
            'numdoc' => (string) $this->ResponsableEstablecimiento->NroDocumento, //'08771800'
        ];
        
        $data['personal_registra'] = [
            'apellidoMaterno' => (string) $this->ResponsableRegistro->ApellidoMaterno,
            'apellidoPaterno' => (string) $this->ResponsableRegistro->ApellidoPaterno,
            'fechaNacimiento' => (string) ($this->ResponsableRegistro->FechaNacimiento? $this->ResponsableRegistro->FechaNacimiento->format('Ymd'): null),
            'idcolegio' => (string) $this->ResponsableRegistro->CodigoColegio,
            'idprofesion' => (string) $this->ResponsableRegistro->CodigoProfesion,
            'nombres' => (string) $this->ResponsableRegistro->Nombres,
            'nroDocumento' => (string) $this->ResponsableRegistro->NroDocumento, //'08771800'
            'sexo' => (string) $this->ResponsableRegistro->CodigoSexo,
            'tipoDocumento' => (string) $this->ResponsableRegistro->CodigoDocumento,
        ];
        
        $data['persona_acompana'] = [
            'apelmatacomp' => (string) $this->ResponsableAcompania->ApellidoMaterno,
            'apelpatacomp' => (string) $this->ResponsableAcompania->ApellidoPaterno,
            'fechanacacomp' => (string) ($this->ResponsableAcompania->FechaNacimiento? $this->ResponsableAcompania->FechaNacimiento->format('Ymd'): null),
            'idcolegioacomp' => (string) $this->ResponsableAcompania->CodigoColegio,
            'idprofesionacomp' => (string) $this->ResponsableAcompania->CodigoProfesion,
            'idsexoacomp' => (string) $this->ResponsableAcompania->CodigoSexo,
            'idtipodocacmop' => (string) $this->ResponsableAcompania->CodigoDocumento,
            'nombperacomp' => (string) $this->ResponsableAcompania->Nombres,
            'numdocacomp' => (string) $this->ResponsableAcompania->NroDocumento, //'08771800'
        ];

        if(Carbon::parse($this->SolicitudPaciente->FechaNacimiento->format('Y-m-d'))->age < 18){
            $data['tutor'] = [
                'apellido_materno' => (string) $this->ResponsableTutor->ApellidoMaterno,
                'apellido_paterno' => (string) $this->ResponsableTutor->ApellidoPaterno,
                'fecha_nacimiento' => "",//(string) ($this->ResponsableTutor->FechaNacimiento? $this->ResponsableTutor->FechaNacimiento->format('Ymd'): null),
                'sexo' => (string) $this->ResponsableTutor->CodigoSexo,
                'tipo_documento' => (string) $this->ResponsableTutor->CodigoDocumento,
                'nombres' => (string) $this->ResponsableTutor->Nombres,
                'numero_documento' => (string) $this->ResponsableTutor->NroDocumento,
                'celular' => (string) $this->ResponsableTutor->Celular,
            ];

        }
        
        $data['tratamiento'] = $this->SolicitudTratamientos->map(function($detalle){
            return [
                'nro_tratamiento' => (int) $detalle->Numero,
                'cantidad' => (int) $detalle->Cantidad,
                'codigo_medicamento' => (string) $detalle->Codigo,
                'frecuencia' => (string) $detalle->Frecuencia,
                'periodo' => (int) $detalle->Periodo,
                'unidad_tiempo' => (int) $detalle->CodigoUnidad,
                'nro_diagnostico' => (int) $detalle->NumeroDx,
            ];
        })->toArray();

        $data['cpt'] = $this->SolicitudProcedimientos->isEmpty() ? (Object)[] : $this->getProcedimientos();

        return $data;
    }

    public function getProcedimientos(){

        $grupos = [
            'P' => 1,
            'L' => 7,
            'I' => 13,
        ];

        $result = [];

        foreach ($grupos as $grupo => $start) {
            $items = $this->SolicitudProcedimientos
                    ->where('Grupo', $grupo)
                    ->values()
                    ->take(6)
                    ->mapWithKeys(function ($pro, $index) use ($start) {
                        return ['cpt_' . ($index + $start) => $pro->Codigo];
                    })
                    ->toArray();

            $result = array_merge($result, $items);
        }

        return $result;
    }

    public function enviar()
    {
        $trama = $this->buildTrama();
        $servicio = new RefconServiceImpl();
        $data = $servicio->saveReferencia($trama, $this->EsEmergencia);

        $numero =  $data['data']['nro_referencia'] ?? $data['data']['nroReferencia'] ?? null;

        if($numero){
            $idRefcon = $data['data']['idReferencia'] ?? $data['data']['idreferencia'] ?? null;
            $this->IdRefcon = $idRefcon;
            $this->Numero = $numero;
            $this->ResEnvio = $data['res'];
            $this->FechaEnvio = now();
            $this->IdEstado = Estado::PENDIENTE;
            $this->saveReporteHojaReferencia();
            $this->save();
        }

        return $data;
    }

    public function generaReporte($format='inline')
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


    public static function generateData($IdAtencion)
    {
        $atencion = Atencion::find($IdAtencion);

        $atencionResponsable = $atencion->MedicoIngreso->Empleado;

        $atencionDiagnosticos = $atencion->AtencionDiagnosticos->load(['Diagnostico', 'SubClasificacionDx']);

        $recetas = $atencion->RecetasFarm->load(['Detalles.Item', 'Detalles.Diagnostico']);

        $paciente = new SolicitudPaciente([
            'IdPaciente' => $atencion->Paciente->IdPaciente,
            'IdTipoDocumento' => $atencion->Paciente->DocIdentidad->CodigoRefcon,
            'NroDocumento' => $atencion->Paciente->NroDocumento,
            'NroHistoria' => $atencion->Paciente->NroHistoriaClinica,
            'ApellidoMaterno' => $atencion->Paciente->ApellidoMaterno,
            'ApellidoPaterno' => $atencion->Paciente->ApellidoPaterno,
            'Nombres' => $atencion->Paciente->Nombres,
            'IdTipoSexo' => $atencion->Paciente->IdTipoSexo,
            'FechaNacimiento' => $atencion->Paciente->FechaNacimiento,
            'Direccion' => $atencion->Paciente->DireccionDomicilio,
            'IdDistritoActual' => $atencion->Paciente->IdDistritoDomicilio,
            'IdDistritoReniec' => $atencion->Paciente->IdDistritoProcedencia,
            'Celular' => $atencion->Paciente->Telefono,
        ]);

        $responsable = new SolicitudResponsable([
            'IdTipoDocumento' => $atencionResponsable->TipoDocumento->CodigoRefcon,
            'NroDocumento' => trim($atencionResponsable->NroDocumento),
            'ApellidoPaterno' => $atencionResponsable->ApellidoPaterno,
            'ApellidoMaterno' => $atencionResponsable->ApellidoMaterno,
            'Nombres' => $atencionResponsable->Nombres,
            'IdProfesion' => $atencionResponsable->Medico->Especialidad->IdEspecialidadRefcon,
            'IdColegio' => $atencionResponsable->Medico->Colegio->CodigoRefcon,
            'IdTipoSexo' => $atencionResponsable->IdTipoSexo,
            'FechaNacimiento' => $atencionResponsable->FechaNacimiento,
        ]);

        $cita = new SolicitudCita([
            'IdSiaSis' => $atencion->DatosAdicionales->SisFiliacion->idSiasis,
            'IdFinanciador' => Financiador::SIS,
            'IdTipoSeguro' => $atencion->DatosAdicionales->SisFiliacion->IdTipoSeguro,
            'NroSeguro' => $atencion->DatosAdicionales->SisFiliacion->NroAfiliacion,
            'FechaVenceSeguro' => $atencion->DatosAdicionales->SisFiliacion->FechaCaducidad,
        ]);

        $diagnosticos = $atencionDiagnosticos->map(function($item, $key){
            $tipoDx = TipoDx::where('Codigo', $item->SubClasificacionDx->Codigo)->first();
            return new SolicitudDiagnostico([
                'Codigo' => trim($item->Diagnostico->codigoCIEsinPto),
                'NumeroDx' => $key+1,
                'IdTipoDx' => $tipoDx? $tipoDx->IdTipoDx : null,
            ]);
        });


        $tratamientos = collect([]);
        $nroTratamiento = 1;
        foreach($recetas as $receta) {
            foreach($receta->Detalles as $detalle) {
                $esMedicamento = $detalle->Item->TipoProducto==0;
                if(!$esMedicamento) continue;
                $codigoDx = trim($detalle->Diagnostico->codigoCIEsinPto);
                $solicitudDx = $diagnosticos->where('Codigo', $codigoDx)->first();
                $numeroDx = $solicitudDx? $solicitudDx->NumeroDx : null;

                $tratamiento = new SolicitudTratamiento([
                    'Numero' => $nroTratamiento,
                    'Codigo' => $detalle->Item->Codigo,
                    'Cantidad' => $detalle->CantidadPedida,
                    'Frecuencia' => $detalle->Frecuencia,
                    'Periodo' => null,
                    'IdUnidadTiempo' => null,
                    'CodigoDx' => $codigoDx,
                    'NumeroDx' => $numeroDx,
                ]);
                $tratamientos->push($tratamiento);
                $nroTratamiento++;
            }
        }

        $codigoUps = $atencion->IdTipoServicio==TipoServicio::CONSULTA_EXTERNA? '220000'
            : ($atencion->IdTipoServicio==TipoServicio::EMERGENCIA? '230000'
            : ($atencion->IdTipoServicio==TipoServicio::HOSPITALIZACION? '240000': null));

        $upsOrigen = $codigoUps? Ups::where('CodigoSuSalud', $codigoUps)->first() : null;

        $estabOrigen = Establecimiento::where('Codigo', param('DATOS_GENERALES.CODIGO'))->first();

        $contrareferencia = new Contrareferencia([
            'IdAtencion' => $atencion->IdAtencion,
            'IdCuenta' => $atencion->IdCuenta,
            'IdTipoRegistro' => TipoRegistro::SIHCE_EXTERNOS,
            'IdTipoAtencion' => TipoAtencion::CONTRAREFERENCIA,
            'IdTipoEnvio' => TipoEnvio::CONTRAREFERENCIA,
            'FechaRegistro' => now(),
            'IdEstabOrigen' => $estabOrigen? $estabOrigen->IdEstablecimiento : null,
            'IdEstabDestino' => null,
            'IdServicioOrigen' => $upsOrigen? $upsOrigen->Codigo : null,
            'IdServicioDestino' => null,
            'IdEspecialidad' => null,
            'IdCondicionPaciente' => null,
            'IdCalificacionReferencia' => null,
            'CalificacionReferenciaComentario' => null,
            'DescServicioOrigen' => $upsOrigen? $upsOrigen->Descripcion : null,
            'DescServicioDestino' => null,
            'Recomendaciones' => null,
            'NotasObs' => null,
            'IdReferencia' => null,
            'NroReferencia' => null,
        ]);

        $contrareferencia->setRelation('SolicitudCita', $cita);
        $contrareferencia->setRelation('SolicitudResponsable', $responsable);
        $contrareferencia->setRelation('SolicitudPaciente', $paciente);
        $contrareferencia->setRelation('SolicitudDiagnosticos', $diagnosticos);
        $contrareferencia->setRelation('SolicitudTratamientos', $tratamientos);
        return $contrareferencia;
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

