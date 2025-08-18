<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class DestinoAtencion extends ModelSIGH {

    protected $table = 'TiposDestinoAtencion';

    protected $primaryKey = 'IdDestinoAtencion';

    const CP_HOSPITALIZACION = ['99214','99215'];

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdTipoServicio',
        'TipoServicioHosp',
        'DestinoSEM',
        'id_destinoAseguradoSIS',
    ];

    protected $casts = [
        'IdTipoServicio' => 'integer',
        'TipoServicioHosp' => 'integer',
        'id_destinoAseguradoSIS' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDestinoAtencion,
                'text'  => $item->Descripcion,
                'text2'  => $item->Codigo.' - '.$item->Descripcion,
                'IdTipoServicio' => $item->IdTipoServicio,
                'Codigo' => $item->Codigo
            ];
        });
    }
}
