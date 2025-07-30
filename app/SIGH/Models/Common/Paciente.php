<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\Services\ReniecService;
use App\SIGH\Models\Maestra\CentroPoblado;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\EstadoAtencion;
use App\SIGH\Models\Maestra\EstadoCivil;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\GradoInstruccion;
use App\SIGH\Models\Maestra\Idioma;
use App\SIGH\Models\Maestra\Ocupacion;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\Procedencia;
use App\SIGH\Models\Maestra\Sexo;
use App\SIGH\Models\Maestra\TipoNumeracionHistoria;
use Carbon\Carbon;
use Modules\ArchivoClinico\Models\MovimientoHistoria;
use Modules\Laboratorio\Models\v1\Examen;
use Modules\Laboratorio\Models\v1\Orden;
use Modules\Log\Models\AffiliationReniec;
use Modules\SISPRO\Models\Maestra\CondicionMaterna;

class Paciente extends ModelSIGH
{

    protected $table = 'SIGH.dbo.Pacientes';

    protected $primaryKey = 'IdPaciente';

    const COND_NUEVO = 1;
    const COND_REINGRESANTE = 2;
    const COND_CONTINUADOR = 3;
    // const COND_NUEVO = 'N';
    // const COND_REINGRESANTE = 'R';
    // const COND_CONTINUADOR = 'C';

    protected $fillable = [
        'ApellidoPaterno',
        'ApellidoMaterno',
        'PrimerNombre',
        'SegundoNombre',
        'TercerNombre',
        'FechaNacimiento',
        'NroDocumento',
        'Telefono',
        'DireccionDomicilio',
        'Autogenerado',
        'IdTipoSexo',
        'IdProcedencia',
        'IdGradoInstruccion',
        'IdEstadoCivil',
        'IdDocIdentidad',
        'IdTipoOcupacion',
        'IdCentroPobladoNacimiento',
        'IdCentroPobladoDomicilio',
        'NombreMadre',
        'NombrePadre',
        'NroHistoriaClinica',
        'IdTipoNumeracion',
        'IdCentroPobladoProcedencia',
        'Observacion',
        'IdPaisDomicilio',
        'IdPaisProcedencia',
        'IdPaisNacimiento',
        'IdDistritoProcedencia',
        'IdDistritoDomicilio',
        'IdDistritoNacimiento',
        'FichaFamiliar',
        'IdEtnia',
        'GrupoSanguineo',
        'FactorRh',
        'UsoWebReniec',
        'IdIdioma',
        'Email',
        'NroOrdenHijo',
        'Sector',
        'Sectorista',
        'EsGestante',

        'madreDocumento',
        'madreApellidoPaterno',
        'madreApellidoMaterno',
        'madrePrimerNombre',
        'madreSegundoNombre',
        'madreTipoDocumento',

        //new
        'padreDocumento',
        'padreApellidoPaterno',
        'padreApellidoMaterno',
        'padrePrimerNombre',
        'padreSegundoNombre',
        'padreTipoDocumento',

        // (new)
        'TieneAlergias',
        'Alergias',

        'Imagen',
        'Firma',
        //Gestante
        'IdCondicionMaterna',
        'FechaUltimaMenstruacion',
        'FechaProbableParto',
        'TieneTelefono',

    ];

    protected $casts = [
        'FechaNacimiento' => 'datetime',
        'madreTipoDocumento' => 'integer',

        'IdCentroPobladoDomicilio' => 'integer',
        'IdCentroPobladoNacimiento' => 'integer',
        'IdCentroPobladoProcedencia' => 'integer',
        'IdTipoSexo' => 'integer',
        'IdProcedencia' => 'integer',
        'IdGradoInstruccion' => 'integer',
        'IdEstadoCivil' => 'integer',
        'IdDocIdentidad' => 'integer',
        'IdTipoOcupacion' => 'integer',
        'IdCentroPobladoNacimiento' => 'integer',
        'IdCentroPobladoDomicilio' => 'integer',
        'IdTipoNumeracion' => 'integer',
        'IdCentroPobladoProcedencia' => 'integer',
        'IdPaisDomicilio' => 'integer',
        'IdPaisProcedencia' => 'integer',
        'IdPaisNacimiento' => 'integer',
        'IdDistritoProcedencia' => 'integer',
        'IdDistritoDomicilio' => 'integer',
        'IdDistritoNacimiento' => 'integer',
        'IdEtnia' => 'integer',
        'IdIdioma' => 'integer',

        'IdIdioma' => 'integer',

        'madreTipoDocumento' => 'integer',
        'padreTipoDocumento' => 'integer',
        'IdCondicionMaterna' => 'integer',
        'FechaUltimaMenstruacion' => 'date',
        'FechaProbableParto' => 'date',
        'TieneTelefono' => 'boolean'
    ];



    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'  => $item->IdPaciente,
                'text'   => $item->NombreCompleto,
            ];
        });
    }
    public function getNombreCompletoAttribute()
    {
        $apellidoPaterno    = $this->ApellidoPaterno ?? "";
        $apellidoMaterno    = $this->ApellidoMaterno ?? "";
        $primerNombre       = $this->PrimerNombre ?? "";
        $segundoNombre      = $this->SegundoNombre ?? "";
        $tercerNombre       = $this->TercerNombre ?? "";
        return trim("$apellidoPaterno $apellidoMaterno $primerNombre $segundoNombre $tercerNombre");
    }


    //calcular la condicion en el establecimiento
    public static function calCondEstab($IdPaciente, $Fecha = null, $IdAtencion = null)
    {
        if ($Fecha == null) {
            $Fecha = now();
        } else {
            if (!$Fecha instanceof Carbon) {
                $Fecha = Carbon::createFromFormat('Y-m-d H:i', $Fecha);
            }
        }

        // $ts = '2022-10-21 16:57:00';
        $ts = $Fecha->format('Y-m-d H:i') . ':00';

        $atencionesAnio = Atencion::query()
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('IdPaciente', $IdPaciente)
            ->whereNotNull('FechaEgreso')
            ->whereYear('FechaIngreso', $Fecha->format('Y'))
            ->whereRaw("convert(DATETIME, FechaIngreso + ' ' + HoraIngreso) <= {ts'$ts'}")
            ->when($IdAtencion, function ($q) use ($IdAtencion) {
                $q->where('IdAtencion', '<>', $IdAtencion);
            })
            ->count();

        if ($atencionesAnio > 0) {
            return self::COND_CONTINUADOR;
        }

        $atencionesAnioPasado = Atencion::query()
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('IdPaciente', $IdPaciente)
            ->whereNotNull('FechaEgreso')
            ->whereYear('FechaIngreso', '<', $Fecha->format('Y'))
            ->count();

        if ($atencionesAnioPasado > 0) {
            return self::COND_REINGRESANTE;
        } else {
            return self::COND_NUEVO;
        }
    }

    //calcular la condicion en el servicio
    public static function calCondServ($IdPaciente, $Fecha = null, $IdAtencion = null, $IdServicio)
    {
        if ($Fecha == null) {
            $Fecha = now();
        } else {
            if (!$Fecha instanceof Carbon) {
                $Fecha = Carbon::createFromFormat('Y-m-d H:i', $Fecha);
            }
        }

        // $condEstab = self::calCondEstab($IdPaciente, $Fecha, $IdAtencion);
        // if($condEstab == self::COND_NUEVO) {
        //     return self::COND_NUEVO;
        // }

        $servicio = Servicio::find($IdServicio);
        $IdEspecialidad = $servicio ? $servicio->IdEspecialidad : null;

        $ts = $Fecha->format('Y-m-d H:i') . ':00';

        $atencionesAnio = Atencion::query()
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('IdPaciente', $IdPaciente)
            ->whereNotNull('FechaEgreso')
            ->whereYear('FechaIngreso', $Fecha->format('Y'))
            ->whereRaw("convert(DATETIME, FechaIngreso + ' ' + HoraIngreso) <= {ts'$ts'}")
            ->when($IdAtencion, function ($q) use ($IdAtencion) {
                $q->where('IdAtencion', '<>', $IdAtencion);
            })
            ->whereHas('ServicioIngreso', function ($q) use ($IdEspecialidad) {
                $q->where('IdEspecialidad', $IdEspecialidad);
            })
            ->count();


        if ($atencionesAnio > 0) {
            return self::COND_CONTINUADOR;
        }

        $atencionesAnioPasado = Atencion::query()
            ->where('idEstadoAtencion', '<>', EstadoAtencion::ANULADO)
            ->where('IdPaciente', $IdPaciente)
            ->whereNotNull('FechaEgreso')
            ->whereYear('FechaIngreso', '<', $Fecha->format('Y'))
            ->whereHas('ServicioIngreso', function ($q) use ($IdEspecialidad) {
                $q->where('IdEspecialidad', $IdEspecialidad);
            })
            ->count();

        if ($atencionesAnioPasado > 0) {
            return self::COND_REINGRESANTE;
        } else {
            return self::COND_NUEVO;
        }
    }

    public static function fillFromReniec($data)
    {
        $model = new self();

        $ubigeoNacimiento = ltrim($data['cod_depa_naci'] . $data['cod_prov_naci'] . $data['cod_dist_naci'], '0');
        $distritoNacimiento = Distrito::where('IdReniec', $ubigeoNacimiento)->first();

        $ubigeoDomicilio = ltrim($data['cod_depa_domi'] . $data['cod_prov_domi'] . $data['cod_dist_domi'], '0');
        $distritoDomicilio = Distrito::where('IdReniec', $ubigeoDomicilio)->first();

        $model->IdDocIdentidad = DocIdentidad::DNI;
        $model->NroDocumento = $data['numero_dni'];
        $model->ApellidoPaterno = $data['apellido_paterno'];
        $model->ApellidoMaterno = $data['apellido_materno'];

        $nombres = ReniecService::decodeNombres($data['nombres']);

        $model->PrimerNombre = $nombres['primer_nombre'];
        $model->SegundoNombre = $nombres['segundo_nombre'];
        $model->TercerNombre = $nombres['tercer_nombre'];

        $model->FechaNacimiento = $data['fecha_naci'] ? Carbon::createFromFormat('d/m/Y', $data['fecha_naci']) : null;
        $model->IdTipoSexo = $data['sexo'];
        $model->DireccionDomicilio = $data['direccion'].' '.$data['numero_direccion'];
        $model->IdDistritoNacimiento = $distritoNacimiento ? $distritoNacimiento->IdDistrito : null;
        $model->IdDistritoDomicilio = $distritoDomicilio ? $distritoDomicilio->IdDistrito : null;
        $model->IdPaisDomicilio = Pais::PERU;
        $model->IdPaisNacimiento = Pais::PERU;
        $model->Imagen = $data['imagen'];
        $model->Firma = $data['firma'];
        $model->IdEstadoCivil = $data['estado_civil'] == '1' ? 2  : ($data['estado_civil'] == '2' ? 1 : null);

        $model->NombrePadre = $data['nombre_padre'];
        $model->NombreMadre = $data['nombre_madre'];

        // dd($model->toArray(), $data);
        return $model;
    }

    public static function fillFromMigrations($values){

        $datosPersonales = $values;
        $model = new self();

        $model->IdDocIdentidad = DocIdentidad::CARNET_EXT;
        $model->NroDocumento = $datosPersonales['NroDocumento'];
        $model->ApellidoPaterno = $datosPersonales['apepaterno'];
        $model->ApellidoMaterno = $datosPersonales['apematerno'];
        $nombres = ReniecService::decodeNombres($datosPersonales['nombres']);

        $model->PrimerNombre = $nombres['primer_nombre'];
        $model->SegundoNombre = $nombres['segundo_nombre'];
        $model->TercerNombre = $nombres['tercer_nombre'];

        return $model;
    }

    public static function fillAllFromReniec($values){

        $data = Paciente::fillFromReniec($values);
        $data['Nombres'] = $data->Nombres;
        $data['DepartamentoDom'] = $values['depa_domi'];
        $data['ProvinciaDom'] = $values['prov_domi'];
        $data['DistritoDom'] = $values['dist_domi'];
        $data['DepartamentoNac'] = $values['depa_naci'];
        $data['ProvinciaNac'] = $values['prov_naci'];
        $data['DistritoNac'] = $values['dist_naci'];
        $data['DepartamentoNac'] = $values['depa_naci'];
        $data['Lote'] = $values['lote'];
        $data['Urbanizacion'] = $values['urbanizacion'];
        $data['Etapa'] = $values['etapa'];
        $data['Manzana'] = $values['manzana'];
        $data['FechaExpedicion'] = $values['fecha_expedicion'];
        $data['DigitoVerificacion'] = $values['digito_verificacion'];
        $data['Sexo'] = $values['sexo'];
        $data['EstadoCivil'] = $values['estado_civil'];

        return $data;
    }

    public function getNumeroHistoriaAttribute()
    {
        return $this->NroDocumento;
    }

    public function setNumeroHistoriaAttribute($value)
    {
        $this->attributes['NroDocumento'] = $value;
    }

    public function getNumeroArchivoAttribute()
    {
        return $this->NroHistoriaClinica;
    }

    public function setNumeroArchivoAttribute($value)
    {
        $this->attributes['NroHistoriaClinica'] = $value;
    }

    public function getNombreMadreAttribute()
    {
        $nombre = trim(implode(" ", [
            $this->attributes['madreApellidoPaterno'],
            $this->attributes['madreApellidoMaterno'],
            $this->attributes['madrePrimerNombre'],
            $this->attributes['madreSegundoNombre'],
        ]));

        return $nombre ?? null;
    }

    public function getNombrePadreAttribute()
    {
        $nombre = trim(implode(" ", [
            $this->attributes['padreApellidoPaterno'],
            $this->attributes['padreApellidoMaterno'],
            $this->attributes['padrePrimerNombre'],
            $this->attributes['padreSegundoNombre'],
        ]));

        return $nombre ?? null;
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(" ", [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre,
            $this->TercerNombre,
        ]));
    }

    public function getNombresAttribute()
    {
        return trim(implode(" ", [
            $this->PrimerNombre,
            $this->SegundoNombre,
            $this->TercerNombre,
        ]));
    }


    public function getOtrosNombresAttribute()
    {
        $value = "";
        if ($segundoNombre = trim($this->SegundoNombre)) {
            $value .= "$segundoNombre";
        }
        if ($tercerNombre = trim($this->TercerNombre)) {
            $value .= " $tercerNombre";
        }
        return $value;
    }


    public function getSelectDescripcionAttribute()
    {
        return trim(implode(" - ", [
            $this->ApellidosNombres,
            'D:' . $this->NroDocumento,
            'H:' . $this->NroHistoriaClinica,
        ]));
    }

    public function getNroHistoriaAttribute()
    {
        return $this->NroHistoriaClinica;
    }

    public function setNroHistoriaAttribute($value)
    {
        $this->attributes['NroHistoriaClinica'] = $value;
    }

    public function getEdadTextAttribute()
    {
        $IdTipoEdad = $this->IdTipoEdad;
        $Edad = $this->Edad;

        if ($IdTipoEdad == Edad::YEARS) {
            return "$Edad años";
        } else if ($IdTipoEdad == Edad::MONTHS) {
            return "$Edad meses";
        } else if ($IdTipoEdad == Edad::DAYS) {
            return "$Edad dias";
        } else if ($IdTipoEdad == Edad::HOURS) {
            return "$Edad horas";
        }
        return null;
    }

    public function getEdadDescripcionAttribute()
    {
        $edad = Edad::find($this->IdTipoEdad);
        return $edad->Codigo . '-' . $edad->Descripcion;
    }


    public function getIdTipoEdadAttribute()
    {
        if (!$this->FechaNacimiento) return null;
        $years = $this->FechaNacimiento->diff(now())->format('%y');
        if ($years > 0) {
            return Edad::YEARS;
        } else {
            $months = $this->FechaNacimiento->diff(now())->format('%m');
            if ($months > 0) {
                return Edad::MONTHS;
            } else {
                $days = $this->FechaNacimiento->diff(now())->format('%d');
                if ($days > 0) {
                    return Edad::DAYS;
                } else {
                    return Edad::HOURS;
                }
            }
        }
    }

    public function getEdadAttribute()
    {
        if (!$this->FechaNacimiento) return null;

        $IdTipoEdad = $this->IdTipoEdad;

        if ($IdTipoEdad == Edad::YEARS) {
            return $this->FechaNacimiento->diff(now())->format('%y');
        } else if ($IdTipoEdad == Edad::MONTHS) {
            return $this->FechaNacimiento->diff(now())->format('%m');
        } else if ($IdTipoEdad == Edad::DAYS) {
            return $this->FechaNacimiento->diff(now())->format('%d');
        } else if ($IdTipoEdad == Edad::HOURS) {
            return $this->FechaNacimiento->diff(now())->format('%h');
        }

        return null;
    }
    public function getEdadYmdTextAttribute()
    {
        if (!$this->FechaNacimiento) return null;
        $diferencia = $this->FechaNacimiento->diff(now());
        return $diferencia->y.' años '.$diferencia->m.' meses '.$diferencia->d.' días';
    }

    public function makeAutogenerado()
    {
        return Autogenerado::make(
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre ?? "",
            $this->IdTipoSexo,
            $this->FechaNacimiento
        );
    }

    public function atenciones()
    {
        return $this->hasMany(Atencion::class, 'IdPaciente', 'IdPaciente');
    }

    public function episodios()
    {
        return $this->hasMany(Episodio::class, 'idPaciente', 'IdPaciente');
    }

    public function ultimoEpisodio()
    {
        return $this->hasOne(Episodio::class, 'idPaciente', 'IdPaciente')->latest('idEpisodio');
    }

    public function episodioDetalles()
    {
        return $this->hasMany(EpisodioDetalle::class, 'idPaciente', 'IdPaciente');
    }

    public function historia()
    {
        return $this->belongsTo(HistoriaClinica::class, 'NroHistoriaClinica', 'NroHistoriaClinica')->withDefault();
    }

    public function affiliationReniec()
    {
        return $this->belongsTo(AffiliationReniec::class, 'IdPaciente', 'patient_id')->withDefault();
    }

    public function tipoNumeracion()
    {
        return $this->belongsTo(TipoNumeracionHistoria::class, 'IdTipoNumeracion', 'IdTipoNumeracion')->withDefault();
    }

    public function docIdentidad()
    {
        return $this->belongsTo(DocIdentidad::class, 'IdDocIdentidad', 'IdDocIdentidad')->withDefault();
    }

    public function datosAdicionales()
    {
        return $this->hasOne(PacienteDatosAdd::class, 'idPaciente', 'IdPaciente')->withDefault();
    }

    /*public function representantes()
    {
        return $this->hasMany(PacienteRepresentante::class, 'IdPaciente', 'IdPaciente');
    }

    public function representanteActivo()
    {
        return $this->hasOne(PacienteRepresentante::class, 'IdPaciente', 'IdPaciente')
            ->where('Activo',true)
            ->withDefault();
    }*/

    public function vinculos()
    {
        return $this->hasMany(PacienteVinculo::class, 'IdPaciente', 'IdPaciente');
    }

    public function sunasaPacienteHistorico()
    {
        return $this->hasOne(SunasaPacienteHistorico::class, 'idPaciente', 'IdPaciente');
    }

    public function sunasa()
    {
        return $this->hasOne(SunasaPacienteHistorico::class, 'idPaciente', 'IdPaciente')->withDefault();
    }

    public function paisProcedencia()
    {
        return $this->belongsTo(Pais::class, 'IdPaisProcedencia', 'IdPais')->withDefault();
    }

    public function paisNacimiento()
    {
        return $this->belongsTo(Pais::class, 'IdPaisNacimiento', 'IdPais')->withDefault();
    }

    public function paisDomicilio()
    {
        return $this->belongsTo(Pais::class, 'IdPaisDomicilio', 'IdPais')->withDefault();
    }

    public function distritoProcedencia()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoProcedencia', 'IdDistrito')->withDefault();
    }

    public function distritoNacimiento()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoNacimiento', 'IdDistrito')->withDefault();
    }

    public function distritoDomicilio()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoDomicilio', 'IdDistrito')->withDefault();
    }

    public function centroPobladoProcedencia()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoProcedencia', 'IdCentroPoblado')->withDefault();
    }

    public function centroPobladoNacimiento()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoNacimiento', 'IdCentroPoblado')->withDefault();
    }

    public function centroPobladoDomicilio()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoDomicilio', 'IdCentroPoblado')->withDefault();
    }

    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'IdTipoSexo', 'IdTipoSexo')->withDefault();
    }

    public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'IdEtnia', 'codetni')->withDefault();
    }

    public function idioma()
    {
        return $this->belongsTo(Idioma::class, 'IdIdioma', 'IdIdioma')->withDefault();
    }

    public function estadoCivil()
    {
        return $this->belongsTo(EstadoCivil::class, 'IdEstadoCivil', 'IdEstadoCivil')->withDefault();
    }
    public function condicionMaterna()
    {
        return $this->belongsTo(CondicionMaterna::class, 'IdCondicionMaterna', 'IdCondicionMaterna')->withDefault();
    }

    public function ocupacion()
    {
        return $this->belongsTo(Ocupacion::class, 'IdTipoOcupacion', 'IdTipoOcupacion')->withDefault();
    }

    public function procedencia()
    {
        return $this->belongsTo(Procedencia::class, 'IdProcedencia', 'IdProcedencia')->withDefault();
    }

    public function gradoInstruccion()
    {
        return $this->belongsTo(GradoInstruccion::class, 'IdGradoInstruccion', 'IdGradoInstruccion')->withDefault();
    }

    public function examenesLab()
    {
        return $this->hasManyThrough(Examen::class, Orden::class, 'IdPaciente', 'IdOrdenLaboratorio', 'IdPaciente', 'IdOrdenLaboratorio');
    }

    public function ultimoMovimiento()
    {
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'IdPaciente')->latest('IdMovimiento');
    }

    public function lastAtencionGestante()
    {
        return $this->hasOne(Atencion::class, 'IdPaciente', 'IdPaciente')
            ->where('idCondicionMaterna', 1)
            ->where(function ($query) {
                $query->where('EdadGestacionalSemanas', '>', 0)
                    ->orWhere('EdadGestacionalDias', '>', 0);
            })
            ->whereHas('Cuenta', function ($query) {
                $query->whereNotIn('IdEstado', [5, 9]);
            })
            ->latest('FechaIngreso')->withDefault();
    }

    public function verificarRepetidos()
    {
        $otroPaciente = Paciente::where([
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            ['IdPaciente', '<>', $this->IdPaciente],
        ])->first();

        if ($otroPaciente) {
            return "Ya existe el Nro Historia Clínica: " . $otroPaciente->first()->NroHistoriaClinica;
        } else {
            $otroPaciente = Paciente::where([
                ['Autogenerado', $this->Autogenerado],
                ['IdPaciente', '<>', $this->IdPaciente],
            ])->first();

            if ($otroPaciente) {
                return 'El  Nro Historia del  Paciente: ' . $otroPaciente->IdPaciente . ' tiene el mismo Autogenerado (APat,AMat,Pnom,Snom,Nacim,Sexo)';
            }
        }
        return null;
    }

    public function getUbigeoDomicilioAttribute()
    {
        return implode(' - ', [
            $this->DistritoDomicilio->Nombre,
            $this->DistritoDomicilio->Provincia->Nombre,
            $this->DistritoDomicilio->Provincia->Departamento->Nombre,
        ]);
    }


    public static function calcularEdad($desdeFecha, $hastaFecha)
    {
        $years = $desdeFecha->diff($hastaFecha)->format('%y');
        if ($years > 0) {
            return [
                'Edad' => $years,
                'TipoEdad' => Edad::YEARS,
                'NombreEdad' => "Años"
            ];
        }

        $months = $desdeFecha->diff($hastaFecha)->format('%m');
        if ($months > 0) {
            return [
                'Edad' => $months,
                'TipoEdad' => Edad::MONTHS,
                'NombreEdad' => "Meses"
            ];
        }

        $days = $desdeFecha->diff($hastaFecha)->format('%d');
        if ($days > 0) {
            return [
                'Edad' => $days,
                'TipoEdad' => Edad::DAYS,
                'NombreEdad' => "Dias"
            ];
        }

        $hours = $desdeFecha->diff($hastaFecha)->format('%h');
        return [
            'Edad' => $hours,
            'TipoEdad' => Edad::HOURS,
            'NombreEdad' => "Horas"
        ];
    }

    public function getEdadGestacionalSemanasAttribute()
    {
        if (!$this->lastAtencionGestante->IdAtencion) return null;
        $fechaAtencion = $this->lastAtencionGestante->FechaIngreso;
        $semanas = $this->lastAtencionGestante->EdadGestacionalSemanas;
        $dias = $this->lastAtencionGestante->EdadGestacionalDias;
        $dias = $dias + ($semanas * 7);
        $diff = $fechaAtencion->diffInDays(now());
        $dias = $dias + $diff;
        return (int)floor($dias / 7);
    }

    public function getEdadGestacionalDiasAttribute()
    {
        if (!$this->lastAtencionGestante->IdAtencion) return null;
        $fechaAtencion = $this->lastAtencionGestante->FechaIngreso;
        $semanas = $this->lastAtencionGestante->EdadGestacionalSemanas;
        $dias = $this->lastAtencionGestante->EdadGestacionalDias;
        $dias = $dias + ($semanas * 7);
        $diff = $fechaAtencion->diffInDays(now());
        $dias = $dias + $diff;
        return $dias % 7;
    }

    public function ultimoResultadoLab($codigo)
    {
        $cond = function ($q)  use ($codigo) {
            $q->whereHas('Plantilla', function ($q) use ($codigo) {
                $q->where('CodigoInterno', $codigo);
            })
                //->whereNotNull('Resultado')
                ->whereRaw("LTRIM(RTRIM(Resultado)) != ''");
        };
        $examen = $this->examenesLab()
            ->whereHas('Pruebas', $cond)
            ->with(['Plantilla', 'Pruebas' => $cond])
            ->orderBy('FechaCreacion', 'DESC')->first();
        if (is_null($examen)) return null;
        $prueba = $examen->Pruebas->first();
        if (is_null($prueba)) return null;
        return $prueba;
        // return $prueba->Resultado ?? null;
    }

    public function getGrupoSanguineoCalcAttribute()
    {
        return optional($this->ultimoResultadoLab('86900'))->Resultado;
    }

    public function getFactorRhCalcAttribute()
    {
        return optional($this->ultimoResultadoLab('86901'))->Resultado;
    }

    public function getUltimoResultadoHemoglobinaAttribute()
    {
        return $this->ultimoResultadoLab('85018');
    }

    public function getEsPediatricoAttribute(){
        # de 29 dias hasta 14 años 11 meses 29 dias
        $fechaNacimiento = Carbon::parse($this->FechaNacimiento);
        $fechaInicio = $fechaNacimiento->copy()->addDays(29);
        $fechaFin = $fechaNacimiento->copy()->addYears(14)->addMonths(11)->addDays(29);
        $fechaActual = Carbon::now();
        return $fechaActual->greaterThanOrEqualTo($fechaInicio) && $fechaActual->lessThanOrEqualTo($fechaFin);
    }

    public function getEsAdultoAttribute(){
        # >= 15 años
        $fechaNacimiento = Carbon::parse($this->FechaNacimiento);
        $fechaFin = $fechaNacimiento->copy()->addYears(15);
        $fechaActual = Carbon::now();
        return $fechaActual->greaterThanOrEqualTo($fechaFin);
    }

    public function getEsAdultoEscalaAttribute(){
        # >= 18 años
        $fechaNacimiento = Carbon::parse($this->FechaNacimiento);
        $fechaFin = $fechaNacimiento->copy()->addYears(15);
        $fechaActual = Carbon::now();
        return $fechaActual->greaterThanOrEqualTo($fechaFin);
    }
    public function getEsPediatricoEscalaAttribute(){
        # Menor de 18 años (Pediátrico)
        $fechaNacimiento = Carbon::parse($this->FechaNacimiento);
        $fechaFin = $fechaNacimiento->copy()->addYears(15); // Fecha exacta en que cumple 18 años
        $fechaActual = Carbon::now(); // Fecha actual

        return $fechaActual->lessThan($fechaFin); // True si es menor de 18
    }
    public function getEdadEscalaTextoAttribute()
    {
        $fechaNacimiento = Carbon::parse($this->FechaNacimiento);
        $hoy = Carbon::now();

        $diff = $fechaNacimiento->diff($hoy);

        // Si tiene menos de 1 día (es decir, solo horas o minutos)
        if ($diff->days == 0) {
            if ($diff->h > 0) {
                return $diff->h . ' horas';
            } else {
                return $diff->i . ' minutos';
            }
        }

        // Si tiene menos de 30 días, mostramos sólo días
        if ($diff->y == 0 && $diff->m == 0 && $diff->days < 30) {
            return $diff->days . ' días';
        }

        // Si tiene menos de 1 año, mostramos meses y días
        if ($diff->y == 0) {
            $texto = $diff->m . ' meses';
            if ($diff->d > 0) {
                $texto .= ' y ' . $diff->d . ' días';
            }
            return $texto;
        }

        // Si tiene años, mostramos años y meses
        $texto = $diff->y . ' años';
        if ($diff->m > 0) {
            $texto .= ' y ' . $diff->m . ' meses';
        }
        return $texto;
    }

    public function getEdadEscalaAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->diffInYears(Carbon::now());
    }

    public function getEdadEnDiasAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->diffInDays(Carbon::now());
    }
    public function getEdadEnSemanasAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->diffInWeeks(Carbon::now());
    }
    public function getEdadEnMinutosAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->diffInMinutes(Carbon::now());
    }

    public function getEdadEnHorasAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->diffInHours(Carbon::now());
    }

    public function getEdadEnMesesAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->diffInMonths(Carbon::now());
    }

    public function getSexoEscalaAttribute() {
        // Compara el valor de IdTipoSexo
        return $this->IdTipoSexo == 1 ? 'Hombre' : 'Mujer';
    }


}
