<?php

namespace App\SIGH\SIGHModels\Maestra;

use App\Models\ModelSIGH;

class CatalogoPaqueteDetalle extends ModelSIGH {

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

    public function producto()
    {
        if($this->idPuntoCarga==5){ //farmacia
            return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
        }else {
            return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
        }
    }

}
