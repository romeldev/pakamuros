<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class FuenteFinanciamiento extends ModelSIGH {

    protected $table = 'FuentesFinanciamiento';
    protected $primaryKey = 'IdFuenteFinanciamiento';

    protected $fillable = [
        'IdFuenteFinanciamiento',
        'Descripcion',
        'IdTipoFinanciamiento',
        'idTipoConceptoFarmacia',
        'UtilizadoEn',
        'CodigoFuenteFinanciamientoSEM',
        'idAreaTramitaSeguros',
        'EsUsadoEnCaja',
        'CodigoHIS',
        'idTipoFinanciador',
        'codigo',
        'CuentaParaUnidosis',
        'usadoEnFUnidosis',
        'TieneEPS',
        'MontoMaximo',
        'MontoMaxAlerta',
    ];
}