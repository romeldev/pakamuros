<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class SubClasificacionDx extends ModelSIGH {

    protected $table = 'SIGH.dbo.SubclasificacionDiagnosticos';

    protected $primaryKey = 'IdSubclasificacionDx';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdClasificacionDx',
        'IdTipoServicio',
    ];

    protected $casts = [
        'IdClasificacionDx' => 'integer',
        'IdTipoServicio' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdSubclasificacionDx,
                'text'  => $item->Descripcion,
                'text2'  => $item->Codigo.' - '.$item->Descripcion,
                'IdClasificacionDx'  => $item->IdClasificacionDx,
                'IdTipoServicio'  => $item->IdTipoServicio,
            ];
        });
    }
}
