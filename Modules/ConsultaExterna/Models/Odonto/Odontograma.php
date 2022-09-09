<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;
use Modules\ConsultaExterna\Http\Resources\Odonto\DienteResource;

class Odontograma extends Model
{

    protected $table = "ce_odontogramas";
    public $timestamps = false;

    protected $fillable = [
        "activo",
        "user_id"
    ];

    protected $casts = [
        "activo" => "boolean",
        "user_id" => "integer"
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dientes()
    {
        return $this->hasMany(Diente::class);
    }

    public function tratamientos()
    {
        return $this->belongsToMany(TipoTratamiento::class, 'ce_odont_dientes_tratamientos', 'odontograma_id', 'tratamiento_id');
    }

    public function getDefaultDientesAttribute()
    {
        return $this->dientes()->with(['tipoRaiz', 'tipoOclusal'])->get()->groupBy('cuadrante')->mapWithKeys(function ($cuadrante, $key) {
            return [$key => $cuadrante->map(function ($diente) {
                return new DienteResource($diente);
            })];
        });
    }
}
