<?php

namespace App\SIGH\SIGHModels\SIS;

use App\Models\ModelSIS;

class TipoFormato extends ModelSIS {

    protected $table = 'a_tipoformato';

    protected $primaryKey = 'tfrm_IdTipoFormato';

    protected $fillable = [
        'tfrm_IdTipoSiasisBaja',
        'tfrm_Descripcion',
        'tfrm_Anulable',
        'tfrm_Atencion',
        'tfrm_InsAfi',
        'tfrm_IdEstado',
        'tfrm_AtencionEscolar',
    ];

    protected $casts = [
        'tfrm_IdTipoFormato' => 'integer',
        'tfrm_IdTipoSiasisBaja' => 'integer',
        'tfrm_InsAfi' => 'integer',
        'tfrm_IdEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->tfrm_IdTipoFormato,
                'text'  => $item->tfrm_Descripcion
            ];
        });
    }
}