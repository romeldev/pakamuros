<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class NotaCreditoDebitoTipoNota extends ModelSIGH
{
    protected $table        = 'NotaCreditoDebitoTipoNota';
    protected $primaryKey   = 'IdTipoNota';

    protected $fillable     = [
        'TipoNota',
        'NroSerie',
        'NroDocumento',
        'NroDocumentoIncial',
        'NroDocumentoFinal',
    ];

}
