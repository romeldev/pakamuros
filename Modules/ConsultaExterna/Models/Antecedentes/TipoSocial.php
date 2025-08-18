<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;

class TipoSocial extends ModelBase
{
    protected $table = 'TipoSocial';
    protected $primaryKey   = "IdTipoSocial";
    public $timestamps      = false;

    protected $fillable = [
        "Descripcion",
    ];

    public $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSocial,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
