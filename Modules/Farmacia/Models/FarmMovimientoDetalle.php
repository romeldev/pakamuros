<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FactCatalogoBienesInsumos;
use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Awobaz\Compoships\Compoships;
use Modules\Farmacia\Models\TipoSalidaBienInsumo;

class FarmMovimientoDetalle extends ModelSIGH
{
    use Compoships;
    protected $table        = "farmMovimientoDetalle";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "MovNumero";
    protected $dates        = ["FechaVencimiento"];

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'idProducto',
        'Lote',
        'FechaVencimiento',
        'IdTipoSalidaBienInsumo',
        'Item',
        'Cantidad',
        'Precio',
        'Total',
        'RegistroSanitario',
        'DocumentoNumero'
    ];

    protected $casts = [
        'MovNumero' => 'integer',
        'idProducto' => 'integer',
        'Lote' => 'string',
        'FechaVencimiento' => 'date',
        'IdTipoSalidaBienInsumo' => 'integer',
        'Item' => 'integer',
        'Cantidad' => 'float',
        'Precio' => 'float',
        'Total' => 'float',
        'RegistroSanitario' => 'string',
        'DocumentoNumero' => 'string'
    ];


    public function movimiento()
    {
        return $this->belongsTo(FarmMovimiento::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function insumo()
    {
        return $this->belongsTo(FactCatalogoBienesInsumos::class, 'idProducto', 'IdProducto');
    }

    public function bien()
    {
        return $this->belongsTo(CatalogoBienInsumo::class, 'idProducto', 'IdProducto');
    }

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'IdTipoSalidaBienInsumo', 'idTipoSalidaBienInsumo');
    }

    public function storeVentaDetalle()
    {
        $movVtaDet = new FarmMovimientoVentaDetalle();
        $movVtaDet->MovNumero = $this->MovNumero;
        $movVtaDet->MovTipo = $this->MovTipo;
        $movVtaDet->idProducto = $this->idProducto;
        $movVtaDet->cantidad = $this->Cantidad;
        $movVtaDet->precio = $this->Precio;
        $movVtaDet->total = $this->Total;
        $movVtaDet->save();
        return $movVtaDet;
    }
}
