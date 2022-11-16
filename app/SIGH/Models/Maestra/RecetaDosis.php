<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class RecetaDosis extends ModelSIGH {

    protected $table = 'RecetaDosis';

    protected $primaryKey = 'idDosis';

    protected $fillable = [
        'NumeroDosis',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->idDosis,
                'text'  => $item->NumeroDosis
            ];
        });
    }
}
