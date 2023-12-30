<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\CentroPoblado;
use App\SIGH\Models\Maestra\Distrito;
use App\SIGH\Models\Maestra\DocIdentidad;
use App\SIGH\Models\Maestra\Edad;
use App\SIGH\Models\Maestra\EstadoCivil;
use App\SIGH\Models\Maestra\Etnia;
use App\SIGH\Models\Maestra\GradoInstruccion;
use App\SIGH\Models\Maestra\Idioma;
use App\SIGH\Models\Maestra\Ocupacion;
use App\SIGH\Models\Maestra\Pais;
use App\SIGH\Models\Maestra\Procedencia;
use App\SIGH\Models\Maestra\Sexo;
use App\SIGH\Models\Maestra\TipoNumeracionHistoria;

class Paciente extends ModelSIGH {

    protected $table = 'SIGH.dbo.Pacientes';

    protected $primaryKey = 'IdPaciente';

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
    ];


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

        return $nombre?? null;
    }

    public function getNombrePadreAttribute()
    {
        $nombre = trim(implode(" ", [
            $this->attributes['padreApellidoPaterno'],
            $this->attributes['padreApellidoMaterno'],
            $this->attributes['padrePrimerNombre'],
            $this->attributes['padreSegundoNombre'],
        ]));

        return $nombre?? null;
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


    public function getOtrosNombresAttribute()
    {
        $value = "";
        if($segundoNombre = trim($this->SegundoNombre)){
            $value .= "$segundoNombre";
        }
        if($tercerNombre = trim($this->TercerNombre)){
            $value .= " $tercerNombre";
        }
        return $value;
    }


    public function getSelectDescripcionAttribute()
    {
        return trim(implode(" - ", [
            $this->ApellidosNombres,
            'D:'.$this->NroDocumento,
            'H:'.$this->NroHistoriaClinica,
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

    public function getIdTipoEdadAttribute()
    {
        if(!$this->FechaNacimiento) return null;
        $years = $this->FechaNacimiento->diff(now())->format('%y');
        if($years > 0){
            return Edad::YEARS;
        }else{
            $months = $this->FechaNacimiento->diff(now())->format('%m');
            if($months > 0) {
                return Edad::MONTHS;
            }else {
                $days = $this->FechaNacimiento->diff(now())->format('%d');
                if($days > 0) {
                    return Edad::DAYS;
                }else {
                    return Edad::HOURS;
                }
            }
        }
    }

    public function getEdadAttribute()
    {
        if(!$this->FechaNacimiento) return null;

        $IdTipoEdad = $this->IdTipoEdad;

        if($IdTipoEdad == Edad::YEARS) {
            return $this->FechaNacimiento->diff(now())->format('%y');
        }else if($IdTipoEdad == Edad::MONTHS) {
            return $this->FechaNacimiento->diff(now())->format('%m');
        }else if($IdTipoEdad == Edad::DAYS) {
            return $this->FechaNacimiento->diff(now())->format('%d');
        }else if($IdTipoEdad == Edad::HOURS) {
            return $this->FechaNacimiento->diff(now())->format('%h');
        }

        return null;
    }

    public function makeAutogenerado()
    {
        return Autogenerado::make(
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre?? "",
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

    public function sunasaPacienteHistorico() {
        return $this->hasOne(SunasaPacienteHistorico::class, 'idPaciente', 'IdPaciente');
    }

    public function sunasa() {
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

    public function verificarRepetidos()
    {
        $otroPaciente = Paciente::where([
            'NroHistoriaClinica' => $this->NroHistoriaClinica,
            'IdTipoNumeracion' => $this->IdTipoNumeracion,
            ['IdPaciente', '<>', $this->IdPaciente],
        ])->first();

        if($otroPaciente){
            return "Ya existe el Nro Historia Clínica: ".$otroPaciente->first()->NroHistoriaClinica;
        }else{
            $otroPaciente = Paciente::where([
                ['Autogenerado', $this->Autogenerado],
                ['IdPaciente', '<>', $this->IdPaciente],
            ])->first();

            if($otroPaciente){
                return 'El  Nro Historia del  Paciente: '.$otroPaciente->IdPaciente.' tiene el mismo Autogenerado (APat,AMat,Pnom,Snom,Nacim,Sexo)';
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
        if($years > 0){
            return [
                'Edad' => $years,
                'TipoEdad' => Edad::YEARS,
                'NombreEdad' => "Años"
            ];
        }

        $months = $desdeFecha->diff($hastaFecha)->format('%m');
        if($months > 0) {
            return [
                'Edad' => $months,
                'TipoEdad' => Edad::MONTHS,
                'NombreEdad' => "Meses"
            ];
        }

        $days = $desdeFecha->diff($hastaFecha)->format('%d');
        if($days > 0) {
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
}
