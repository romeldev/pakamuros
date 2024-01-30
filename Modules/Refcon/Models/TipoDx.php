<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class TipoDx extends ModelBase {

    protected $table = 'RefTiposDx';

    protected $primaryKey = 'IdTipoDx';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoDx,
                'text'  => $item->Codigo.' - '.$item->Descripcion
            ];
        });
    }
}

