<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use Modules\Caja\Models\CajaComprobantePago;

class MovDocumentoView extends ModelSIGH
{
    use HasCompositePrimaryKey, Compoships;
    protected $table = 'FarmMovDocumentoView';
    protected $primaryKey = ['MovNumero', 'MovTipo'];

    protected $attributes = [
        'MovNumero',
        'MovTipo',
        'DocumentoNumero',
        'Serie',
        'Correlativo',
        'CorrelativoInt',
        'IdComprobantePago',
    ];

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'IdComprobantePago', 'IdComprobantePago')->withDefault();
    }
}
