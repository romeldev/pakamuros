<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;

class SaldoDetalladoView extends ModelSIGH
{
    use Compoships;
    protected $table        = "FarmSaldoDetalladoView";

    protected $casts = [
        "IdTipoSalidaBienInsumo" => "integer",
        "idProducto" => "integer",
        "idAlmacen" => "integer",
        "Cantidad" => "float:2",
        "Precio" => "float:2",
        "LoteTrim" => "string",
        "FechaVencimiento" => "date:Y-m-d",
    ];

}
