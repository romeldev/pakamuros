<?php

namespace Modules\ConsultaExterna\Models\Odonto;

use Illuminate\Database\Eloquent\Model;
use Modules\ConsultaExterna\Http\Resources\Odonto\DefDienteResource;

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
            if (str_contains($key, 'der')) {
                $item = $item->sortByDesc('posicion');
            }
            $dientes = [$key => DefDienteResource::collection($item)];
            return $dientes;
        });
        //return $raw;
        return [
            'sup' => $raw['sup_der']->merge($raw['sup_izq']),
            'inf' => $raw['inf_der']->merge($raw['inf_izq']),
            'sup_infante' => $raw['sup_der_infante']->merge($raw['sup_izq_infante']),
            'inf_infante' => $raw['inf_der_infante']->merge($raw['inf_izq_infante']),
        ];
    }

    public function getOriginalDientesAttribute()
    {
        $raw = $this->dientes()->with(['tipoRaiz', 'tipoOclusal'])->get()->groupBy('cuadrante_text')->mapWithKeys(function ($item, $key) {
            if (str_contains($key, 'der')) {
                $item = $item->sortByDesc('posicion');
            }
            $dientes = [$key => $item];
            return $dientes;
        });
        //return $raw;
        return [
            'sup' => $raw['sup_der']->merge($raw['sup_izq']),
            'inf' => $raw['inf_der']->merge($raw['inf_izq']),
            'sup_infante' => $raw['sup_der_infante']->merge($raw['sup_izq_infante']),
            'inf_infante' => $raw['inf_der_infante']->merge($raw['inf_izq_infante']),
        ];
    }
}
