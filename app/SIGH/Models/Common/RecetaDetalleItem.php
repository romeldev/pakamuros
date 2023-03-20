<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use Awobaz\Compoships\Compoships;

class RecetaDetalleItem extends ModelSIGH {

    use Compoships;

    protected $table = 'RecetaDetalleItem';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idReceta',     //PK
        'idItem',       //PK
        'CantidadDespachada',
        'DocumentoDespacho',
    ];

    protected $casts = [
        'idReceta' => 'integer',
        'idItem' => 'integer',
        'CantidadDespachada' => 'integer',
    ];

    public function receta()
    {
        return $this->belongsTo(Receta::class, 'idReceta', 'idReceta');
    }

    public function itemServ()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idItem', 'IdProducto')->withDefault();
    }

    public function itemFarm()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idItem', 'IdProducto')->withDefault();
    }

}
