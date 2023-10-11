<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;


class HisColegio extends ModelSIGH {
    protected $table = 'HIS_colegios';

    protected $primaryKey = 'cod_col';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'des_col',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->cod_col,
                'text'  => trim($item->des_col)
            ];
        });
    }
}
