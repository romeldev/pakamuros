<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class FarmSaldo extends ModelSIGH {

    protected $table = 'farmSaldo';

    protected $primaryKey = 'no_id';

    protected $fillable = [
        'idAlmacen',                //PK
        'idProducto',               //PK
        'IdTipoSalidaBienInsumo',   //PK
        'cantidad',
        'Precio',
    ];

    public function almacen()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacen', 'idAlmacen');
    }

    public function producto()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }
}
