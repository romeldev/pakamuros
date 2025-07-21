<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;

class ObsHabitoNocivo extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsHabitosNocivos';

    protected $primaryKey = 'IdHabitoNocivo';

    public $timestamps = false;


    protected $fillable = [
        'IdAtencion',
        'IdResponsable',
        'IdPaciente',
        'Tabaco',
        'Cafe',
        'Alcohol',
        'Drogas',
        'FechaRegistro',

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
