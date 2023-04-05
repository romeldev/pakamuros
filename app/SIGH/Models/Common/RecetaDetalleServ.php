<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Facturacion\CatalogoServicio;

class RecetaDetalleServ extends RecetaDetalle {

    public function receta()
    {
        return $this->belongsTo(RecetaServ::class, 'idReceta', 'idReceta');
    }

    public function recetaServ()
    {
        return $this->belongsTo(RecetaServ::class, 'idReceta', 'idReceta');
    }

    public function item()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idItem', 'IdProducto');
    }

    public function detalleItem()
    {
        return $this->hasOne(RecetaDetalleItem::class, ['idReceta', 'idItem'], ['idReceta', 'idItem']);
    }
}
