<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class TipoAtencion extends ModelSIS {

    protected $table = 'a_tipoatencion';

    protected $primaryKey =  'tat_IdTipoAtencion';

    public $incrementing = false;

    const AMBULATORIA = 1;
    const REFERENCIA = 2;
    const EMERGENCIA = 3;

    protected $fillable = [
        'tat_Descripcion',
        'tat_IdEstado',
    ];
    
    protected $casts = [
        'tat_IdTipoAtencion' => 'integer',
        'tat_IdEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->tat_IdTipoAtencion,
                'text'  => $item->tat_Descripcion,
            ];
        });
    }
}
