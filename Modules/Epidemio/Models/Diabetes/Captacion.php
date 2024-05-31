<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Captacion extends ModelBase
{
    protected $table        = "DiabetesCaptacion";
    protected $primaryKey   = "IdCaptacion";
    public $timestamps      = false;

    protected $fillable     = [
        'FechaCaptacion',
        'IdTipoCaso',
        'TiempoEnfAnios',
        'TiempoEnfMeses',
        'IdTipoDiabetes',
        'OtroTipoDiabetes',
        'Peso',
        'Talla',
        'IMC',
        'PerimetroCintura',
        'Presion',
        'NroConsultas',
        'NroHospi',
    ];
}
