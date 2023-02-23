<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class CatalogoPaqueteFarmDetalle extends ModelSIGH {

    protected $table = 'FacturacionCatalogoPaquetes';

    protected $primaryKey = 'idFactPaquete';

    protected $fillable = [
        'idPuntoCarga',
        'idProducto',
        'Cantidad',
        'Precio',
        'Importe',
    ];

    protected $casts = [
        'idPuntoCarga' => 'integer',
        'idProducto' => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope('soloMedicamentos', function ($query) {
            $query->where('idPuntoCarga', '=', PuntoCarga::FARMACIA);
        });
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }
}
