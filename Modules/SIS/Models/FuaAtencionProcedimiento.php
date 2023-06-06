<?php

namespace Modules\SIS\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Facturacion\CatalogoServicio;

class FuaAtencionProcedimiento extends ModelBase {

    protected $table = 'fua_atenciones_procedimientos';

    protected $primaryKey =  null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdFuaAtencion',
        'Codigo',
        'CantidadPrescrita',
        'CantidadEjecutada',
        'PrecioUnitario',
        'NumeroDx',
        'CodigoDx',
    ];

    protected $casts = [
        'IdFuaAtencion' => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(CatalogoServicio::class, 'Codigo', 'Codigo')->withDefault();
    }
}
