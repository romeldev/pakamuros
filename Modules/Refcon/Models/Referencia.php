<?php

namespace Modules\Refcon\Models;

use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\ConsultaExterna\Establecimiento;
use App\SIGH\Models\Maestra\TipoServicio;
use Modules\Common\Models\Ups;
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

    public function responsableReferencia()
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
            $estado = EstadoSolicitud::find(EstadoSolicitud::REGISTRADO);
            $this->IdEstado = $estado->IdEstado;
            $this->EstadoDescripcion = $estado->Descripcion;
            $this->FechaCreacion = now();
        }

        // $this->Numero = $request->Numero;
        $this->IdEstabOrigen = $request->IdEstabOrigen;
        $this->IdEstabDestino = $request->IdEstabDestino;
        $this->IdServicioOrigen = $request->IdServicioOrigen;
        $this->IdServicioDestino = $request->IdServicioDestino;
        $this->FechaRegistro = $request->FechaRegistro;
        $this->IdTipoAtencion = $request->IdTipoAtencion;
        $this->IdTipoEnvio = $request->IdTipoEnvio;
        $this->IdTipoRegistro = $request->IdTipoRegistro;
        $this->IdEspecialidad = $request->IdEspecialidad;
        $this->IdCondicionPacienteCon = $request->IdCondicionPacienteCon;
        $this->NotasObs = $request->NotasObs;
        $this->Recomendaciones = $request->Recomendaciones;
        $this->DescServicioOrigen = $request->DescServicioOrigen;
        $this->DescServicioDestino = $request->DescServicioDestino;
        // $this->IdSolicitudRefcon = $request->IdSolicitudRefcon;

        $this->IdAtencion = $request->IdAtencion;
        // $this->IdRefcon = $request->IdRefcon;
        // $this->IdMotivoReferencia = $request->IdMotivoReferencia;
        // $this->MotivoReferenciaObs = $request->MotivoReferenciaObs;
        $this->IdCalificacionReferencia = $request->IdCalificacionReferencia;
        $this->CalificacionReferenciaComentario = $request->CalificacionReferenciaComentario;
        $this->IdReferencia = $request->IdReferencia;
        $this->NroReferencia = $request->NroReferencia;

        $this->save();
        $this->saveTransportes($request->Transportes);
        $this->saveCita($request->Cita);
        $this->savePaciente($request->Paciente);
        $this->saveResponsable($request->Responsable);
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

    public function saveResponsable($data)
    {
        $this->solicitudResponsable->IdEmpleado = $data['IdEmpleado'];
        $this->solicitudResponsable->IdTipoDocumento = $data['IdTipoDocumento'];
        $this->solicitudResponsable->NroDocumento = $data['NroDocumento'];
        $this->solicitudResponsable->ApellidoPaterno = $data['ApellidoPaterno'];
        $this->solicitudResponsable->ApellidoMaterno = $data['ApellidoMaterno'];
        $this->solicitudResponsable->Nombres = $data['Nombres'];
        $this->solicitudResponsable->IdProfesion = $data['IdProfesion'];
        $this->solicitudResponsable->IdColegio = $data['IdColegio'];
        $this->solicitudResponsable->IdTipoSexo = $data['IdTipoSexo'];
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
            'idtipodoc' =>  $this->SolicitudPaciente->IdTipoDocumento,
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
            'idcolegioref' => $this->SolicitudResponsable->IdColegio? fill($this->SolicitudResponsable->IdColegio, '0', 2): '00',
            'idprofesionref' => $this->SolicitudResponsable->IdProfesion,
            'idsexorefiere' => $this->SolicitudResponsable->TipoSexo->Codigo,
            'idtipodocref' => $this->SolicitudResponsable->IdTipoDocumento,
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

