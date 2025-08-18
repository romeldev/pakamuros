<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;

class TipoAlergia extends ModelBase
{
    protected $table = 'TipoAlergia';
    protected $primaryKey   = "IdTipoAlergia";
    public $timestamps      = false;

    protected $fillable = [
        "Descripcion",
    ];

    public $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoAlergia,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
