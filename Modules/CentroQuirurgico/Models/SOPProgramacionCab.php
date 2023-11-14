<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;

class SOPProgramacionCab extends ModelBase
{
    protected $table = 'SISJAEN.dbo.cqx_sop_programaciones_cab';

    protected $fillable = [
        "fecha",
        "empleado_reg_id",
        "observaciones"
    ];

    public $casts = [
        'fecha'             => 'date',
        'empleado_reg_id'   => 'integer'
    ];

    public function detalles()
    {
        return $this->hasMany(SOPProgramacion::class, 'programacion_cab_id');
    }

    public function turnos()
    {
        return $this->belongsToMany(Turno::class, 'cqx_sop_programacion_turno', 'programacion_cab_id', 'turno_id')
            ->withPivot('empleado_id');
    }
}
