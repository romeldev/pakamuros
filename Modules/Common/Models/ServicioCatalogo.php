<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;


class ServicioCatalogo extends ModelSIGH
{
    protected $table = 'ServicioCatalogo';
    protected $primaryKey = 'IdServicioCatalogo';
    protected $fillable = [
        'Denominacion',
        'CodigoSuSalud'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicioCatalogo,
                // 'text'  => $item->Denominacion,
                'text'  => $item->CodigoSuSalud . ' - ' . $item->Denominacion,
                'CodigoSuSalud'=> $item->CodigoSuSalud,

            ];
        });
    }
}
