<?php

namespace Modules\Rehabilitacion\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\FactCatalogoServicio;

class OrdenProcedimiento extends ModelBase {

    protected $table = 'reh_ordenes_procedimientos';

    protected $primaryKey = null;

    public $timestamps = false;

    protected $fillable = [
        'IdOrdenTerapia',
        'IdProcecimiento',
        'Indicaciones',
        'IdProducto',
        'Precio'
    ];

    protected $casts = [
        'IdOrden' => 'integer',
        'IdProcecimiento' => 'integer',
        'IdProducto' => 'integer',
    ];

    public function ordenTerapia()
    {
        return $this->belongsTo(OrdenTerapia::class, 'IdOrdenTerapia', 'IdOrdenTerapia');
    }

    public function procedimiento()
    {
        return $this->belongsTo(Procedimiento::class, 'IdProcecimiento', 'IdProcecimiento');
    }
    public function producto()
    {
        return $this->belongsTo(FactCatalogoServicio::class, 'IdProducto', 'IdProducto');
    }

}

