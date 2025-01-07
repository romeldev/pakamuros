<?php

namespace Modules\Common\Models;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoBienesInsumosHosp extends Model
{
    protected $table = 'SIGH.dbo.FactCatalogoBienesInsumosHosp';

    public $timestamps = false;

        protected $fillable = [
        'idFactPaquete',
        'idProducto',
        'idPuntoCarga',
        'Cantidad',
        'Precio',
        'Importe'
    ];

    public function catalogoBienesInsumos()
    {
        return $this->belongsTo(FactCatalogoBienesInsumos::class, 'IdProducto', 'IdProducto');
    }
}
