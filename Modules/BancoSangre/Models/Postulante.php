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
        "Nombres",
        "FechaNacimiento",
        "NroDocumento",
        "Telefono",
        "IdTipoSexo",
        "IdEstadoCivil",
        "IdDocIdentidad",
        "IdTipoOcupacion",
        "IdPaisDomicilio",
        "IdDepartamentoDomicilio",
        "IdProvinciaDomicilio",
        "IdDistritoDomicilio",
        "IdCentroPobladoDomicilio",
        "DireccionDomicilio",
        "IdEtnia",
        "gruposanguineo_id",
        "FactorRh",
    ];

    protected $casts = [
        "IdTipoSexo" => 'integer',
        "IdEstadoCivil" => 'integer',
        "IdDocIdentidad" => 'integer',
        "IdTipoOcupacion" => 'integer',
        "IdCentroPobladoDomicilio" => 'integer',
        "IdPaisDomicilio" => 'integer',
        "IdDepartamentoDomicilio" => 'integer',
        "IdProvinciaDomicilio" => 'integer',
        "IdDistritoDomicilio" => 'integer',
        "IdEtnia" => 'integer',
        "gruposanguineo_id" => 'integer',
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

    public function updatePaciente(array $newData)
    {
        $this->update($newData);
        $this->save();
    }

    static function createOrGet(array $paciente): Postulante
    {
        $postulante = Postulante::where([['IdDocIdentidad', $paciente['IdDocIdentidad']], ['NroDocumento', $paciente['NroDocumento']]])->first();

        if (!$postulante) {
            $postulante = self::create($paciente);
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
        $full_name .= " " . rtrim(ltrim($this->Nombres));
        return rtrim(strtoupper($full_name));
    }

    public function getNamesAttribute()
    {
        $full_name = rtrim(ltrim($this->Nombres));
        return rtrim(strtoupper($full_name));
    }

    public function getEdadAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->diffInYears(Carbon::now());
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
