<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class TipoAtencion extends ModelBase {

    protected $table = 'RefTiposAtencion';

    protected $primaryKey = 'IdTipoAtencion';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoAtencion,
                'text'  => $item->Codigo.' - '.$item->Descripcion
            ];
        });
    }
}

