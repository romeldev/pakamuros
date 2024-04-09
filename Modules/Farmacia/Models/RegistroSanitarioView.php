<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;
use Illuminate\Support\Facades\DB;

class RegistroSanitarioView extends ModelSIGH
{
    use Compoships;
    protected $primaryKey   = null;
    protected $table = 'RegistrosSanitariosView';

    protected $casts = [
        'IdProducto' => 'integer',
        'RegistroSanitario' => 'string',
        'Lote' => 'string',
        'FechaVencimiento' => 'date:Y-m-d',
        'IdTipoSalidaBienInsumo' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('tipoReceta')->get()->transform(function ($item) {
            return [
                'value' => $item->idTipoReceta,
                'text'  => $item->tipoReceta
            ];
        });
    }

    public function scopeWhereLote($query, $lote)
    {
        return $query->where(DB::raw("RTRIM(Lote)"), trim($lote));
    }

    public function getRegistroSanitarioAttribute($value)
    {
        return trim($value);
    }
}
