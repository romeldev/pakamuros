<?php

namespace App\SIGH\Models\Common;

use App\SIGH\Models\Facturacion\CatalogoServicio;
use Modules\HL7\Models\Hl7Message;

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
        return $this->belongsTo(CatalogoServicio::class, 'idItem', 'IdProducto')->withDefault();
    }

    public function detalleItem()
    {
        return $this->hasOne(RecetaDetalleItem::class, ['idReceta', 'idItem'], ['idReceta', 'idItem']);
    }

    public function hl7Message(){
        return $this->hasOne(Hl7Message::class, ['idReceta', 'idReceta'], ['idReceta', 'idReceta']);
    }
}
