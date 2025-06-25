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
        "Codigo",
        "CodigoHis",
        "Descripcion",
    ];

    public $casts = [
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->CodigoHis,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public function actividadHis()
    {
        return $this->hasOne(ActividadHis::class, 'Codigo', 'CodigoHis');
    }

}
