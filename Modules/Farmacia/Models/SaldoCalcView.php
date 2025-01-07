<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;

class SaldoCalcView extends ModelSIGH
{
    use HasCompositePrimaryKey;
    protected $table = 'SaldoCalcView';
    protected $primaryKey   = ['idProducto', 'idAlmacenDestino'];

    protected $casts = [
        'Saldo' => 'float',
        'Ingreso' => 'float',
        'Egreso' => 'float',
        'idProducto' => 'int',
        'IdAlmacen' => 'int',
        'IdTipoSalidaBienInsumo' => 'int',
        'FechaVencimiento' => 'date',
    ];

    public function tipoSalida()
    {
        return $this->belongsTo(TipoSalidaBienInsumo::class, 'IdTipoSalidaBienInsumo', 'idTipoSalidaBienInsumo')->withDefault();
    }
}
