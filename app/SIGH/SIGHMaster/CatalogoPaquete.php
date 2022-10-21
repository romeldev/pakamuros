<?php

namespace App\SIGH\SIGHMaster;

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


    public function detalles()
    {
        return $this->hasMany(CatalogoPaqueteDetalle::class, 'idFactPaquete', 'idFactPaquete');
    }

}
