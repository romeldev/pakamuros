<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class Idioma extends ModelSIGH {

    protected $table = 'TiposIdiomas';

    protected $primaryKey = 'IdIdioma';

    protected $fillable = [
        'Codigo',
        'Lengua',
    ];

    protected $casts = [
        'IdIdioma' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdIdioma,
                'text'  => trim($item->Lengua)
            ];
        });
    }
}
