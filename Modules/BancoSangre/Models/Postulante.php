<?php

namespace Modules\BancoSangre\Models;

use App\Models\Admision\CentroPoblado;
use App\Models\Admision\Distrito;
use App\Models\Admision\Pais;
use App\Models\Admision\TipoDocIdentidad;
use App\Models\Admision\TipoEstadoCivil;
use App\Models\Admision\TipoOcupacion;
use App\Models\ModelBase;
use App\Models\Paciente;
use App\Models\TipoSexo;
use Carbon\Carbon;

class Postulante extends ModelBase
{

    protected $table = "bs_postulantes";
    const HOMBRE = 1;
    const MUJER = 2;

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
        "no_apto_perm" => 'boolean',
    ];

    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }

    public function solicitudNoAptaPermanente()
    {
        return $this->hasOne(Solicitud::class)->where('precalificacion_id', 4)->orderBy('fechaSolicitud', 'desc');
    }
    public function ultimaSolicitudApta()
    {
        return $this->hasOne(Solicitud::class)->where('precalificacion_id', 2)->orderBy('fechaSolicitud', 'desc');
    }

    public function ultimaSolicitud()
    {
        return $this->hasOne(Solicitud::class)->orderBy('fechaSolicitud', 'desc');
    }

    public function historico()
    {
        return $this->solicitudes()->limit(5)->orderBy('fechaSolicitud', 'desc');
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }

    public function donaciones()
    {
        return $this->hasMany(Donante::class);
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

    //
    public function scopeLikeFullName($builder, $apellidos_nombres)
    {
        return $builder->whereRaw("upper(ApellidoPaterno + ' ' + ApellidoMaterno + ' '
        + COALESCE(PrimerNombre,'')+ ' '
         + COALESCE(SegundoNombre,'')+ ' ' + COALESCE(TercerNombre,'')) like upper('%' +'" . $apellidos_nombres . "' + '%')");
    }

    public function getFullNameAttribute()
    {
        return strtoupper(implode(" ", [$this->ApellidoPaterno, $this->ApellidoMaterno, trim($this->Nombres)]));
    }

    public function getNamesAttribute()
    {
        $full_name = rtrim(ltrim($this->Nombres));
        return rtrim(strtoupper($full_name));
    }

    public function getEdadAttribute()
    {
        return Carbon::parse($this->FechaNacimiento)->age;
    }

    public function getDiasHabilitacionAttribute()
    {
        return $this->IdTipoSexo == self::HOMBRE ? 90 : 120;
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

    public function updatePaciente(array $newData)
    {
        $this->update($newData);
        $this->save();
    }

    static function createOrGet(array $data): Postulante
    {
        $postulante = Postulante::where([['IdDocIdentidad', $data['IdDocIdentidad']], ['NroDocumento', $data['NroDocumento']]])->first();

        if (!$postulante) {
            $postulante = self::create($data);
            $postulante->save();
        }

        if ($postulante->no_apto_perm) {
            throw new \Exception("Postulante no apto permanentemente", 1);
        }
        return $postulante;
    }

    public function storeOrUpdate(array $data): Postulante
    {
        $option = needle($data);
        $this->no_apto_perm = $option->NoAptoPerm ?? false;
        $this->lugar_trabajo = $option->LugarTrabajo;
        $this->Email = $option->Email;
        $this->ApellidoPaterno = $option->ApellidoPaterno;
        $this->ApellidoMaterno = $option->ApellidoMaterno;
        $this->Nombres = $option->Nombres;
        $this->FechaNacimiento = $option->FechaNacimiento;
        $this->NroDocumento = $option->NroDocumento;
        $this->Telefono = $option->Telefono;
        $this->IdTipoSexo = $option->IdTipoSexo;
        $this->IdEstadoCivil = $option->IdEstadoCivil;
        $this->IdDocIdentidad = $option->IdDocIdentidad;
        $this->IdTipoOcupacion = $option->IdTipoOcupacion;
        $this->IdPaisDomicilio = $option->IdPaisDomicilio ?? 166;
        $this->IdDepartamentoDomicilio = $option->IdDepartamentoDomicilio;
        $this->IdProvinciaDomicilio = $option->IdProvinciaDomicilio;
        $this->IdDistritoDomicilio = $option->IdDistritoDomicilio;
        $this->IdCentroPobladoDomicilio = $option->IdCentroPobladoDomicilio;
        $this->DireccionDomicilio = $option->DireccionDomicilio;
        $this->IdEtnia = $option->IdEtnia;
        $this->save();

        $viajes = collect($option->Viajes);
        $viajes = $viajes->where('id', '=', null);
        $viajes = $viajes->map(function ($viaje) {
            $viaje = needle($viaje);
            return new Viaje([
                'lugar'             => $viaje->Lugar,
                'valorPermanencia'  => $viaje->ValorPermanencia,
                'permanencia_id'    => $viaje->PermanenciaId,
                'fechaViaje'        => $viaje->FechaViaje,
                'postulante_id'     => $this->id
            ]);
        });

        $this->viajes()->saveMany($viajes);

        return $this;
    }
}
