<?php

namespace App\Models\Facturacion;

use App\Models\Farmacia\FactCatalogoBienesInsumos;
use Illuminate\Database\Eloquent\Model;
use Awobaz\Compoships\Compoships;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;

class FarmMovimientoDetalle extends Model
{
    use Compoships;
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "farmMovimientoDetalle";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "MovNumero";
    protected $dates        = ["FechaVencimiento"];


    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function insumo()
    {
        return $this->belongsTo(FactCatalogoBienesInsumos::class,'idProducto','IdProducto');
    }

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class,'IdTipoSalidaBienInsumo','idTipoSalidaBienInsumo');
    }

}
