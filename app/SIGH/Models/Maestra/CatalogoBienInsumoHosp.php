<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;
use App\SIGH\SIGHModels\Common\TipoFinanciamiento;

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
    ];

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto', 'IdProducto');
    }
}
