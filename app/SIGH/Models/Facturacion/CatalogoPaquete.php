<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;

class CatalogoPaquete extends ModelSIGH {

    protected $table = 'FactCatalogoPaquete';

    protected $primaryKey = 'idFactPaquete';
    
    protected $fillable = [
        'Codigo',
        'Descripcion',
        'idTipoFinanciamiento', // No se usa siempre en -1 (Nota: el financiamiento se debe aplicar a los detalles del paquete bienesInsumos y servicios)
        'FechaCreacion',
        'idUsuario',
        'idEstado', // NO se usa siempre en -1
        'TipoPaquete',
        'IdPuntoCarga',
    ];

    protected $casts = [
        'idTipoFinanciamiento' => 'integer',
        'idUsuario' => 'integer',
        'idEstado' => 'integer',
        'TipoPaquete' => 'integer',
        'IdPuntoCarga' => 'integer',
    ];


    public function getPrecioAttribute()
    {
        return $this->items->sum('Precio');
    }

    public function getImporteAttribute()
    {
        return $this->items->sum('Importe');
    }

    public function scopeFarmacia($query)
    {
        return $query->where('IdPuntoCarga', PuntoCarga::FARMACIA);
    }

    public function scopeServicios($query, $IdPuntoCarga=null)
    {
        if($IdPuntoCarga) {
            return $query->where('IdPuntoCarga', $IdPuntoCarga);
        }else {
            return $query->where('IdPuntoCarga', '<>', PuntoCarga::FARMACIA);
        }
    }

    public function detalles()
    {
        return $this->hasMany(CatalogoPaqueteDetalle::class, 'idFactPaquete', 'idFactPaquete');
    }

    public function items()
    {
        return $this->hasMany(CatalogoPaqueteDetalleV::class, 'idFactPaquete', 'idFactPaquete');
    }


    public function detallesBienesInsumos()
    {
        return $this->belongsToMany(CatalogoBienInsumo::class, 'FacturacionCatalogoPaquetes', 'idFactPaquete', 'idProducto', 'idFactPaquete', 'IdProducto')
            ->withPivot('Cantidad');
    }

    public function detallesServicios()
    {
        return $this->belongsToMany(CatalogoServicio::class, 'FacturacionCatalogoPaquetes', 'idFactPaquete', 'idProducto', 'idFactPaquete', 'IdProducto')
            ->withPivot('Cantidad');
    }
}
