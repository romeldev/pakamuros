<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Facturacion\ServicioDespacho;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;

class ServicioFinanciamiento extends ModelSIGH {

    use HasCompositePrimaryKey, Compoships;

    protected $table = 'FacturacionServicioFinanciamientos';

    protected $primaryKey = [
        'idOrden',
        'idProducto',
        'IdTipoFinanciamiento',
    ];

    public $incrementing = false;

    protected $fillable = [
        'idOrden',              //PK
        'idProducto',           //PK
        'IdTipoFinanciamiento', //PK
        'idFuenteFinanciamiento',
        'CantidadFinanciada',
        'PrecioFinanciado',
        'TotalFinanciado',
        'FechaAutoriza',
        'IdUsuarioAutoriza',
        'idEstadoFacturacion',
    ];

    protected $casts = [
        'FechaAutoriza' => 'datetime',
        'idOrden' => 'ingeter',
        'idProducto' => 'ingeter',
        'IdTipoFinanciamiento' => 'ingeter',
        'idFuenteFinanciamiento' => 'ingeter',
        'CantidadFinanciada' => 'ingeter',
        'IdUsuarioAutoriza' => 'ingeter',
        'idEstadoFacturacion' => 'ingeter',
    ];

    public function servicio()
    {
        return $this->belongsTo(CatalogoServicio::class, 'idProducto', 'IdProducto');
    }

    public function OrdenServicio()
    {
        return $this->belongsTo(OrdenServicio::class, 'idOrden', 'IdOrden');
    }
}
