<?php

namespace App\SIGH\Models\Facturacion;

use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Auditoria;
use App\SIGH\Models\Maestra\EstadoFacturacion;
use App\Traits\HasAudit;
use Modules\Caja\Models\CajaComprobantePago;

class OrdenServicioPago extends ModelSIGH {

    // use HasAudit;

    // public $auditModelTable = 'FactOrdenServicioPagos';
    // public $auditModelId = 'idOrdenPago';

    protected $table = 'FactOrdenServicioPagos';

    protected $primaryKey = 'idOrdenPago';

    protected $fillable = [
        'idOrdenPago',
        'idComprobantePago',
        'idOrden',
        'ImporteExonerado',
        'FechaCreacion',
        'IdUsuario',
        'IdEstadoFacturacion',
        'idUsuarioExonera',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'idOrdenPago' => 'integer',
        'idComprobantePago' => 'integer',
        'idOrden' => 'integer',
        'IdUsuario' => 'integer',
        'IdEstadoFacturacion' => 'integer',
        'idUsuarioExonera' => 'integer',
    ];

    protected $attributes =  [
        'ImporteExonerado' => 0,
    ];

    public function servicioPagos()
    {
        return $this->hasMany(ServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }

    public function detalles()
    {
        return $this->hasMany(ServicioPago::class, 'idOrdenPago', 'idOrdenPago');
    }

    public function ordenServicio()
    {
        return $this->belongsTo(OrdenServicio::class, 'idOrden', 'IdOrden');
    }

    public function estado(){
        return $this->belongsTo(EstadoFacturacion::class, 'IdEstadoFacturacion', 'IdEstadoFacturacion');
    }

    public function comprobantePago(){
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago', 'IdComprobantePago')->withDefault();
    }

    public function comprobante(){
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago', 'IdComprobantePago');
    }

    // public static function boot()
    // {
    //     parent::boot();
    //     static::created(function ($item) {
    //         $modelId = $item->attributes[$item->getKeyName()];
    //         $modelTable = $item->getTable();
    //         $x = Auditoria::Agregar(auth()->id(),'A', $modelId, $modelTable);
    //         // dd('saved', $x->toArray());
    //     });

    //     static::updated(function ($item) {
    //         $modelId = $item->attributes[$item->getKeyName()];
    //         $modelTable = $item->getTable();
    //         $x = Auditoria::Agregar(auth()->id(),'M', $modelId, $modelTable);
    //         // dd('updated', $x->toArray());
    //     });

    //     static::deleted(function ($item) {
    //         $modelId = $item->attributes[$item->getKeyName()];
    //         $modelTable = $item->getTable();
    //         $x = Auditoria::Agregar(auth()->id(),'E', $modelId, $modelTable);
    //         // dd('deleted', $x->toArray());
    //     });
    // }
}
