<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Maestra\Establecimiento;
use Modules\Common\Models\Empleado;
use Modules\Refcon\Models\Maestro\Calificacion;
use Modules\Refcon\Models\Maestro\Condicion;
use Modules\Refcon\Models\Maestro\Diagnostico;
use Modules\Refcon\Models\Maestro\Especialidad;
use Modules\Refcon\Models\Maestro\Estado;
use Modules\Refcon\Models\Maestro\Medicamento;
use Modules\Refcon\Models\Maestro\Motivo;
use Modules\Refcon\Models\Maestro\Servicio;
use Modules\Refcon\Models\Maestro\TipoAtencion;
use Modules\Refcon\Models\Maestro\TipoEnvio;
use Modules\Refcon\Models\Maestro\TipoRegistro;
use Modules\Refcon\Models\Maestro\Transporte;
use Modules\Refcon\Models\Maestro\Upss;
use Modules\SISPRO\Traits\ReferenciaBuilder;
use phpDocumentor\Reflection\Types\This;

class Solicitud extends ModelBase {

    use ReferenciaBuilder;

    protected $table = 'RefSolicitudes';

    protected $primaryKey = 'IdSolicitud';

    public $timestamps = false;

    const TIPO_REFERENCIA = 'R';

    const TIPO_CONTRAREFERENCIA = 'C';

    const CONSULTA_EXTERNA = 1;
    const EMERGENCIA_HOSPI = 2;

    protected $fillable = [
        'Tipo',
        'IdAtencion',
        'IdRefcon',
        'Numero',
        'Correlativo',

        'IdReferenciaOrigen',
        'NroReferenciaOrigen',
        'CodigoIpressDestino',
        'CodigoUpssDestino',

        'CodigoIpressOrigen',
        'CodigoUpssOrigen',
        'IdEstado',
        'CodigoTipoAtencion',
        'CodigoTipoEnvio',
        'CodigoTipoRegistro',
        'CodigoEspecialidad',
        'CodigoCondicion',

        'NotasObs',
        'Recomendaciones',
        'CodigoMotivo',
        'MotivoDescripcion',
        'CodigoCalificacion',
        'CalificacionDescripcion',

        'EstadoDescripcion',
        'ResEnvio',
        'ResConsulta',

        'FechaCreacion',
        'FechaEnvio',
        'FechaAceptacion',
        'FechaConsulta',
        'FechaRegistro',

        'TipoServicio',
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdRefcon' => 'integer',
        'IdReferenciaOrigen' => 'integer',
        'IdEstado' => 'integer',

        'ResEnvio' => 'array',
        'ResConsulta' => 'array',

        'FechaCreacion' => 'datetime',
        'FechaEnvio' => 'datetime',
        'FechaAceptacion' => 'datetime',
        'FechaConsulta' => 'datetime',
        'FechaRegistro' => 'datetime',

        'TipoServicio' => 'integer',
    ];

    public static function tiposServicio()
    {
        return collect([
            (object)['value' => self::CONSULTA_EXTERNA, 'text' => 'CONSULTA EXTERNA'],
            (object)['value' => self::EMERGENCIA_HOSPI, 'text' => 'EMERGENCIA / HOSPITALIZACIÓN'],
        ]);
    }

    public function getIsSentAttribute()
    {
        return $this->FechaEnvio !== null;
    }

    public function getTipoServicioInfoAttribute()
    {
        return self::tiposServicio()->firstWhere('value', $this->TipoServicio);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function solicitudCita()
    {
        return $this->hasOne(SolicitudCita::class, 'IdSolicitud', 'IdSolicitud')->withDefault();
    }

    public function solicitudPaciente()
    {
        return $this->hasOne(SolicitudPaciente::class, 'IdSolicitud', 'IdSolicitud')->withDefault();
    }

    public function solicitudDiagnosticos()
    {
        return $this->hasMany(SolicitudDiagnostico::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudTratamientos()
    {
        return $this->hasMany(SolicitudTratamiento::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudProcedimientos()
    {
        return $this->hasMany(SolicitudProcedimiento::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudResponsables()
    {
        return $this->hasMany(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function solicitudTransportes()
    {
        return $this->hasMany(SolicitudTransporte::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function diagnosticos()
    {
        return $this->belongsToMany(Diagnostico::class, SolicitudDiagnostico::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'CodigoSinPto')
            ->withPivot('IdTipoDx', 'NumeroDx')
        ;
    }

    /*public function tratamientos()
    {
        return $this->belongsToMany(Medicamento::class, SolicitudTratamiento::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'Codigo');
    }*/

    public function tratamientos()
    {
        return $this->hasMany(SolicitudTratamiento::class, 'IdSolicitud', 'IdSolicitud');
    }

    public function procedimientos()
    {
        return $this->belongsToMany(Servicio::class, SolicitudProcedimiento::class, 'IdSolicitud', 'Codigo', 'IdSolicitud', 'Codigo');
    }

    public function transportes()
    {
        return $this->belongsToMany(Transporte::class, SolicitudTransporte::class, 'IdSolicitud', 'CodigoTransporte', 'IdSolicitud', 'CodigoTransporte');
    }

    public function ipressOrigen()
    {
        return $this->belongsTo(Establecimiento::class, 'CodigoIpressOrigen', 'CodigoSusalud')->withDefault();
    }

    public function ipressDestino()
    {
        return $this->belongsTo(Establecimiento::class, 'CodigoIpressDestino', 'CodigoSusalud')->withDefault();
    }

    public function upssOrigen()
    {
        return $this->belongsTo(Upss::class, 'CodigoUpssOrigen', 'Codigo')->withDefault();
    }

    public function upssDestino()
    {
        return $this->belongsTo(Upss::class, 'CodigoUpssDestino', 'Codigo')->withDefault();
    }

    public function estadoSolicitud()
    {
        return $this->belongsTo(Estado::class, 'IdEstado', 'IdEstado')->withDefault();
    }

    public function tipoAtencion()
    {
        return $this->belongsTo(TipoAtencion::class, 'CodigoTipoAtencion', 'Codigo')->withDefault();
    }
    
    public function tipoEnvio()
    {
        return $this->belongsTo(TipoEnvio::class, 'CodigoTipoEnvio', 'Codigo')->withDefault();
    }

    public function tipoRegistro()
    {
        return $this->belongsTo(TipoRegistro::class, 'CodigoTipoRegistro', 'Codigo')->withDefault();
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'CodigoEspecialidad', 'Codigo')->withDefault();
    }

    public function condicion()
    {
        return $this->belongsTo(Condicion::class, 'CodigoCondicion', 'Codigo')->withDefault();
    }

    public function motivo()
    {
        return $this->belongsTo(Motivo::class, 'CodigoMotivo', 'Codigo')->withDefault();
    }

    public function calificacion()
    {
        return $this->belongsTo(Calificacion::class, 'CodigoCalificacion', 'Codigo')->withDefault();
    }

    public function responsableRegistro()
    {
        return $this->hasOne(SolicitudResponsable::class, 'IdSolicitud', 'IdSolicitud')
            ->where('Tipo', SolicitudResponsable::TIPO_REGISTRO)
            ->withDefault([
                'Tipo' => SolicitudResponsable::TIPO_REGISTRO,
            ]);
    }

    public function getEdadDetailAttribute()
    {
        $fechaNac = $this->SolicitudPaciente->FechaNacimiento;
        $fechaSol = $this->FechaRegistro;
        $diff = $fechaNac->diff($fechaSol);
        $edadText = '';
        if ($diff->y > 0) {
            $edadText .= $diff->y . ' Año(s) ';
        }
        if ($diff->m > 0) {
            $edadText .= $diff->m . ' Mes(es) ';
        }
        if ($diff->d > 0) {
            $edadText .= $diff->d . ' día(s) ';
        }
        return trim($edadText);
    }

    public function saveTransportes($data)
    {
        $data = is_array($data) ? $data : [$data];
        $this->Transportes()->sync($data);
    }

    public function saveCita($data)
    {
        $this->SolicitudCita->IdSiaSis = $data['IdSiaSis'];
        $this->SolicitudCita->CodigoFinanciador = $data['CodigoFinanciador'];
        $this->SolicitudCita->CodigoSeguro = $data['CodigoSeguro'];
        $this->SolicitudCita->NroSeguro = $data['NroSeguro'];
        $this->SolicitudCita->FechaVenceSeguro = $data['FechaVenceSeguro'];

        if($this->Tipo=='R'){
            $this->SolicitudCita->ResumenAnamnesis = $data['ResumenAnamnesis']?? null;
            $this->SolicitudCita->ResumenExamenFisico = $data['ResumenExamenFisico']?? null;
            $this->SolicitudCita->Temperatura = $data['Temperatura']?? null;
            $this->SolicitudCita->Peso = $data['Peso']?? null;
            $this->SolicitudCita->Talla = $data['Talla']?? null;
            $this->SolicitudCita->Presion = $data['Presion']?? null;
            $this->SolicitudCita->FrecuenciaCardiaca = $data['FrecuenciaCardiaca']?? null;
            $this->SolicitudCita->FrecuenciaRespiratoria = $data['FrecuenciaRespiratoria']?? null;
        }

        $this->SolicitudCita->save();
    }

    public function savePaciente($data)
    {
        $this->SolicitudPaciente->IdPaciente = $data['IdPaciente'];
        $this->SolicitudPaciente->CodigoDocumento = $data['CodigoDocumento'];
        $this->SolicitudPaciente->NroDocumento = $data['NroDocumento'];
        $this->SolicitudPaciente->NroHistoria = $data['NroHistoria'];
        $this->SolicitudPaciente->ApellidoPaterno = $data['ApellidoPaterno'];
        $this->SolicitudPaciente->ApellidoMaterno = $data['ApellidoMaterno']?? null;
        $this->SolicitudPaciente->Nombres = $data['Nombres'];
        $this->SolicitudPaciente->CodigoSexo = $data['CodigoSexo'];
        $this->SolicitudPaciente->FechaNacimiento = $data['FechaNacimiento'];
        $this->SolicitudPaciente->Direccion = $data['Direccion'];
        $this->SolicitudPaciente->UbigeoActual = $data['UbigeoActual']?? null;
        $this->SolicitudPaciente->UbigeoReniec = $data['UbigeoReniec']?? null;
        $this->SolicitudPaciente->Celular = $data['Celular']?? null;
        $this->SolicitudPaciente->save();
    }

    public function saveResponsableRegistro()
    {
        $empleado = Empleado::find(auth()->id());
        //$profesion = $empleado->Medico->Especialidad->ProfesionRefcon;

        $this->ResponsableRegistro->IdEmpleado = $empleado->IdEmpleado;
        $this->ResponsableRegistro->CodigoDocumento = $empleado->TipoDocumento->CodigoRefcon;
        $this->ResponsableRegistro->NroDocumento = $empleado->NroDocumento;
        $this->ResponsableRegistro->ApellidoPaterno = $empleado->ApellidoPaterno;
        $this->ResponsableRegistro->ApellidoMaterno = $empleado->ApellidoMaterno;
        $this->ResponsableRegistro->Nombres = $empleado->Nombres;
        $this->ResponsableRegistro->CodigoProfesion = $empleado->TipoEmpleado->ProfesionRefcon->Codigo;//$profesion->Codigo;
        $this->ResponsableRegistro->CodigoColegio = $empleado->TipoEmpleado->ProfesionRefcon->CodigoColegio;//$profesion->CodigoColegio;
        $this->ResponsableRegistro->CodigoSexo = $empleado->IdTipoSexo==1? 'M': ($empleado->IdTipoSexo==2? 'F': null);
        $this->ResponsableRegistro->FechaNacimiento = $empleado->FechaNacimiento;
        $this->ResponsableRegistro->save();
        // dd('ResponsableRegistro', $this->ResponsableRegistro->toArray());
    }

    public function saveDiagnosticos($data)
    {
        $data = collect($data)->values()->mapWithKeys(function ($row, $key) {
            return [
                $row['Codigo'] => [
                    'Tipo' => SolicitudDiagnostico::TIPO_EGRESO,
                    'CodigoTipoDx' => $row['CodigoTipoDx'],
                    'NumeroDx' => $key+1,
                ]
            ];
        })->toArray();

        //dd($data);
        $this->Diagnosticos()->sync($data);
    }

    public function saveTratamientos($data)
    {
        //$diagnosticos = $this->SolicitudDiagnosticos;

        /*$data = collect($data)->values()->mapWithKeys(function ($row, $key) { // no genera el correlativo de Numero
            //$dx = $diagnosticos->firstWhere('Codigo', $row['CodigoDx']);
            return [
                $row['Codigo'] => [
                    'Numero' => $key+1,
                    'Cantidad' => $row['Cantidad'],
                    'Frecuencia' => $row['Frecuencia'],
                    'Periodo' => $row['Periodo']?? null,
                    'CodigoUnidad' => $row['CodigoUnidad']?? null,
                    'CodigoDx' => 'N185',//$dx->Codigo,
                    'NumeroDx' => 1,//$dx->NumeroDx,
                ]
            ];
        })->toArray();*/

        $diagnosticos = $this->SolicitudDiagnosticos;
        //dd(collect($data)->values());
        $data = collect($data)->values()->map(function($row, $key) use($diagnosticos) {
            $dx = $diagnosticos->firstWhere('Codigo', $row['CodigoDx']);

            return new SolicitudTratamiento([
                'Numero' => ($key+1),
                'Codigo' => $row['Codigo'],
                'Cantidad' => $row['Cantidad'],
                'Frecuencia' => $row['Frecuencia'] ?? null,
                'Periodo' => $row['Periodo'] ?? null,
                'CodigoUnidad' => $row['CodigoUnidad']?? null,
                'CodigoDx' => $dx->Codigo,
                'NumeroDx' => $dx->NumeroDx,
            ]);
        });

        $this->Tratamientos()->delete();
        $this->Tratamientos()->saveMany($data);
        //$this->Tratamientos()->sync($data);
    }

    public function saveProcedimientos($data)
    {
        $data = collect($data)->mapWithKeys(function ($row, $key) {
            return [
                $row['Codigo'] => [
                    'Grupo' => $row['Grupo'],
                ]
            ];
        })->toArray();
        $this->Procedimientos()->sync($data);
    }
}

