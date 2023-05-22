<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class TipoDocumento extends ModelSIS {

    protected $table = 'a_tipodocumento';

    protected $primaryKey =  'ide_IdTipoDocumento';

    public $incrementing = false;

    protected $fillable = [
        'ide_Descripcion',
        'ide_Longitud',
        'ide_CUI',
        'ide_NoTiene',
        'ide_IdEstado',
    ];

    protected $casts = [
        'ide_IdTipoDocumento' => 'integer',
        'ide_Longitud' => 'integer',
        'ide_CUI' => 'integer',
        'ide_NoTiene' => 'boolean',
        'ide_IdEstado' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->ide_IdTipoDocumento,
                'text'  => $item->ide_Descripcion,
            ];
        });
    }
}
