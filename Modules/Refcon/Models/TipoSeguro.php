<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class TipoSeguro extends ModelBase {

    protected $table = 'RefTiposSeguro';

    protected $primaryKey = 'IdTipoSeguro';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'IdFinanciador',
    ];

    protected $casts = [
        'IdFinanciador' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSeguro,
                'text'  => $item->Descripcion,
                'IdFinanciador'  => $item->IdFinanciador,
            ];
        });
    }
}

