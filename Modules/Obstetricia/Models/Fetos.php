<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;

class Fetos extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsFetos';

    protected $primaryKey = 'IdFeto';

    public $timestamps = false;


    protected $fillable = [
        'IdObjetivo',
        'Descripcion',
        'Spp',
        'Fcf',
        'FechaCreacion',

    ];

    protected $casts = [
        'IdObjetivo' => 'integer',
        'FechaCreacion' => 'datetime',
    ];
    public function objetivos()
    {
        return $this->belongsTo(Objetivos::class, 'IdObjetivo', 'IdObjetivo')->withDefault();
    }
}
