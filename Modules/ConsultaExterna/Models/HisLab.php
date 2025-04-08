<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelSIGH;

class HisLab extends ModelSIGH
{
    protected $table = 'HisLab';
    protected $primaryKey   = "Id";
    public $timestamps      = false;

    protected $fillable = [
        "Codigo",
        "Valor",
        "Descripcion",
        "Estado"
    ];

    CONST LAB_COD_NUMERIC = 999999;

    public $casts = [
        'Codigo' => 'integer',
        'Id' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Id,
                'text'  => '['.$item->Valor.'] '.$item->Descripcion,
                'data' => $item,
            ];
        });
    } 

}
