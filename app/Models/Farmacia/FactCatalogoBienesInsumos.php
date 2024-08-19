<?php

namespace App\Models\Farmacia;

use Illuminate\Database\Eloquent\Model;
use Modules\Farmacia\Models\FarmMovimientoDetalle;

class FactCatalogoBienesInsumos extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table = 'FactCatalogoBienesInsumos';
    protected $primaryKey = 'IdProducto';
    public $incrementing = false;

    protected $casts = [
        'Codigo' => 'string',
    ];

    public function movimientosDetalles(){
        return $this->hasMany(FarmMovimientoDetalle::class, 'idProducto', 'IdProducto');
    }
}
