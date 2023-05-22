<?php

namespace App\SIGH\Models\Farmacia;

use App\Models\ModelSIGH;

class Saldo extends ModelSIGH
{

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
    ];

    public function almacen()
    {
        return $this->belongsTo(Almacen::class, 'idAlmacen', 'idAlmacen');
    }
}
