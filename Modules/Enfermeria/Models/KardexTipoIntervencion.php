<?php

namespace Modules\Enfermeria\Models;

use App\Models\ModelBase;

class KardexTipoIntervencion extends ModelBase
{
    protected $table = 'SISJAEN.dbo.EnfKardexTiposIntervenciones';
    protected $primaryKey = 'IdTipoIntervencion';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Estado',
        'RequiereResultado',
        'RequiereFrecuencia',
    ];

    protected $casts = [
        'Estado' => 'boolean',
        'RequiereResultado' => 'boolean',
        'RequiereFrecuencia' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoIntervencion,
                'text'  => $item->Descripcion,
                'disabled' => !$item->Estado,
                'RequiereResultado' => $item->RequiereResultado,
                'RequiereFrecuencia' => $item->RequiereFrecuencia,
            ];
        });
    }
}
