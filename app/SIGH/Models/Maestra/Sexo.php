<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class Sexo extends ModelSIGH {

    protected $table = 'TiposSexo';

    protected $primaryKey = 'IdTipoSexo';

    protected $fillable = [
        'Descripcion',
    ];

    protected $casts = [
        'IdTipoSexo' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSexo,
                'text'  => $item->Descripcion
            ];
        });
    }
}
