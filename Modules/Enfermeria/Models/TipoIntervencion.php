<?php

namespace Modules\Enfermeria\Models;
use App\Models\ModelBase;

class TipoIntervencion extends ModelBase
{
    protected $table = "EnfKardexTiposIntervenciones";
    protected $primaryKey = "IdTipoIntervencion";
    public $timestamps = false;

    protected $fillable = [
        "Descripcion"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoIntervencion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
