<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\VEmpleado;

class AnestesiologoProfesional extends ModelBase
{
    protected $table = 'cqx_programaciones_profesionales';

    public $primaryKey = 'IdProgramacionProfesional';

    public $timestamps = false;

    const TIPO_CIRUJANO = 'cirujano';

    const TIPO_ANESTESIOLOGO = 'anestesiologo';

    protected $fillable = [
        'IdProgramacion',
        'IdProfesional',
        'Tipo',
    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdProfesional' => 'integer',
    ];

    public function profesional()
    {
        return $this->belongsTo(VEmpleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
}
