<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\VEmpleado;

class CirujanoProfesional extends ModelBase
{
    protected $table = 'cqx_cirujano_profesionales';

    public $primaryKey = 'IdCirujanoProfesional';

    public $timestamps = false;

    const TIPO_CIRUJANO = 'cirujano';

    const TIPO_ANESTESIOLOGO = 'anestesiologo';
    const TIPO_ENFERMERA = 'enfermera';
    const TIPO_TECNICO = 'tecnico';


    protected $fillable = [
        'IdReporteCirujano',
        'IdProfesional',
        'Tipo',
    ];

    protected $casts = [
        'IdReporteCirujano' => 'integer',
        'IdProfesional' => 'integer',
    ];

    public function profesional()
    {
        return $this->belongsTo(VEmpleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
}
