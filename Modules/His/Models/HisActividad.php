<?php

namespace Modules\His\Models;

use App\Models\ModelSIGH;

class HisActividad extends ModelSIGH
{
    protected $table = 'VActividades';
    //protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "Tabla",
        "IdTipoActividad",
        "Codigo",
        "Descripcion",
    ];

    public $casts = [
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion,
                'IdTipoActividad' => $item->IdTipoActividad
            ];
        });
    }

    public function tipoActividad()
    {
        return $this->belongsTo(HisTipoActividad::class, 'IdTipoActividad', 'Id');
    }

}
