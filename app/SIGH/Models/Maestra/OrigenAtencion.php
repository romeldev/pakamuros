<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class OrigenAtencion extends ModelSIGH {

    protected $table = 'TiposOrigenAtencion';

    protected $primaryKey = 'IdOrigenAtencion';

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdTipoServicio',
        'TipoServicioHosp',
        'id_origenAseguradoSIS',
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdOrigenAtencion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
