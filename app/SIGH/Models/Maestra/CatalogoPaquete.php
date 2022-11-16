<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class CatalogoPaquete extends ModelSIGH {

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


    public function getPrecioAttribute()
    {
        return $this->items->sum('Precio');
    }

    public function getImporteAttribute()
    {
        return $this->items->sum('Importe');
    }

    public function detalles()
    {
        return $this->hasMany(CatalogoPaqueteDetalle::class, 'idFactPaquete', 'idFactPaquete');
    }

    public function items()
    {
        return $this->hasMany(CatalogoPaqueteDetalleV::class, 'idFactPaquete', 'idFactPaquete');
    }

}
