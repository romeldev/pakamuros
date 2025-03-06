<?php

namespace Modules\Refcon\Models\Maestro;

class TipoAtencion extends _ModelMaestroRefcon {

    protected $table = 'RefTiposAtencion';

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

