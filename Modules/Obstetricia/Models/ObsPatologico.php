<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;

class ObsPatologico extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsPatologicos';

    protected $primaryKey = 'IdPatologico';

    public $timestamps = false;


    protected $fillable = [
        'IdAtencion',
        'Hipertension',
        'Diabetes',
        'Tuberculosis',
        'Convulsiones',
        'Varices',
        'TransSangui',
        'Alergias',
        'Hepatitis',
        'Hoapitalizaciones',
        'IntervencionesQX',
        'Otros',
        'FechaRegistro',
        'IdPaciente',
        'IdResponsable'
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',
        'IdResponsable' => 'integer',
        'FechaRegistro' => 'datetime',

    ];

    public function atencion()
    {
        return $this->belongsTo(Atencion::class, 'IdAtencion', 'IdAtencion');
    }
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }
       public function responsable()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }
}
