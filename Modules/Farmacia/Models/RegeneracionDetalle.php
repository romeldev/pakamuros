<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use App\User;

class RegeneracionDetalle extends ModelBase
{
    protected $table = 'FarmRegeneracionDetalles';

    protected $fillable     = [
        'IdRegeneracion',
        'IdEmpleado',
        'IdProducto',
        'IdTipoSalidaBienInsumo',
        'Saldo',
        'Procesando',
    ];

    protected $casts = [
        'IdRegeneracion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdProducto' => 'integer',
        'IdTipoSalidaBienInsumo' => 'integer',
        'Saldo' => 'integer',
        'Procesando' => 'bool',
    ];

    public function producto(){
        return $this->belongsTo(CatalogoBienInsumo::class, 'IdProducto');
    }

    public function empleado(){
        return $this->belongsTo(User::class, 'IdEmpleado');
    }
}
