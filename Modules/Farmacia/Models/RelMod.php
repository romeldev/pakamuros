<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmTipoConcepto;
use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;

class RelMod extends ModelSIGH
{
    use HasCompositePrimaryKey;
    protected $table        = 'farmRelMod';
    protected $primaryKey   = ['TipoAlmacen', 'TipoMov', 'TipoSuministro', 'ConceptoCodigo'];
    public $incrementing = false;

    protected $fillable = [
        'TipoAlmacen',
        'TipoMov',
        'TipoSuministro',
        'ConceptoCodigo',
        'DocumentoId',
        'DocumentoCodigo',
        'DocumentoEsAutomatico',
        'DocumentoUltimoNumero',
        'NiDocumentoOrigenId',
        'NiDocumentoOrigenCodigo',
        'NiDocumentoOrigenEsAutomatico',
        'NiDocumentoOrigenUltimoNumero',
        'NiFiltroAlmacenOrigen',
        'NiEsCompra',
        'NiEsDevolucionPaciente',
        'NsFiltroAlmacenDestino',
        'TipoPrecioParaNiNs',
        'MuestraLoteParaDespachoNS',
        'NiFiltroAlmacenOrigenCS',
        'NsFiltroAlmacenDestinoCS',
    ];

    protected $casts = [
        'DocumentoId'               => 'integer',
        'NiDocumentoOrigenId'       => 'integer',
        'NiEsCompra'                => 'boolean',
        'NiEsDevolucionPaciente'    => 'boolean',
        'TipoPrecioParaNiNs'        => 'integer',
        'TipoSuministro'            => 'integer',
        'DocumentoUltimoNumero'     => 'integer',
    ];

    public function concepto()
    {
        return $this->belongsTo(FarmTipoConcepto::class, 'ConceptoCodigo', 'codigoMINSA');
    }
}
