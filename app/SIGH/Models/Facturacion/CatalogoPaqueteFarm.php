<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;

class CatalogoPaqueteFarm extends ModelSIGH {

    protected $table = 'FactCatalogoPaquete';

    protected $primaryKey = 'idFactPaquete';
    
    protected $fillable = [
        'Codigo',
        'Descripcion',
        'idTipoFinanciamiento',
        'FechaCreacion',
        'idUsuario',
        'idEstado',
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

    protected static function booted()
    {
        static::addGlobalScope('soloMedicamentos', function ($query) {
            $query->where('idPuntoCarga', '=', PuntoCarga::FARMACIA);
        });
    }

    public function getPrecioAttribute()
    {
        return $this->detalles->sum('Precio');
    }

    public function getImporteAttribute()
    {
        return $this->detalles->sum('Importe');
    }

    public function detalles()
    {
        return $this->hasMany(CatalogoPaqueteFarmDetalle::class, 'idFactPaquete', 'idFactPaquete');
    }
}
