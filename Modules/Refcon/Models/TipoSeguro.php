<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class TipoSeguro extends ModelBase {

    protected $table = 'RefTiposSeguro';

    protected $primaryKey = 'IdTipoSeguro';

    protected $keyType = 'string';

    public $timestamps = false;

    public $incrementing = false;

    protected $fillable = [
        'IdTipoSeguro',
        'Descripcion',
        'IdAseguradora',
    ];

    protected $casts = [
        'IdAseguradora' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSeguro,
                'text'  => $item->Descripcion,
                'IdAseguradora'  => $item->IdAseguradora,
            ];
        });
    }
}

