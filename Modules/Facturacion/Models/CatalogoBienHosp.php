<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class CatalogoBienHosp extends ModelSIGH {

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

    public function tipoFinanciamiento()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdTipoFinanciamiento', 'IdTipoFinanciamiento');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBien::class, 'IdProducto', 'IdProducto');
    }
}
