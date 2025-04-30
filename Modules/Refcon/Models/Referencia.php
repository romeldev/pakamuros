<?php

namespace Modules\Refcon\Models;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\ConsultaExterna\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Common\Models\Ups;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Services\Reporter;

class Referencia extends Solicitud {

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
            ->where('Tipo', SolicitudResponsable::TIPO_REFERENCIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_REFERENCIA,
            ]);
    }

    public function responsableAcompania()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_REFERENCIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_REFERENCIA,
            ]);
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

        $this->save();
        $this->saveTransportes($request->Transportes);
        $this->saveCita($request->Cita);
        $this->savePaciente($request->Paciente);
        $this->saveResponsable($request->ResponsableSolicitud, 'responsableSolicitud');
        $this->saveResponsable($request->ResponsableEstablecimiento, 'responsableEstablecimiento');
        $this->saveResponsable($request->ResponsableAcompania, 'responsableAcompania');
        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveTratamientos($request->Tratamientos);

        // $this->load([
        //     'SolicitudResponsable',
        //     'SolicitudDiagnosticos',
        //     'SolicitudTratamientos',
        // ]);
        // dd('contrareferencia', $this->toArray());
        return $this;
    }

    public function saveResponsable($data, $relacion)
    {   
        $responsable = $this->$relacion;

        $responsable->IdEmpleado = $data['IdEmpleado'];
        $responsable->CodigoDocumento = $data['CodigoDocumento'];
        $responsable->NroDocumento = $data['NroDocumento'];
        $responsable->ApellidoPaterno = $data['ApellidoPaterno'];
        $responsable->ApellidoMaterno = $data['ApellidoMaterno'];
        $responsable->Nombres = $data['Nombres'];
        $responsable->CodigoProfesion = $data['CodigoProfesion'];
        $responsable->CodigoColegio = $data['CodigoColegio'];
        $responsable->CodigoSexo = $data['CodigoSexo'];
        $responsable->FechaNacimiento = $data['FechaNacimiento'];
        $responsable->save();
        // dd('responsable', $this->solicitudResponsable->toArray());
    }


    public function buildTrama()
    {
        $data['cita'] = [
            'fecha_vencimiento_sis' => $this->SolicitudCita->FechaVenceSeguro? $this->SolicitudCita->FechaVenceSeguro->format('Ymd') : null,
            'id_financiador' => $this->SolicitudCita->CodigoFinanciador,
            'num_afil' => $this->SolicitudCita->NroSeguro,

            "frecuencia_cardiaca"  =>  $this->SolicitudCita->FrecuenciaCardiaca,
            "frecuencia_respiratoria" =>  $this->SolicitudCita->FrecuenciaRespiratoria,
            "peso" =>  $this->SolicitudCita->Peso,
            "presion_arterial_diastolica" =>  $this->SolicitudCita->PresionDiastolica,
            "presion_arterial_sistolica" =>  $this->SolicitudCita->PresionSistolica,
            "resumeanamnesis" =>  $this->SolicitudCita->ResumenAnamnesis,
            "resumeexfisico" =>  $this->SolicitudCita->ResumenExamenFisico,
            "talla" => $this->SolicitudCita->Talla,
            "temperatura" => $this->SolicitudCita->Temperatura,
        ];

        $CodigoTransporte = $this->SolicitudTransportes->pluck('CodigoTransporte')->toArray();
        $CodigoTransporte = count($CodigoTransporte)==1? $CodigoTransporte[0] : $CodigoTransporte;

        $data['datos_referencia'] = [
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
            //
            'motivo_referencia' => [
                "idmotivoref" => $this->CodigoMotivo,
                "obsmotivoref" => $this->MotivoDesripcion,
            ],
            'notasobs' => $this->NotasObs,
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
            'correopac' => null,
            'telefonopac' => null,

        ];
        
        $data['responsable_referencia'] = [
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
        
        $data['persona_establecimiento'] = [
            'apelmata' => $this->ResponsableEstablecimiento->ApellidoMaterno,
            'apelpata' => $this->ResponsableEstablecimiento->ApellidoPaterno,
            'fechanac' => $this->ResponsableEstablecimiento->FechaNacimiento? $this->ResponsableSolicitud->FechaNacimiento->format('Ymd'): null,
            'idcolegio' => $this->ResponsableEstablecimiento->CodigoColegio,
            'idprofesion' => $this->ResponsableEstablecimiento->CodigoProfesion,
            'idsexo' => $this->ResponsableEstablecimiento->CodigoSexo,
            'idtipodoc' => $this->ResponsableEstablecimiento->CodigoDocumento,
            'nombper' => $this->ResponsableEstablecimiento->Nombres,
            'numdoc' => $this->ResponsableEstablecimiento->NroDocumento,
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
        
        $data['persona_acompana'] = [
            'apelmatacomp' => $this->ResponsableAcompania->ApellidoMaterno,
            'apelpatacomp' => $this->ResponsableAcompania->ApellidoPaterno,
            'fechanacacomp' => $this->ResponsableAcompania->FechaNacimiento? $this->ResponsableSolicitud->FechaNacimiento->format('Ymd'): null,
            'idcolegioacomp' => $this->ResponsableAcompania->CodigoColegio,
            'idprofesionacomp' => $this->ResponsableAcompania->CodigoProfesion,
            'idsexoacomp' => $this->ResponsableAcompania->CodigoSexo,
            'idtipodocacmop' => $this->ResponsableAcompania->CodigoDocumento,
            'nombperacomp' => $this->ResponsableAcompania->Nombres,
            'numdocacomp' => $this->ResponsableAcompania->NroDocumento,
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
        $trama = $this->buildTrama();
        dd($trama);
        $servicio = new ServicioRefcon();
        $res = $servicio->generarContrareferencia($trama);

        if($res['success']){
            $data = $res['data'];
            $this->NroContrareferencia = $data['nro_contrareferencia'];
            $this->ResEnvio = $res;
            $this->FechaEnvio = now();
            $this->IdEstado = EstadoSolicitud::PENDIENTE;
            $this->save();
        }
        return $res;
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

