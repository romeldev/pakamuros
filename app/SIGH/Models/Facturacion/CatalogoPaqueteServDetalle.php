<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class CatalogoPaqueteServDetalle extends ModelSIGH {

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
        static::addGlobalScope('soloServicios', function ($query) {
            $query->where('idPuntoCarga', '<>', PuntoCarga::FARMACIA);
        });
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    }
}
