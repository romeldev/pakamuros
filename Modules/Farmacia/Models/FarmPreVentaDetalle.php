<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;

class FarmPreVentaDetalle extends ModelSIGH
{
    protected $table = 'farmPreVentaDetalle';
    protected $primaryKey = 'IdPreVentaDetalle';

    protected $fillable = [
        'idPreventa',  //PK
        'idProducto',   //PK
        'item',
        'Cantidad',
        'Precio',
        'Importe',
        //add
        'Lote',
        'FechaVencimiento',
        'RegistroSanitario',
    ];

    protected $casts = [
        'idPreventa' => 'integer',
        'idProducto' => 'integer',
        'item' => 'integer',
        'Cantidad' => 'integer',
        'Precio' => 'float',
        'Importe' => 'float',
        'FechaVencimiento' => 'date',
    ];

    public function bien()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    public function saldoDetallado()
    {
        return $this->hasMany(SaldoDetallado::class, 'idProducto', 'idProducto');
    }
}
