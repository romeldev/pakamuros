<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class OrdenDx extends ModelSIGH {

    protected $table = 'OrdenDiagnosticos';

    protected $primaryKey = 'IdOrdenDx';

    protected $fillable = [
        'IdOrdenDx',
        'Codigo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdOrdenDx,
                'text'  => $item->Descripcion,
                'text2'  => $item->Codigo.' = '.$item->Descripcion,
            ];
        });
    }
}
