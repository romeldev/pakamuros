<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Cama;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Servicio;
use App\SIGH\Models\Common\SisFiliacion;
use App\SIGH\Models\Emergencia\CausaExternaMorbilidad;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\Gravedad;
use App\SIGH\Models\Maestra\OrigenAtencion;
use App\SIGH\Models\Maestra\Sexo;
use Illuminate\Support\Facades\Storage;

class Triaje extends ModelBase {

    protected $table = "em_triajes";

    protected $primaryKey = 'IdTriaje';

    // public $timestamps = false;

    const TIPO_SERVICIO_CE = 1;
    const TIPO_SERVICIO_EM = 2;
    const TIPO_SERVICIO_HO = 3;

    const SERVICIO_TRIAGE_EM = 299;

    const TIPO_PREADMIN = 1;
    const TIPO_CONSULTA = 2;
    const TIPO_VISITA = 3;

    const TA_CONSULTA_RAPIDA = 1;
    const TA_DERIVACION_SERVICIO = 2;
    const TA_ALTA_DIRECTA = 3;

    protected $fillable = [
        // DATOS ATENCION
        'IdServicioTriaje',
        'Tipo',
        'TipoAtencion', // DERIVACION A SERVICIO, ALTA DIRECTA,
        'IdTipoServicio',
        'IdServicio',
        'IdCama',
        'IdOrigenAtencion',
        'IdTipoGravedad',
        'IdEmpleado',
        'IdMotivoAtencion',
        'IdAtencion',

        // PACIENTE
        'SinHistoria',
        'IdPaciente',
        'IdDocIdentidad',
        'NroDocumento',
        'ApellidosNombres',
        'IdTipoEdad',
        'IdTipoSexo',
        'Edad',

        // SIGNOS VITALES
        'Presion',
        'Temp',
        'Peso',
        'Talla',
        'Pulso',
        'Sato2',
        'Fc',
        'Fr',

        // ANAMNESIS
        'MotivoConsulta',
        'TiempoEnfermedad',
        'Relato',
        'Antecedentes',
        'EFGeneral',
        'EFRespiratorio',
        'EFCardiovascular',
        'EFAbdomen',
        'EFNeurologico',
        'EFGenitorurinario',
        'EFLocomotor',
        'EFOtros',
        'Evolucion',

        'IdSiaSis',
        'CodigoEstablAdscripcion',
        'Foto',

        // New
        'FechaNacimiento',
        'AcompanianteParentesco',
        'Acompaniante',
        'Telefono',
        'IdCausaExternaMorbilidad',
        'Observacion',
        'IdAsistente',
    ];

    protected  $appends  = [
        'EdadText'
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'IdServicioTriaje' => 'integer',
        'IdServicio' => 'integer',
        'IdOrigenAtencion' => 'integer',
        'IdTipoGravedad' => 'integer',
        'IdEmpleado' => 'integer',
        'IdMotivoAtencion' => 'integer',
        'IdPaciente' => 'integer',
        'IdDocIdentidad' => 'integer',
        'IdTipoEdad' => 'integer',
        'IdTipoSexo' => 'integer',
        'IdAtencion' => 'integer',
        'TipoAtencion' => 'integer',
        'IdCama' => 'integer',

        'IdAsistente' => 'integer',
        'IdCausaExternaMorbilidad' => 'integer',
        'FechaNacimiento' => 'date',
    ];

    public static function tiposAtencion()
    {
        return collect([
            (object) [ 'value' => self::TA_CONSULTA_RAPIDA, 'text' => 'CONSULTA RAPIDA' ],
            (object) [ 'value' => self::TA_DERIVACION_SERVICIO, 'text' => 'DERIVACION A SERVICIO' ],
            (object) [ 'value' => self::TA_ALTA_DIRECTA, 'text' => 'ALTA DIRECTA' ],
        ]);
    }

    public function getEdadDescripcionAttribute()
    {
        $IdTipoEdad = $this->IdTipoEdad;
        $Edad = $this->Edad;

        if($IdTipoEdad == Edad::YEARS) {
            return "$Edad años";
        }else if($IdTipoEdad == Edad::MONTHS) {
            return "$Edad meses";
        }else if($IdTipoEdad == Edad::DAYS) {
            return "$Edad dias";
        }else if($IdTipoEdad == Edad::HOURS) {
            return "$Edad horas";
        }
        return null;
    }

    public function getTipoAtencionTextAttribute()
    {
        $item = Triaje::tiposAtencion()->firstWhere('value', $this->TipoAtencion);
        return $item? $item->text: 'Unkonwn';
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->Nombres,
        ]));
    }
    public function getNombresApellidosAttribute()
    {
        return trim(implode(" ", [
            $this->Nombres,
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
        ]));
    }

    public function getFotoB64Attribute() {

        if( $this->Foto ){
            $contents = Storage::disk('local')->get($this->Foto);
            $base64 = base64_encode($contents);
            return 'data:image/jpeg;base64,'.$base64;
        }
        return null;
    }

    public function getPresionSistolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[0]?? null;
    }

    public function getPresionDiastolicaAttribute()
    {
        $parts = explode('/', $this->Presion);
        return $parts[1]?? null;
    }

    public function filiacionSis()
    {
        return $this->belongsTo(SisFiliacion::class, 'IdSiaSis', 'idSiasis')->withDefault();
    }

    public function asistente()
    {
        return $this->belongsTo(Empleado::class, 'IdAsistente', 'IdEmpleado')->withDefault();
    }

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion')->withDefault();
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'IdServicio', 'IdServicio')->withDefault();
    }

    public function servicioTriaje()
    {
        return $this->belongsTo(Servicio::class, 'IdServicioTriaje', 'IdServicio')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }

    public function triajeDiagnosticos()
    {
        return $this->hasMany(TriajeDiagnostico::class, 'IdTriaje', 'IdTriaje');
    }

    public function origenAtencion()
    {
        return $this->belongsTo(OrigenAtencion::class, 'IdOrigenAtencion', 'IdOrigenAtencion')->withDefault();
    }

    public function tipoGravedad()
    {
        return $this->belongsTo(Gravedad::class, 'IdTipoGravedad', 'IdTipoGravedad')->withDefault();
    }

    public function tipoSexo()
    {
        return $this->belongsTo(Sexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function tipoEdad()
    {
        return $this->belongsTo(Edad::class, 'IdTipoEdad', 'IdTipoEdad')->withDefault();
    }

    public function docIdentidad()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdDocIdentidad', 'IdDocIdentidad')->withDefault();
    }

    public function cama()
    {
        return $this->belongsTo(Cama::class, 'IdCama', 'IdCama')->withDefault();
    }

    public function causaEM()
    {
        return $this->belongsTo(CausaExternaMorbilidad::class, 'IdCausaExternaMorbilidad', 'IdCausaExternaMorbilidad')->withDefault();
    }

    public function getEdadTextAttribute()
    {
        $IdTipoEdad = $this->IdTipoEdad;
        $Edad = $this->Edad;

        if($IdTipoEdad == Edad::YEARS) {
            return "$Edad años";
        }else if($IdTipoEdad == Edad::MONTHS) {
            return "$Edad meses";
        }else if($IdTipoEdad == Edad::DAYS) {
            return "$Edad dias";
        }else if($IdTipoEdad == Edad::HOURS) {
            return "$Edad horas";
        }
        return null;
    }


    public function deletePreAdmision()
    {
        $this->triajeDiagnosticos()->delete();
        return $this->delete();
    }


    public function savePreAdmision($request)
    {
        $servicioTriaje = Servicio::find($request->IdServicioTriaje);
        $this->IdServicioTriaje = $request->IdServicioTriaje;
        $this->IdOrigenAtencion = $request->IdOrigenAtencion;
        $this->IdSiaSis = $request->IdSiaSis;
        // PACIENTE
        $this->IdDocIdentidad = $request->IdDocIdentidad;
        $this->NroDocumento = $request->NroDocumento;
        $this->ApellidoPaterno = $request->ApellidoPaterno;
        $this->ApellidoMaterno = $request->ApellidoMaterno;
        $this->Nombres = $request->Nombres;
        $this->IdTipoEdad = $request->IdTipoEdad;
        $this->IdTipoSexo = $request->IdTipoSexo;
        $this->Edad = $request->Edad;
        $this->FechaNacimiento = $request->FechaNacimiento;
        $this->Telefono = $request->Telefono;
        $this->Acompaniante = $request->Acompaniante;
        $this->AcompanianteParentesco = $request->AcompanianteParentesco;
        $this->IdTipoServicio = $servicioTriaje->IdTipoServicio;
        $this->save();
        return $this;
    }

    public function saveSignosVitales($request)
    {
        $this->Presion = $request->PresionSistolica.'/'.$request->PresionDiastolica;
        $this->Temp = $request->Temp;
        $this->Peso = $request->Peso;
        $this->Talla = $request->Talla;
        $this->Pulso = $request->Pulso;
        $this->Sato2 = $request->Sato2;
        $this->Fc = $request->Fc;
        $this->Fr = $request->Fr;
        $this->save();
        return $this;
    }

    public function saveTriaje($request)
    {
        $this->IdEmpleado = $request->IdEmpleado;
        $this->TipoAtencion = $request->TipoAtencion;
        $this->IdTipoGravedad = $request->IdTipoGravedad;
        $this->IdCausaExternaMorbilidad = $request->IdCausaExternaMorbilidad;
        $this->MotivoConsulta = $request->MotivoConsulta;

        if($this->TipoAtencion==Triaje::TA_ALTA_DIRECTA){
            $this->IdServicio = null;
        }else if($this->TipoAtencion==Triaje::TA_CONSULTA_RAPIDA){
            $this->IdServicio = $this->IdServicioTriaje;
        }else {
            $this->IdServicio = $request->IdServicio;
        }

        $this->IdCama = null;
        if($this->IdServicio && $this->servicio->EsObservacionEmergencia){
            $this->IdCama = $request->IdCama;
        }

        $this->save();
        $this->saveDiagnosticos($request->diagnosticos);
        return $this;
    }

    private function saveDiagnosticos($items)
    {
        $this->triajeDiagnosticos()->delete();

        $triajeDiagnosticos = collect($items)->map(function($row){
            return new TriajeDiagnostico([
                'IdDiagnostico' => $row['IdDiagnostico'],
                'IdSubclasificacionDx' => $row['IdSubclasificacionDx'],
            ]);
        });

        $this->triajeDiagnosticos()->saveMany($triajeDiagnosticos);
        $this->load('triajeDiagnosticos');
    }
}
