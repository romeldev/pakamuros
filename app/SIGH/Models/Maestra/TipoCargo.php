<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class TipoCargo extends ModelSIGH {

    protected $table = 'TiposCargo';

    protected $primaryKey = 'idTipoCargo';

    protected $fillable = [
        'Cargo',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoCargo,
                'text'  => $item->Cargo
            ];
        });
    }
}
