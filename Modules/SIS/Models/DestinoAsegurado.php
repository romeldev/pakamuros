<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class DestinoAsegurado extends ModelSIS {

    protected $table = 'a_destinoasegurado';

    protected $primaryKey =  'des_IdDestinoAsegurado';

    public $incrementing = false;

    const ALTA = 1;
    const CITA = 2;
    const HOS = 8;
    const REF_EMER = 3;
    const REF_CE = 4;
    const REF_APOYO_DX = 5;
    const CONTRA_REF = 6;
    const FALLECIDO = 7;
    const CORTE_ADMIN = 9;

    //  1	Alta
    //  2	Citado
    //  3	Ref. Emergencia
    //  4	Ref. Consulta Externa
    //  5	Ref. Apoyo al Dx.
    //  6	Contrarreferido
    //  7	Fallecido
    //  8	Hospitalizado
    //  9	Corte Administrativo
    //  0	Sin Destino

    protected $fillable = [
        'des_Descripcion',
        'des_Refiere',
        'des_IdEstado',
    ];

    protected $casts = [
        'des_IdDestinoAsegurado' => 'integer',
        'des_IdEstado' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->des_IdDestinoAsegurado,
                'text'  => $item->des_Descripcion,
            ];
        });
    }
}
