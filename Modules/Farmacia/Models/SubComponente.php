<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Diagnostico;
use Awobaz\Compoships\Compoships;

class SubComponente extends ModelSIGH
{
    protected $table        = "farmComponenteSub";
    protected $primaryKey   = "idSubComponente";

    protected $casts = [
        'idSubComponente' => 'integer',
        'idComponente'    => 'integer',
        'componente'      => 'string',
        'Descripcion'     => 'string',
        'Diagnostico'     => 'string',
        'TipoProductoSismed' => 'string',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Descripcion')->get()->transform(function ($item) {
            return [
                'value' => $item->idSubComponente,
                'idComponente' => $item->idComponente,
                'text'  => $item->Descripcion,
                'diagnostico' => $item->Diagnostico,
                'diagnosticoText' => '(' . $item->Diagnostico . ') ' . $item->diagnostico->Descripcion,
                'diagnosticoId' => $item->diagnostico->IdDiagnostico,
                'tipoProductoSismed' => $item->TipoProductoSismed,
            ];
        });
    }

    public function getDescripcionAttribute($value)
    {
        return trim($value);
    }

    public function Componente()
    {
        return $this->belongsTo(Componente::class, 'idComponente', 'idComponente');
    }

    public function diagnostico()
    {
        return $this->belongsTo(Diagnostico::class, 'Diagnostico', 'CodigoCIE10')->withDefault();
    }
}
