<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class EstadoValorizacion extends ModelSIGH {

    protected $table = 'FactEstadosValorizacion';

    protected $primaryKey = 'IdEstado';

    const REGISTRADO = 1;
    const PEDIENTE = 2;
    const PAGADO = 3;
    const OBSERVADO = 4;

    protected $fillable = [
        'Descripcion',
        'Color',
    ];

    protected $casts = [
        'Descripcion' => 'string',
        'Color' => 'string',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'     => $item->IdEstado,
                'text'      => $item->Descripcion,
                'Color'    => $item->Color
            ];
        });
    }
}
