<?php

namespace Modules\Enfermeria\Models;
use App\Models\ModelBase;

class TipoSolucion extends ModelBase
{
    protected $table = "EnfKardexTiposSolucion";
    protected $primaryKey = "IdTipoSolucion";
    public $timestamps = false;

    protected $fillable = [
        "Descripcion"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSolucion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
