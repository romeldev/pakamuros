<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class UnidadTiempo extends ModelBase {

    protected $table = 'RefUnidadesTiempo';

    protected $primaryKey = 'IdUnidadTiempo';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUnidadTiempo,
                'text'  => $item->Descripcion
            ];
        });
    }
}

