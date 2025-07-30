<?php

namespace Modules\CentroQuirurgico\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\VEmpleado;

class EnfermeraProfesional extends ModelBase
{
    protected $table = 'cqx_cirujano_profesionales';

    public $primaryKey = 'IdCirujanoProfesional';

    public $timestamps = false;

    const TIPO_CIRUJANO = 'cirujano';

    const TIPO_ANESTESIOLOGO = 'anestesiologo';
    const TIPO_ENFERMERA = 'enfermera';
    const TIPO_TECNICO = 'tecnico';
    const ROL_CIRCULANTE = 'circulante';
    //const ROL_INSTRUMESTISTA = 'instrumentista';
    const ROL_INSTRUMENTISTA = 'instrumentista'; 
    const ROL_PRINCIPAL = 'principal'; 
    const ROL_ASISTENTE = 'asistente';




    protected $fillable = [
        'IdReporteCirujano',
        //  'IdProfesional',
        'IdEmpleado',
        'Rol',
        'Tipo',
    ];

    protected $casts = [
        'IdReporteCirujano' => 'integer',
        'IdEmpleado' => 'integer',
    ];

    public function profesional()
    {
        return $this->belongsTo(VEmpleado::class, 'IdEmpleado', 'IdEmpleado')->withDefault();
    }
}
