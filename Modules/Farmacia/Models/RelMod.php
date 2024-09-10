<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;

class RelMod extends ModelSIGH
{
    use HasCompositePrimaryKey;
    protected $table        = 'farmRelMod';
    protected $primaryKey   = ['TipoAlmacen', 'TipoMov', 'TipoSuministro', 'ConceptoCodigo', 'DocumentoId'];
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
        'DocumentoUltimoNumero'     => 'integer',
    ];

    public function scopeWhereIdTipoConcepto($query, $conceptoId)
    {
        return $query->whereHas('Concepto', function ($query) use ($conceptoId) {
            $query->where('idTipoConcepto', $conceptoId);
        });
    }

    public function concepto()
    {
        return $this->belongsTo(TipoConcepto::class, 'ConceptoCodigo', 'codigoMINSA');
    }

    public function documento(){
        return $this->belongsTo(TipoDocumento::class, 'DocumentoId', 'idTipoDocumento')->withDefault();
    }

    public function documentoOrigen(){
        return $this->belongsTo(TipoDocumento::class, 'NiDocumentoOrigenId', 'idTipoDocumento')->withDefault();
    }

}
