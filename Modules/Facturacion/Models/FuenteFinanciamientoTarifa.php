<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class FuenteFinanciamientoTarifa extends ModelSIGH
{   
    protected $table = 'FuentesFinanciamientoTarifas';

    //protected $primaryKey = ['idFuenteFinanciamiento', 'idTipoFinanciamiento'];

    protected $fillable = [
        'idFuenteFinanciamiento',
        'idTipoFinanciamiento'
    ];
    protected $casts = [
        'idFuenteFinanciamiento' => 'integer',
        'idTipoFinanciamiento' => 'integer',
    ];
    

}
