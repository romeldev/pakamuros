<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\TipoFinanciamiento;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

// CatalogoBienInsumoFinanciamiento
class CatalogoBienInsumoHosp extends ModelSIGH {

    protected $table = 'FactCatalogoBienesInsumosHosp';

    protected $primaryKey = 'IdPlanCatalogo';

    protected $fillable = [
        'PrecioUnitario',
        'IdProducto',
        'IdTipoFinanciamiento',
        'Activo',
    ];

    protected $casts = [
        'IdTipoFinanciamiento' => 'integer',
        'IdProducto' => 'integer',
        'Activo' => 'boolean',
        'PrecioUnitario' => 'float',
    ];

    public function scopeWhereCodigoYTipoFinanciamiento($query, $codigo, $idTipoFinanciamiento)
    {
        return $query->whereHas('producto', function ($query) use ($codigo) {
            $query->where('Codigo', $codigo);
        })->where('IdTipoFinanciamiento', $idTipoFinanciamiento);
    }

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto');
    }
}
