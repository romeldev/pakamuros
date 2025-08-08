<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Carbon\Carbon;

class EstadoHojaDevolucion extends ModelSIGH
{
    protected $table        = "FarmEstadosHojaDevoluciones";
    protected $primaryKey   = 'IdEstadoDevolucion';
    public const PENDIENTE = 1;
    public const APROBADA = 2;
    public const RECHAZADA = 3;
    public const COMPLETADA = 4;
    public const ANULADA = 5;

    protected $fillable = [
        'Descripcion',
        'Color',
        'Activo',
    ];

    protected $casts = [
        'Color' => 'string',
        'Activo' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstadoDevolucion,
                'color' => $item->Color,
                'text'  => $item->Descripcion
            ];
        });
    }
}
