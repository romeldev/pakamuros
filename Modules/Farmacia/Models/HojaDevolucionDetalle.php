<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Modules\Facturacion\Models\FuenteFinanciamiento;
use Modules\Facturacion\Models\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class HojaDevolucionDetalle extends ModelSIGH
{
    protected $table        = "FarmHojaDevolucionDetalles";
    protected $primaryKey   = 'IdDevolucionDetalle';

    protected $fillable = [
        'IdDevolucion',
        'MovNumero',
        'MovTipo',
        'DocumentoNumero',
        'IdTipoFinanciamiento',
        'IdFuenteFinanciamiento',
        'IdTipoSalidaBienInsumo',
        'IdProducto',
        'Cantidad',
        'FechaVencimiento',
        'RegistroSanitario',
        'Lote',
        'IdMotivoDevolucion',
    ];

    protected $casts = [
        'IdTipoFinanciamiento' => 'integer',
        'IdFuenteFinanciamiento' => 'integer',
        'IdTipoSalidaBienInsumo' => 'integer',
        'IdDevolucion' => 'integer',
        'IdProducto' => 'integer',
        'Cantidad' => 'integer',
        'FechaVencimiento' => 'date',
        'RegistroSanitario' => 'string',
        'Lote' => 'string',
        'IdMotivoDevolucion' => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto');
    }

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'IdTipoSalidaBienInsumo', 'idTipoSalidaBienInsumo');
    }

    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'IdFuenteFinanciamiento', 'IdFuenteFinanciamiento')->withDefault();
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento')->withDefault();
    }

    public function motivoDevolucion()
    {
        return $this->belongsTo(MotivoDevolucion::class, 'IdMotivoDevolucion', 'IdMotivoDevolucion')->withDefault();
    }
}
