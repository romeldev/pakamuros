<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\Especialidad;

class EspecialidadCe extends ModelSIGH {

    protected $table = 'EspecialidadCE';

    protected $primaryKey = 'IdEspecialidadCE';

    protected $fillable = [
        'IdEspecialidad',
        'TiempoPromedioAtencion',
        'IdProductoConsulta',
        'IdProductoInterconsulta',
    ];

    protected $casts = [
        'IdEspecialidad' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
        'IdProductoConsulta' => 'integer',
        'IdProductoInterconsulta' => 'integer',
    ];

    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'IdEspecialidad');
    }
}
