<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class TipoEnvio extends ModelBase {

    protected $table = 'RefTiposEnvio';

    protected $primaryKey = 'IdTipoEnvio';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    CONST REFERENCIA = 1;
    
    CONST CONTRAREFERENCIA = 2;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoEnvio,
                'text'  => $item->Codigo.' - '.$item->Descripcion
            ];
        });
    }
}

