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
        $raw = $this->dientes()->with(['tipoRaiz', 'tipoOclusal'])->get()->groupBy('cuadrante_text')->mapWithKeys(function ($item, $key) {
            if (str_contains($key, 'izq')) {
                $item = $item->sortByDesc('posicion');
            }
            $dientes = [$key => DienteResource::collection($item)];
            return $dientes;
        });
        return [
            'sup' => $raw['sup_izq']->merge($raw['sup_der']),
            'inf' => $raw['inf_izq']->merge($raw['inf_der']),
            'sup_infante' => $raw['sup_izq_infante']->merge($raw['sup_der_infante']),
            'inf_infante' => $raw['inf_izq_infante']->merge($raw['inf_der_infante']),
        ];
    }
}
