<?php

namespace App\SIGH\SIGHModels\Enfermeria;

use App\Models\ModelSIGH;

class CatalogoVariable extends ModelSIGH {

    protected $table = 'enfermeria_catalogoVariables';

    protected $primaryKey = 'IdVariable';

    const TIPO_CHECK = 'ValorCheck';
    const TIPO_COMBO = 'ValorCombo';
    const TIPO_DOUBLE = 'ValorDouble';
    const TIPO_ENTERO = 'ValorEntero';
    const TIPO_MULTIPLE = 'ValorMultiple';
    const TIPO_TEXTO = 'ValorTexto';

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

    protected $casts = [
        'IdDominio' => 'integer',
        'EsDatoObligatorio' => 'boolean',
        'TieneRango' => 'boolean',
        'TieneFormatoMask' => 'boolean',
    ];

    public function valoresCombo()
    {
        return $this->hasMany(CatalogoValorCombo::class, 'IdVariable', 'IdVariable');
    }
}
