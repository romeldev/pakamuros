<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Auditoria;
use App\Traits\HasCompositePrimaryKey;

class ServicioFinanciamiento extends ModelSIGH {

    use HasCompositePrimaryKey;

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
        'IdUsuarioAutoriza' => 'ingeter',
        'idEstadoFacturacion' => 'ingeter',
    ];

    public static function boot()
    {
        parent::boot();
        static::created(function ($item) {
            $modelId = $item->idOrden;
            $modelTable = $item->getTable();
            $x = Auditoria::Agregar(auth()->id(),'A', $modelId, $modelTable);
            // dd('saved', $x->toArray());
        });

        static::updated(function ($item) {
            $modelId = $item->idOrden;
            $modelTable = $item->getTable();
            $x = Auditoria::Agregar(auth()->id(),'M', $modelId, $modelTable);
            dd('updated', $x->toArray());
        });

        static::deleted(function ($item) {
            $modelId = $item->attributes[$item->getKeyName()];
            $modelTable = $item->getTable();
            $x = Auditoria::Agregar(auth()->id(),'E', $modelId, $modelTable);
            // dd('deleted', $x->toArray());
        });
    }
}
