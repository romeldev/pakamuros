<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\Services\ServicioRefcon;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use App\SIGH\Models\Maestra\TipoSolicitud;
use Modules\SISPRO\Traits\ReferenciaBuilder;

class SolicitudOld extends ModelBase {

    use ReferenciaBuilder;

    protected $table = 'RefSolicitudes';

    protected $primaryKey = 'IdSolicitud';

    public $timestamps = false;

    const TIPO_REFERENCIA = 'R';

    const TIPO_CONTRAREFERENCIA = 'C';

    protected $fillable = [
        'Tipo',
        'Numero',
        'IdEstado',
        'IdEstabOrigen',
        'IdEstabDestino',
        'IdServicioOrigen',
        'IdServicioDestino',
        'FechaHora',
        'IdTipoAtencion',
        'IdTipoEnvio',
        'IdTipoRegistro',
        'IdEspecialidad',
        'IdCondicionPaciente',
        'IdMotivoSolicitud',
        'Notas',
        'DescServicioOrigen',
        'DescServicioDestino',
        'Estado',
        'IdSolicitudRefcon',
        'ResEnvio',
        'ResConsulta',
        'FechaEnvio',
        'FechaConsulta',

        'IdAtencion',
        'DetalleMotivo', // (new)
    ];

    protected $casts = [
        'IdEstado' => 'integer',
        'IdEstabOrigen' => 'integer',
        'IdEstabDestino' => 'integer',
        // 'IdServicioOrigen' => 'integer',
        // 'IdServicioDestino' => 'integer',
        'FechaHora' => 'datetime',
        'IdTipoAtencion' => 'integer',
        'IdTipoEnvio' => 'integer',
        'IdTipoRegistro' => 'integer',
        'IdEspecialidad' => 'integer',
        'IdCondicionPaciente' => 'integer',
        'IdMotivoSolicitud' => 'integer',
        'ResEnvio' => 'array',
        'ResConsulta' => 'array',
        'IdSolicitudRefcon' => 'integer',
        'FechaEnvio' => 'datetime',
        'FechaConsulta' => 'datetime',

        'IdAtencion' => 'integer',
    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function cita()
    {
        return $this->hasOne(SolicitudCita::class, 'IdSolicitud', 'IdSolicitud')->withDefault();
    }

    public function paciente()
    {
        return $this->hasOne(SolicitudPaciente::class, 'IdSolicitud', 'IdSolicitud')->withDefault();
    }

    public function SolicitudDiagnosticos()
    {
        return $this->hasMany(SolicitudDiagnostico::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function referenciaTratamientos()
    {
        return $this->hasMany(SolicitudTratamiento::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function referenciaProcedimientos()
    {
        return $this->hasMany(SolicitudProcedimiento::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(CatalogoDiagnostico::class, SolicitudDiagnostico::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'CodigoSinPto')
            ->withPivot('IdTipoDx', 'NumeroDx')
        ;
    }

    public function tratamientos()
    {
        return $this->belongsToMany(CatalogoMedicamento::class, SolicitudTratamiento::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'Codigo');
    }

    public function procedimientos()
    {
        return $this->belongsToMany(CatalogoServicio::class, SolicitudProcedimiento::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'Codigo');
    }

    public function tiposTransporte()
    {
        return $this->belongsToMany(TipoTransporte::class, SolicitudTransporte::class, 'IdSolicitud', 'IdTipoTransporte', 'IdSolicitud', 'IdTipoTransporte');
    }

    public function responsables()
    {
        return $this->hasMany(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function transportes()
    {
        return $this->hasMany(SolicitudTransporte::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function responsableSolicitud()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_REFERENCIA)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_REFERENCIA,
            ]);
    }

    public function responsableEstab()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_ESTABL)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_ESTABL,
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

    public function estabDestino()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstabDestino', 'IdEstablecimiento')->withDefault();
    }

    public function estabOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'IdEstabOrigen', 'IdEstablecimiento')->withDefault();
    }

    public function estadoSolicitud()
    {
        return $this->belongsTo(EstadoSolicitud::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad', 'IdEspecialidad')->withDefault();
    }

    public function condicionPaciente()
    {
        return $this->belongsTo(CondicionPaciente::class, 'IdCondicionPaciente', 'IdCondicionPaciente')->withDefault();
    }

    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'IdTipoRegistro', 'IdTipoRegistro')->withDefault();
    }

    public function tipoEnvio()
    {
        return $this->belongsTo(TipoEnvio::class, 'IdTipoEnvio', 'IdTipoEnvio')->withDefault();
    }

    public function tipoAtencion()
    {
        return $this->belongsTo(TipoAtencion::class, 'IdTipoAtencion', 'IdTipoAtencion')->withDefault();
    }

    public function tipoTransporte()
    {
        return $this->belongsTo(TipoTransporte::class, 'IdTipoTransporte', 'IdTipoTransporte')->withDefault();
    }

    public function motivoSolicitud()
    {
        return $this->belongsTo(MotivoSolicitud::class, 'IdMotivoSolicitud', 'IdMotivoSolicitud')->withDefault();
    }

    public function getTramaAttribute()
    {
        $fillZero = function($value, $length=6) {
            $value = trim($value);
            if($value==="") return null;
            return str_pad($value, $length, "0", STR_PAD_LEFT);
        };

        $data['paciente'] = [
            'apelmatpac' =>  $this->Paciente->ApellidoMaterno,
            'apelpatpac' =>  $this->Paciente->ApellidoPaterno,
            'direccion' =>  $this->Paciente->Direccion,
            'fechnacpac' =>  $this->Paciente->FechaNacimiento? $this->Paciente->FechaNacimiento->format('Ymd'): null,
            'idsexo' =>  $this->Paciente->TipoSexo->Codigo,
            'idtipodoc' =>  $this->Paciente->IdTipoDocumento,
            'nombpac' =>  $this->Paciente->Nombres,
            'nrohis' =>  $this->Paciente->NroHistoria,
            'numdoc' =>  $this->Paciente->NroDocumento,
            'ubigeoactual' =>  $fillZero( $this->Paciente->DistritoActual->IdReniec),
            'ubigeoreniec' =>  $fillZero( $this->Paciente->DistritoActual->IdReniec),
            'celularpac' =>  $this->Paciente->Celular,
        ];

        $data['responsable_referencia'] = [
            'apelmatrefiere' => $this->ResponsableSolicitud->ApellidoMaterno,
            'apelpatrefiere' => $this->ResponsableSolicitud->ApellidoPaterno,
            'fechanacrefiere' => $this->ResponsableSolicitud->FechaNacimiento? $this->ResponsableSolicitud->FechaNacimiento->format('Ymd'): null,
            'idcolegioref' => $this->ResponsableSolicitud->IdColegio? $fillZero($this->ResponsableSolicitud->IdColegio, 2): '00',
            'idprofesionref' => $this->ResponsableSolicitud->IdProfesion,
            'idsexorefiere' => $this->ResponsableSolicitud->TipoSexo->Codigo,
            'idtipodocref' => $this->ResponsableSolicitud->IdTipoDocumento,
            'nombperrefiere' => $this->ResponsableSolicitud->Nombres,
            'numdocref' => $this->ResponsableSolicitud->NroDocumento,
        ];

        $data['persona_establecimiento'] = [
            'apelmata' => $this->ResponsableEstab->ApellidoMaterno,
            'apelpata' => $this->ResponsableEstab->ApellidoPaterno,
            'fechanac' => $this->ResponsableEstab->FechaNacimiento? $this->ResponsableSolicitud->FechaNacimiento->format('Ymd'): null,
            'idcolegio' => $this->ResponsableEstab->IdColegio? $fillZero($this->ResponsableEstab->IdColegio, 2): '00',
            'idprofesion' => $this->ResponsableEstab->IdProfesion,
            'idsexo' => $this->ResponsableEstab->TipoSexo->Codigo,
            'idtipodoc' => $this->ResponsableEstab->IdTipoDocumento,
            'nombper' => $this->ResponsableEstab->Nombres,
            'numdoc' => $this->ResponsableEstab->NroDocumento,
        ];

        $data['persona_acompana'] = [
            'apelmatacomp' => $this->ResponsableAcompania->ApellidoMaterno,
            'apelpatacomp' => $this->ResponsableAcompania->ApellidoPaterno,
            'fechanacacomp' => $this->ResponsableAcompania->FechaNacimiento? $this->ResponsableSolicitud->FechaNacimiento->format('Ymd'): null,
            'idcolegioacomp' => $this->ResponsableAcompania->IdColegio,
            'idprofesionacomp' => $this->ResponsableAcompania->IdProfesion,
            'idsexoacomp' => $this->ResponsableAcompania->TipoSexo->Codigo,
            'idtipodocacmop' => $this->ResponsableAcompania->IdTipoDocumento,
            'nombperacomp' => $this->ResponsableAcompania->Nombres,
            'numdocacomp' => $this->ResponsableAcompania->NroDocumento,
        ];

        $data['cita'] = [
            'resumeanamnesis' => $this->Cita->ResumenAnamnesis,
            'resumeexfisico' => $this->Cita->ResumenExamenFisico,
            'id_financiador' => $this->Paciente->IdFinanciador,
            'num_afil' => $this->Paciente->NroSeguro,
            'peso' => $this->Cita->Peso,
            'talla' => $this->Cita->Talla,
            'temperatura' => $this->Cita->Temperatura,
            'presion_arterial_sistolica' => $this->Cita->PresionSistolica,
            'presion_arterial_diastolica' => $this->Cita->PresionDiastolica,
            'frecuencia_cardiaca' => $this->Cita->FrecuenciaCardiaca,
            'frecuencia_respiratoria' => $this->Cita->FrecuenciaRespiratoria,
            'fecha_vencimiento_sis' => $this->Paciente->FechaVencimiento,
        ];

        $data['diagnostico'] = $this->SolicitudDiagnosticos->map(function($detalle){
            return [
                'diagnostico' => $detalle->Codigo,
                'tipo_diagnostico' => $detalle->TipoDx->Codigo,
                'nro_diagnostico' => $detalle->NumeroDx,
            ];
        })->toArray();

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

        $data['cpt'] = (object) $this->SolicitudProcedimientos->mapWithKeys(function($detalle, $key){
            return [
                'cpt_'.($key+1) => $detalle->Codigo,
            ];
        })->toArray();

        $idTipoTransporte = $this->TiposTransporte->pluck('IdTipoTransporte')->toArray()[0]?? null;

        $data['datos_referencia'] = [
            'codEspecialidad' => $this->Especialidad->Codigo,
            'condicion' => $this->CondicionPaciente->Codigo,
            'desc_Cartera_servicio' => null,
            'fechaSolicitud' => $this->FechaHora? $this->FechaHora->format('Ymd'): null,
            'fgRegistro' => $this->IdTipoRegistro,
            'horaSolicitud' => $this->FechaHora? $this->FechaHora->format('H:m'): null,
            'idCarteraServicio' => null,
            'idEnvio' => $this->TipoEnvio->Codigo,
            'idTipoAtencion' => $this->TipoAtencion->Codigo,
            'idTipoTransporte' => $idTipoTransporte,
            'idestabDestino' => fill($this->EstabDestino->Codigo, '0', 6),
            'idestabOrigen' => fill($this->EstabOrigen->Codigo, '0', 6),
            'idupsOrigen' => $this->IdServicioOrigen,
            'idupsdestino' => $this->IdServicioDestino,
            'notasobs' => $this->Notas,
            'motivo_referencia' => [
                'idmotivoref' => $this->IdMotivoSolicitud,
                'obsmotivoref' => $this->MotivoSolicitud->Descripcion,
            ],
        ];
        
        // dd($data['datos_referencia']);

        return $data;
    }

    public function enviar()
    {
        $servicioRefcon = new ServicioRefcon();
        $res = $servicioRefcon->generaSolicitud($this->trama);

        if($res['success']){
            $data = $res['data'];
            $this->Numero = $data['nro_referencia'];
            $this->IdSolicitudRefcon = $data['idSolicitud'];
            $this->ResEnvio = $res;
            $this->FechaEnvio = now();
            $this->IdEstado = EstadoSolicitud::REGISTRADO;
            $this->save();
        }

        return $res;
    }

    public function deleteData()
    {
        $this->deleteAtencionSolicitud();
        $this->delete();
        return true;
    }

    public function saveData($request)
    {
        if(!$this->IdSolicitud){
            $this->IdEstado = 10;
        }

        $this->IdAtencion = $request->IdAtencion;
        $this->IdEstabOrigen = $request->IdEstabOrigen;
        $this->IdEstabDestino = $request->IdEstabDestino;
        $this->IdServicioOrigen = $request->IdServicioOrigen;
        $this->IdServicioDestino = $request->IdServicioDestino;
        $this->FechaHora = $request->FechaHora;
        $this->IdTipoAtencion = $request->IdTipoAtencion;
        $this->IdTipoEnvio = $request->IdTipoEnvio;
        $this->IdTipoRegistro = $request->IdTipoRegistro;
        $this->IdEspecialidad = $request->IdEspecialidad;
        $this->IdCondicionPaciente = $request->IdCondicionPaciente;
        $this->IdMotivoSolicitud = $request->IdMotivoSolicitud;
        $this->DetalleMotivo = $request->DetalleMotivo;
        $this->Notas = $request->Notas;
        $this->DescServicioOrigen = $request->DescServicioOrigen;
        $this->DescServicioDestino = $request->DescServicioDestino;
        $this->save();

        $this->saveCita($request->Cita);
        $this->savePaciente($request->Paciente);

        $this->saveDiagnosticos($request->Diagnosticos);
        $this->saveTratamientos($request->Tratamientos);
        $this->saveProcedimientos($request->Procedimientos);
        $this->saveResponsable($request->ResponsableSolicitud, SolicitudResponsable::TIPO_REFERENCIA);
        $this->saveResponsable($request->ResponsableEstab, SolicitudResponsable::TIPO_ESTABL);
        $this->saveResponsable($request->ResponsableAcompania, SolicitudResponsable::TIPO_ACOMPANIA);
        $this->saveTransportes($request->Transportes);

        $this->saveAtencionSolicitud();

        return $this;
    }

    public function saveAtencionSolicitud()
    {
        $this->Atencion->DatosAdicionales->IdTipoSolicitudDestino = TipoSolicitud::MINSA;
        $this->Atencion->DatosAdicionales->IdEstablecimientoDestino = $this->IdEstabDestino;
        $this->Atencion->DatosAdicionales->IdEstablecimientoNoMinsaDestino = null;
        $this->Atencion->DatosAdicionales->NroSolicitudDestino = $this->Numero;
        $this->Atencion->DatosAdicionales->save();
        // dd('AtencionDatosAdicionales', $this->Atencion->DatosAdicionales->toArray());
    }

    public function deleteAtencionSolicitud()
    {
        if($this->Atencion->DatosAdicionales->IdTipoSolicitudDestino == TipoSolicitud::MINSA) {
            $this->Atencion->DatosAdicionales->IdTipoSolicitudDestino = null;
            $this->Atencion->DatosAdicionales->IdEstablecimientoDestino = null;
            $this->Atencion->DatosAdicionales->NroSolicitudDestino = null;
            $this->Atencion->DatosAdicionales->save();
        }
    }

    public function saveTransportes($data)
    {
        $this->TiposTransporte()->sync($data);
    }

    public function saveCita($data)
    {
        $this->Cita->ResumenAnamnesis = $data['ResumenAnamnesis'];
        $this->Cita->ResumenExamenFisico = $data['ResumenExamenFisico'];
        $this->Cita->Temperatura = $data['Temperatura'];
        $this->Cita->Peso = $data['Peso'];
        $this->Cita->Talla = $data['Talla'];
        $this->Cita->Presion = $data['Presion'];
        $this->Cita->FrecuenciaCardiaca = $data['FrecuenciaCardiaca'];
        $this->Cita->FrecuenciaRespiratoria = $data['FrecuenciaRespiratoria'];
        $this->Cita->save();
    }

    public function savePaciente($data)
    {
        $this->Paciente->IdPaciente = $data['IdPaciente'];
        $this->Paciente->IdTipoDocumento = $data['IdTipoDocumento'];
        $this->Paciente->NroDocumento = $data['NroDocumento'];
        $this->Paciente->NroHistoria = $data['NroHistoria'];
        $this->Paciente->ApellidoMaterno = $data['ApellidoMaterno'];
        $this->Paciente->ApellidoPaterno = $data['ApellidoPaterno'];
        $this->Paciente->Nombres = $data['Nombres'];
        $this->Paciente->IdTipoSexo = $data['IdTipoSexo'];
        $this->Paciente->FechaNacimiento = $data['FechaNacimiento'];
        $this->Paciente->Direccion = $data['Direccion'];
        $this->Paciente->IdDistritoActual = $data['IdDistritoActual'];
        $this->Paciente->IdDistritoReniec = $data['IdDistritoReniec'];
        $this->Paciente->Celular = $data['Celular'];
        $this->Paciente->IdSiaSis = $data['IdSiaSis'];
        $this->Paciente->IdFinanciador = $data['IdFinanciador'];
        $this->Paciente->IdTipoSeguro = $data['IdTipoSeguro'];
        $this->Paciente->NroSeguro = $data['NroSeguro'];
        $this->Paciente->FechaVencimiento = $data['FechaVencimiento'];
        $this->Paciente->save();
    }

    public function saveDiagnosticos($data)
    {
        $data = collect($data)->mapWithKeys(function ($row, $key) {
            return [
                $row['Codigo'] => [
                    'IdTipoDx' => $row['IdTipoDx'],
                    'NumeroDx' => $key+1,
                ]
            ];
        })->toArray();

        $this->Diagnosticos()->sync($data);
    }

    public function saveTratamientos($data)
    {
        $diagnosticos = $this->SolicitudDiagnosticos;

        $data = collect($data)->mapWithKeys(function ($row, $key) use($diagnosticos) {
            $dx = $diagnosticos->where('Codigo', $row['CodigoDx'])->first();
            return [
                $row['Codigo'] => [
                    'Numero' => $key+1,
                    'Cantidad' => $row['Cantidad'],
                    'Frecuencia' => $row['Frecuencia'],
                    'Periodo' => $row['Periodo'],
                    'IdUnidadTiempo' => $row['IdUnidadTiempo'],
                    'CodigoDx' => $dx->Codigo,
                    'NumeroDx' => $dx->NumeroDx,
                ]
            ];
        })->toArray();

        $this->Tratamientos()->sync($data);
    }

    public function saveProcedimientos($data)
    {
        $data = collect($data)->mapWithKeys(function ($row) {
            return [
                $row['Codigo'] => [
                    'Grupo' => $row['Grupo'],
                ]
            ];
        })->toArray();

        $this->Procedimientos()->sync($data);
    }

    public function saveResponsable($data, $tipo)
    {
        if($data['NroDocumento']) {
            $x = SolicitudResponsable::updateOrCreate([
                'IdSolicitud' => $this->IdSolicitud,
                'Tipo' => $tipo,
            ], [
                'Tipo' => $tipo,
                'IdEmpleado' => $data['IdEmpleado']?? null,
                'IdTipoDocumento' => $data['IdTipoDocumento']?? null,
                'NroDocumento' => $data['NroDocumento']?? null,
                'ApellidoPaterno' => $data['ApellidoPaterno']?? null,
                'ApellidoMaterno' => $data['ApellidoMaterno']?? null,
                'Nombres' => $data['Nombres']?? null,
                'IdProfesion' => $data['IdProfesion']?? null,
                'IdColegio' => $data['IdColegio']?? null,
                'IdTipoSexo' => $data['IdTipoSexo']?? null,
                'FechaNacimiento' => $data['FechaNacimiento']?? null,
            ]);

        }else {
            SolicitudResponsable::where([
                'IdSolicitud' => $this->IdSolicitud,
                'Tipo' => $tipo,
            ])->delete();
        }
    }
}

