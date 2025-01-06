<?php

namespace App\Models;

use App\Models\Admision\CentroPoblado;
use App\Models\Admision\Distrito;
use App\Models\Admision\Pais;
use App\Models\Admision\TipoDocIdentidad;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use Carbon\Carbon;
use Modules\ArchivoClinico\Models\MovimientoHistoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Models\v1\Orden;

class Paciente extends Model
{
    const nElementosPagina = 10;
    const adulto = 17;
    const niño = 0;

    public $timestamps = false;
    protected $table = 'SIGH.dbo.Pacientes';
    protected $primaryKey = 'IdPaciente';
    protected $connection = 'sqlsrv_sigh';


    protected $casts = [
        'IdEstadoCivil'     => 'integer',
        'IdTipoNumeracion'  => 'integer',
        'IdPaisNacimiento'  => 'integer',
        'IdPaisProcedencia' => 'integer',
        'IdTipoOcupacion'   => 'integer',
        'IdTipoSexo'        => 'integer',
        'NroHistoriaClinica' => 'integer',
        'FechaNacimiento'   => 'datetime:d-m-Y',
        'IdDocIdentidad' => 'integer',
    ];


    public function scopeLikeFullName($builder, $apellidos_nombres)
    {
        $query = "RTRIM(UPPER(CONCAT(ApellidoPaterno, ' ', ApellidoMaterno, ' ', COALESCE(PrimerNombre,''), ' ', COALESCE(SegundoNombre,''), ' ', COALESCE(TercerNombre,'')))) like upper('%$apellidos_nombres%')";
        return $builder->whereRaw($query);
    }

    public function getFullNameAttribute()
    {
        return trim(implode(' ', [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre,
            $this->TercerNombre
        ]));
    }

    public function getApellidosNombresAttribute()
    {
        return trim(implode(' ', [
            $this->ApellidoPaterno,
            $this->ApellidoMaterno,
            $this->PrimerNombre,
            $this->SegundoNombre,
            $this->TercerNombre
        ]));
    }

    public function getNamesAttribute()
    {
        return trim(implode(' ', [
            $this->PrimerNombre,
            $this->SegundoNombre,
            $this->TercerNombre
        ]));
    }

    public function getEtapaVidaAttribute()
    {
        $edad = $this->Edad;
        if ($edad->IdTipoEdad == 1) {
            if ($edad->Edad >= 60) {
                return 'ADULTO MAYOR';
            } else {
                return 'ADULTO';
            }
        } else if ($edad->IdTipoEdad == 2) {
            if ($edad->Edad >= 12) {
                return 'ADOLESCENTE';
            } else {
                return 'NIÑO';
            }
        } else {
            return 'NEONATO';
        }
    }

    public function getEtapaVidaLaboratorioAttribute()
    {
        $edadInYears = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->y;
        if ($edadInYears >= self::adulto) {
            return 'adulto';
        } else if ($edadInYears >= self::niño) {
            return 'niño';
        } else {
            return 'neonato';
        }
    }


    public function getEdadTextAttribute()
    {
        $edad = $this->Edad;
        return $edad->Edad . ' ' . needle($this->edad)->TipoEdad;
    }

    public function getEdadAttribute()
    {
        $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->y;
        $tipo_edad = 1;
        $descripcion = 'AÑOS';
        if ($age == 0) {
            $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->m;
            $tipo_edad = 2;
            $descripcion = 'MESES';
        }
        if ($age == 0) {
            $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->d;
            $tipo_edad = 3;
            $descripcion = 'DIAS';
        }
        if ($age == 0) {
            $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->h;
            $tipo_edad = 4;
            $descripcion = 'HORAS';
        }
        return (object)['Edad' => $age, 'IdTipoEdad' => $tipo_edad, 'TipoEdad' => $descripcion];
    }

    public function getTipoEdadttribute()
    {
        $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->y;
        if ($age == 0) {
            $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->m;
        }
        if ($age == 0) {
            $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->d;
        }
        if ($age == 0) {
            $age = Carbon::parse($this->FechaNacimiento)->diff(Carbon::now())->h;
        }
        return $age;
    }

    public function TipoDocIdentidad()
    {
        return $this->belongsTo(TipoDocIdentidad::class, 'IdDocIdentidad');
    }

    public function DocIdentidad()
    {
        return $this->belongsTo(TipoDocIdentidad::class, 'IdDocIdentidad');
    }

    public function TipoOcupacion()
    {
        return $this->belongsTo(TipoOcupacion::class, 'IdTipoOcupacion');
    }

    public function PaisProcedencia()
    {
        return $this->belongsTo(Pais::class, 'IdPaisProcedencia');
    }

    public function DistritoProcedencia()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoProcedencia');
    }

    public function DistritoDomicilio()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoDomicilio');
    }

    public function DistritoNacimiento()
    {
        return $this->belongsTo(Distrito::class, 'IdDistritoNacimiento');
    }

    public function PaisNacimiento()
    {
        return $this->belongsTo(Pais::class, 'IdPaisNacimiento');
    }

    public function TipoSexo()
    {
        return $this->belongsTo(TipoSexo::class, 'IdTipoSexo');
    }

    public function TipoEstadoCivil()
    {
        return $this->belongsTo(TipoEstadoCivil::class, 'IdEstadoCivil');
    }

    public function CentroPobladoNacimiento()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoNacimiento');
    }

    public function CentroPobladoProcedencia()
    {
        return $this->belongsTo(CentroPoblado::class, 'IdCentroPobladoProcedencia');
    }

    public function atenciones()
    {
        return $this->hasMany(Atencion::class, 'IdPaciente');
    }

    public static function parametros($id)
    {
        if ($id != 0) {
            $calEdad = "FLOOR((CAST (GetDate() AS INTEGER) - CAST(FechaNacimiento AS INTEGER)) / 365.25)";
            $paciente = Paciente::select(
                'Pacientes.IdPaciente as id',
                DB::raw("case IdTipoSexo when 1 then 'hombre' else 'mujer' END AS sexo"),
                'FechaNacimiento as fechNac',
                DB::raw("$calEdad AS edad"),
                DB::raw("case when ($calEdad) > " . self::adulto . " then 'adulto' when ($calEdad) > " . self::niño . " then 'niño' Else 'neonato' END AS categoria"),
                DB::raw("ApellidoPaterno + ' ' + ApellidoMaterno + ' ' + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'') AS nombre")
            )->join(DB::Raw("SISJAEN.dbo.OrdenesLaboratorio as ol"), "Pacientes.IdPaciente", "=", DB::Raw("oL.IdPaciente"))
                ->where('ol.IdOrdenLaboratorio', $id)->first();

            if ($paciente == NULL) {
                $temp = Orden::select('Sexo', 'ApellidosNombres')->where('IdOrdenLaboratorio', $id)->firstOrFail();
                $paciente = ['id' => 0, 'sexo' => $temp->Sexo, 'edad' => 0, 'fechNac' => 0, 'categoria' => 'INDEFINIDO', 'nombre' => $temp->ApellidosNombres];
            }
        }
        return $paciente;
    }

    public function ultimoMovimiento()
    {
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'IdPaciente')->latest('IdMovimiento');
    }
}
