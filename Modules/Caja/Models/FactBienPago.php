<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\CatalogoServicio;
use App\Traits\HasCompositePrimaryKey;

class FactBienPago extends ModelSIGH {

    use HasCompositePrimaryKey;
    protected $table = 'FacturacionBienesPagos';
    protected $primaryKey = ['IdOrden', 'IdProducto'];
    public $incrementing = false;

    protected $fillable = [
        'IdOrden',  //PK
        'IdProducto',   //PK
        'CantidadPagar',
        'PrecioVenta',
        'TotalPagar',
    ];

    protected $casts = [
        'IdOrden' => 'integer',
        'IdProducto' => 'integer',
        'CantidadPagar' => 'integer',
        'PrecioVenta' => 'float',
        'TotalPagar' => 'float',
    ];

    // public function servicio(){
    //     return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    // }

    public function orden(){
        return $this->belongsTo(FactOrdenBien::class, 'IdOrden', 'idOrden');
    }

}
