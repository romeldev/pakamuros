<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;

class TipoFamiliar extends ModelBase
{
    protected $table = 'TiposFamiliares';
    protected $primaryKey   = "IdTipoFamiliar";
    public $timestamps      = false;

    protected $fillable = [
        "Descripcion",
    ];

    public $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoFamiliar,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
