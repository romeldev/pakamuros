<?php

namespace Modules\Emergencia\Models;

use App\Models\ModelBase;

class Anamnesis extends ModelBase {

    protected $table = "em_anamnesis";

    // public $timestamps = false;

    const TIPO_SERVICIO_CE = 1;
    const TIPO_SERVICIO_EM = 2;
    const TIPO_SERVICIO_HO = 3;

    const SERVICIO_TRIAGE_EM = 299;

    const TIPO_PREADMIN = 1;
    const TIPO_CONSULTA = 2;
    const TIPO_VISITA = 3;

    protected $fillable = [
        'nombre',
        'tipo',
        'valores_normales',
    ];

    protected $casts = [
        'tipo' => 'integer',
        'valores_normales' => 'array',
    ];
}
