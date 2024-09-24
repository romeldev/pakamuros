<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Models\Servicio;
use App\User;

class farmHistPrecio extends ModelSIGH
{
    protected $table = 'farmHistPrecio';

    protected $fillable = [
        'idHisPrecio',
        'idProducto',
        'fecha',
        'PrecioCompra',
        'PrecioDistribucion',
        'PrecioVenta',
        'PrecioDonacion',
        'IdUsuario'
     

    ];

    public $casts = [
        'idHisPrecio' => 'integer',
    ];

   


}
