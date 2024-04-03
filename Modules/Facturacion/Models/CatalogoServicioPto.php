<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;

class CatalogoServicioPto extends ModelSIGH {

    protected $table = 'FactCatalogoServiciosPtos';

    protected $primaryKey = null;

    protected $fillable = [
        'idPuntoCarga', //pk
        'idProducto',   //pk
        'EsPreVenta',
    ];

    protected $casts = [
        'idPuntoCarga' => 'integer',
        'idProducto' => 'integer',
        'EsPreVenta' => 'boollean',
    ];

    public function puntoCarga()
    {
        return $this->belongsTo(PuntoCarga::class, 'idPuntoCarga');
    }

}
