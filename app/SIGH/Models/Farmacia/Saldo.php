<?php

namespace App\SIGH\Models\Farmacia;

use App\Models\ModelSIGH;
use Awobaz\Compoships\Compoships;
use Modules\Farmacia\Models\SaldoDetallado;

class Saldo extends ModelSIGH
{
    use Compoships;
    protected $table = 'farmSaldo';

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = [
        'idAlmacen',    // pk
        'idProducto',   // pk
        'IdTipoSalidaBienInsumo',
        'cantidad',
        'Precio',
    ];

    protected $casts = [
        'idAlmacen' => 'integer',
        'idProducto' => 'integer',
        'IdTipoSalidaBienInsumo' => 'integer',
        'cantidad' => 'integer',
        'Precio' => 'float'
    ];

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'idAlmacen', 'idAlmacen');
    }

    public function detalles(){
        return $this->hasMany(SaldoDetallado::class, ['idAlmacen', 'idProducto'], ['idAlmacen', 'idProducto']);
    }
}
