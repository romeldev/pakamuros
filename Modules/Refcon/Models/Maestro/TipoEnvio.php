<?php

namespace Modules\Refcon\Models\Maestro;

class TipoEnvio extends _ModelMaestroRefcon {

    protected $table = 'RefTiposEnvio';

    protected $fillable = [
        'Descripcion',
    ];

    CONST REFERENCIA = 'R';
    
    CONST CONTRAREFERENCIA = 'C';

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Codigo.' - '.$item->Descripcion
            ];
        });
    }
}

