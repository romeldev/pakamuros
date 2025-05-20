<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;
use Modules\Farmacia\Models\SaldoDetallado;

class FactBienPago extends ModelSIGH {

    protected $table = 'FacturacionBienesPagos';
    protected $primaryKey = 'IdFacturacionBienPago';

    protected $fillable = [
        'IdOrden',  //PK
        'IdProducto',   //PK
        'CantidadPagar',
        'PrecioVenta',
        'TotalPagar',
        //add
        'Lote',
        'FechaVencimiento',
        'RegistroSanitario',
    ];

    protected $casts = [
        'IdOrden' => 'integer',
        'IdProducto' => 'integer',
        'CantidadPagar' => 'integer',
        'PrecioVenta' => 'float',
        'TotalPagar' => 'float',
        'FechaVencimiento' => 'date',
    ];

    // public function servicio(){
    //     return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    // }

    public function orden(){
        return $this->belongsTo(FactOrdenBien::class, 'IdOrden', 'idOrden');
    }

    public function saldoDetallado()
    {
        return $this->hasMany(SaldoDetallado::class, 'idProducto', 'IdProducto');
    }

}
