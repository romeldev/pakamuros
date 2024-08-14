<?php

namespace Modules\Farmacia\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class FacturacionBienesDevoluciones extends ModelSIGH
{
    use Compoships, HasCompositePrimaryKey;
    protected $table        = "FacturacionBienesDevoluciones";
    public $incrementing    = false;
    protected $primaryKey   = ['MovNumero', 'MovTipo', 'idProducto', 'MovNumeroE'];

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'idProducto',
        'MovNumeroE',
        'CantidadAdevolver',
        'IdComprobantePago',
        'IdEstadoDevolucion',
        'FechaAutoriza',
        'IdUsuarioAutoriza',
        'MovTipoE',
        'IdTipoSalidaBienInsumo',
        'Lote',
        'FechaVencimiento',
        'RegistroSanitario',
        'LockWeb',
    ];

    protected $casts = [
        'idProducto' => 'integer',
        'CantidadAdevolver' => 'integer',
        'IdComprobantePago' => 'integer',
        'IdEstadoDevolucion' => 'integer',
        'FechaAutoriza' => 'datetime',
        'IdUsuarioAutoriza' => 'integer',
        'Lote' => 'string',
        'FechaVencimiento' => 'date',
        'IdTipoSalidaBienInsumo' => 'integer',
        'RegistroSanitario' => 'string',
        'LockWeb' => 'boolean',
    ];

    public function detalles()
    {
        return $this->hasMany(FarmMovimientoDetalle::class, ['MovNumero', 'MovTipo', 'idProducto'], ['MovNumero', 'MovTipo', 'idProducto']);
    }
}
