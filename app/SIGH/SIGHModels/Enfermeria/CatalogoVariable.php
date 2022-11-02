<?php

namespace App\SIGH\SIGHModels\Enfermeria;

use App\Models\ModelSIGH;

class catalogoVariable extends ModelSIGH {

    protected $table = 'enfermeria_catalogoVariables';

    protected $primaryKey = 'IdVariable';

    protected $fillable = [
        'IdDominio',
        'OrdernDominio',
        'Texto',
        'Tipo',
        'Ancho',
        'EsDatoObligatorio',
        'TextoTooltip',
        'EsDatoGrafico',
        'TieneFormatoMask',
        'FormatoMask',
        'TieneRango',
        'RangoInicial',
        'RangoFinal',
        'PosicionFila',
        'PosicionColumna',
    ];

    public function valoresCombo()
    {
        return $this->hasMany(CatalogoValorCombo::class, 'IdVariable', 'IdVariable');
    }
}
