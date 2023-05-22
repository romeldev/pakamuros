<?php

namespace Modules\Rehabilitacion\Models;

use App\Models\ModelBase;

class OrdenProcedimiento extends ModelBase {

    protected $table = 'reh_ordenes_procedimientos';

    protected $primaryKey = null;

    public $timestamps = false;

    protected $fillable = [
        'IdOrdenTerapia',
        'IdProcecimiento',
        'Indicaciones',
    ];

    protected $casts = [
        'IdOrden' => 'integer',
        'IdProcecimiento' => 'integer',
    ];

    public function ordenTerapia()
    {
        return $this->belongsTo(OrdenTerapia::class, 'IdOrdenTerapia', 'IdOrdenTerapia');
    }

    public function procedimiento()
    {
        return $this->belongsTo(Procedimiento::class, 'IdProcecimiento', 'IdProcecimiento');
    }
}

