<?php

namespace Modules\BancoSangre\Models;

use App\Models\Admision\CentroPoblado;
use App\Models\Admision\Distrito;
use App\Models\Admision\Pais;
use App\Models\Admision\TipoDocIdentidad;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use App\Models\Paciente;
use App\Models\TipoSexo;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Postulante extends Model
{

    protected $table = "bs_postulantes";
    protected $dateFormat = "d-m-Y H:i:s";

    protected $fillable = [
        "no_apto_perm",
        "lugar_trabajo",
        "Email",
        "ApellidoPaterno",
        "ApellidoMaterno",
        "PrimerNombre",
        "SegundoNombre",
        "TercerNombre",
        "FechaNacimiento",
        "NroDocumento",
        "Telefono",
        "DireccionDomicilio",
        "IdTipoSexo",
        "IdProcedencia",
        "IdGradoInstruccion",
        "IdEstadoCivil",
        "IdDocIdentidad",
        "IdTipoOcupacion",
        "IdCentroPobladoNacimiento",
        "IdCentroPobladoDomicilio",
        "IdCentroPobladoProcedencia",
        "IdPaisDomicilio",
        "IdPaisProcedencia",
        "IdPaisNacimiento",
        "IdDistritoProcedencia",
        "IdDistritoDomicilio",
        "IdDistritoNacimiento",
        "IdEtnia",
        "GrupoSanguineo",
        "FactorRh",
    ];

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }

    public function donaciones()
    {
        return $this->hasMany(Donante::class);
    }

    public function updatePaciente($newData)
    {
        $paciente = $this->paciente;
        if (isset($newData->idEstadoCivil)) {
            $paciente->IdEstadoCivil = $newData->idEstadoCivil;
        }
        if (isset($newData->idTipoOcupacion)) {
            $paciente->IdTipoOcupacion = $newData->idTipoOcupacion;
        }
        if (isset($newData->telefono)) {
            $paciente->Telefono = $newData->telefono;
        }
        if (isset($newData->email)) {
            $paciente->Email = $newData->email;
        }
        $paciente->save();
    }

    static function createOrGet($paciente): Postulante
    {
        $postulante = Postulante::where([['IdDocIdentidad', $paciente->IdDocIdentidad], ['NroDocumento', $paciente->NroDocumento]])->first();

        if (!$postulante) {
            $postulante = new self;
            $postulante->idPacienteGalanhos = $paciente->IdPaciente;
            $postulante->save();
        }

        if ($postulante->no_apto_perm) {
            throw new \Exception("Postulante no apto permanentemente", 1);
        }
        return $postulante;
    }

    //
    public function scopeLikeFullName($builder, $apellidos_nombres)
    {
        return $builder->whereRaw("upper(ApellidoPaterno + ' ' + ApellidoMaterno + ' '
        + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'')) like upper('%' +'" . $apellidos_nombres . "' + '%')");
    }

    public function getFullNameAttribute()
    {
        $full_name = $this->ApellidoPaterno;
        $full_name .= " " . $this->ApellidoMaterno;
        $full_name .= " " . rtrim(ltrim($this->PrimerNombre));
        $full_name .= " " . rtrim(ltrim($this->SegundoNombre));
        $full_name .= " " . rtrim(ltrim($this->TercerNombre));
        return rtrim(strtoupper($full_name));
    }

    public function getNamesAttribute()
    {
        $full_name = rtrim(ltrim($this->PrimerNombre));
        $full_name .= " " . rtrim(ltrim($this->SegundoNombre));
        $full_name .= " " . rtrim(ltrim($this->TercerNombre));
        return rtrim(strtoupper($full_name));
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
}
