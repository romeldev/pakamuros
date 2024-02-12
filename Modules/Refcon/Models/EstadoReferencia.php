<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class EstadoReferencia extends ModelBase {

    protected $table = 'RefEstadosReferencia';

    protected $primaryKey = 'IdEstado';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Color',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstado,
                'text'  => $item->Descripcion,
            ];
        });
    }
}

