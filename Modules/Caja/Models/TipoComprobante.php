<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use Modules\Common\Models\Parametro;

class TipoComprobante extends ModelSIGH
{
    protected $table        = "CajaTiposComprobante";
    public $incrementing    = false;
    protected $primaryKey   = 'IdTipoComprobante';

    protected $casts = [
        'IdTipoComprobante' => 'integer',
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion')
            ->get()->transform(function ($row) {
                return [
                    'value' => $row->IdTipoComprobante,
                    'text' => $row->Descripcion
                ];
            });
    }

    public function scopeUseInFarm($query)
    {
        $value = Parametro::firstWhere('IdParametro', 226)->ValorTexto;
        return $query->where('IdTipoComprobante', $value);
    }

    public function getDescripcionAttribute($value)
    {
        return trim(strtoupper($value));
    }
}
