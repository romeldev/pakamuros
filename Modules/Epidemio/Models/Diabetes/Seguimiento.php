<?php

namespace Modules\Epidemio\Models\Diabetes;

use App\Models\ModelBase;

class Seguimiento extends ModelBase
{
    protected $table        = "DiabetesSeguimientos";
    protected $primaryKey   = "IdSeguimiento";
    public $timestamps      = false;

    protected $fillable     = [
        'IdPaciente',
        'Edad',
        'IdGradoInstruccion',
        'Asegurado',
        'IdTipoSeguro',
        'OtroSeguro',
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
