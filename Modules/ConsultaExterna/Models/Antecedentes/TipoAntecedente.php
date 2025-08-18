<?php

namespace Modules\ConsultaExterna\Models\Antecedentes;

use App\Models\ModelBase;

class TipoAntecedente extends ModelBase
{
    protected $table = 'TipoAntecedente';
    protected $primaryKey   = "IdTipoAntecedente";
    public $timestamps      = false;

    protected $fillable = [
        "Descripcion",
    ];

    public $casts = [];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoAntecedente,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
