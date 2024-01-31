<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class Servicio extends ModelSISPRO
{
    protected $table = 'm_servicios';

    protected $primaryKey =  'IdServicio';

    protected $keyType = 'string';

    protected $fillable = [
        'Descripcion',
        'Hospitalaria',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->IdServicio.' - '.$item->Descripcion,
            ];
        });
    }
}
