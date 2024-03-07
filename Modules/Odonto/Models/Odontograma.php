<?php

namespace Modules\Odonto\Models;

use App\Models\ModelBase;
use Modules\Odonto\Http\Resources\DefDienteResource;

class Odontograma extends ModelBase
{

    protected $table = "Odontogramas";
    public $timestamps = false;

    protected $fillable = [
        "activo",
        "user_id"
    ];

    protected $casts = [
        "activo" => "boolean",
        "user_id" => "integer"
    ];

    public function dientes()
    {
        return $this->hasMany(Diente::class);
    }

    // public function tratamientos()
    // {
    //     return $this->belongsToMany(TipoTratamiento::class, 'ce_odont_dientes_tratamientos', 'odontograma_id', 'tratamiento_id');
    // }

    public function getDefaultDientesAttribute()
    {
        $raw = $this->dientes()->with(['Raiz', 'Oclusal'])->get()->groupBy('cuadrante_text')->mapWithKeys(function ($item, $key) {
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
        $raw = $this->dientes()->with(['Raiz', 'Oclusal'])->get()->groupBy('cuadrante_text')->mapWithKeys(function ($item, $key) {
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
