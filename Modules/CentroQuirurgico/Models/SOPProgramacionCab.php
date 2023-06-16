<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SOPProgramacionCab extends ModelBase
{
    protected $table = 'cqx_sop_programaciones_cab';

    protected $fillable = [
        "fecha",
        "empleado_reg_id"
    ];

    public $casts = [
        'fecha'             => 'date',
        'empleado_reg_id'   => 'integer'
    ];

    public function detalles()
    {
        return $this->hasMany(SOPProgramacion::class, 'programacion_cab_id');
    }
}
