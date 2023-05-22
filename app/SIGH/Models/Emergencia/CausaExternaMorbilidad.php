<?php

namespace App\SIGH\Models\Emergencia;

use App\Models\ModelSIGH;

class CausaExternaMorbilidad extends ModelSIGH {

    protected $table = 'EmergenciaCausaExternaMorbilidad';

    protected $primaryKey = 'IdCausaExternaMorbilidad';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'MotivoSEM',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCausaExternaMorbilidad,
                'text'  => $item->IdCausaExternaMorbilidad.' = '.$item->Descripcion.' ('.$item->Codigo.')',
            ];
        });
    }
}
