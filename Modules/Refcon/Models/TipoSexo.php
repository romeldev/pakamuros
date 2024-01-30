<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class TipoSexo extends ModelBase {

    protected $table = 'RefTiposSexo';

    protected $primaryKey = 'IdTipoSexo';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSexo,
                'text'  => $item->Codigo.' - '.$item->Descripcion
            ];
        });
    }
}

