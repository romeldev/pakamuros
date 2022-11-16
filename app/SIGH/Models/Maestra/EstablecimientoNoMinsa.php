<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class EstablecimientoNoMinsa extends ModelSIGH {

    protected $table = 'EstablecimientosNoMinsa';

    protected $primaryKey = 'IdEstablecimientoNoMinsa';

    protected $fillable = [
        'Nombre',
        'IdTipoSubsector',
        'IdDistrito',
        'codigo',
        'CodigoInstitucion',
        'CodigoClasificación',
        'codigoTipo',
        'CódigoDISA',
        'Dirección',
        'Cnorte',
        'Ceste',
        'Cota',
        'CodigoTipoCat',
        'Estado',
        'CodigoRed',
        'CodigoMicrorred',
        'Telefono',
        'Horario',

        // 'Codigo',
        // 'IdTipo',
    ];

    protected $casts = [
        'IdDistrito' => 'integer',
    ];

    public function getIdEstablecimientoAttribute(){
        return $this->IdEstablecimientoNoMinsa;
    }

    public function distrito()
    {
        return $this->belongsTo(Distrito::class, 'IdDistrito', 'IdDistrito');
    }
}
