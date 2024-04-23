<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class CalificacionReferencia extends ModelBase {

    protected $table = 'RefCalificacionesReferencia';

    protected $primaryKey = 'IdCalificacionReferencia';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Codigo',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdCalificacionReferencia,
                'text'  => $item->Descripcion,
            ];
        });
    }
}

