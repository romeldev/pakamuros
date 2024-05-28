<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class TipoRegistro extends ModelBase {

    protected $table = 'RefTiposRegistro';

    protected $primaryKey = 'IdTipoRegistro';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];

    const SIHCE_EXTERNOS = 4;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoRegistro,
                'text'  => $item->Descripcion
            ];
        });
    }
}

