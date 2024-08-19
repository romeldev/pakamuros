<?php

namespace Modules\Facturacion\Models;

use App\Models\ModelSIGH;
use App\Traits\HasCompositePrimaryKey;
use Awobaz\Compoships\Compoships;
use Modules\Farmacia\Models\Venta;

class FacturacionBienFinanciamiento extends ModelSIGH {
    use Compoships, HasCompositePrimaryKey;


    protected $table = 'FacturacionBienesFinanciamientos';

    protected $primaryKey = ['MovNumero', 'MovTipo', 'IdProducto', 'IdTipoFinanciamiento'];

    protected $fillable = [
        'MovNumero',
        'MovTipo',
        'IdProducto',
        'IdTipoFinanciamiento',
        'idFuenteFinanciamiento',
        'CantidadFinanciada',
        'PrecioFinanciado',
        'TotalFinanciado',
        'FechaAutoriza',
        'IdUsuarioAutoriza',
        'idEstadoFacturacion'
    ];

    protected $casts = [
        'IdProducto' => 'integer',
        'IdTipoFinanciamiento' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'CantidadFinanciada' => 'integer',
        'PrecioFinanciado' => 'float',
        'TotalFinanciado' => 'float',
        'FechaAutoriza' => 'datetime',
        'IdUsuarioAutoriza' => 'integer',
        'idEstadoFacturacion' => 'integer',
    ];

    public function venta(){
        return $this->belongsTo(Venta::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

}
