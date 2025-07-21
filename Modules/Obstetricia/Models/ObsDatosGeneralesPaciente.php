<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;
use App\SIGH\Models\Maestra\Ocupacion;
use App\SIGH\Models\Maestra\GradoInstruccion;

class ObsDatosGeneralesPaciente extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsDatosGeneralesPaciente';

    protected $primaryKey = 'IdDatoGeneralPaciente';

    public $timestamps = false;


    protected $fillable = [
        'IdPaciente',
        'IdResponsable',
        'IdGradoInstruccionPaciente',
        'IdGradoInstruccionPareja',
        'IdTipoOcupacionPaciente',
        'IdTipoOcupacionPareja',
        'EdadPareja',
        'DatosFamiliares',
        'DatosEconomicos',
        'FechaRegistro',

    ];

    protected $casts = [

        'IdPaciente' => 'integer',
        'IdResponsable' => 'integer',
        'IdGradoInstruccionPaciente' => 'integer',
        'IdGradoInstruccionPareja' => 'integer',
        'IdTipoOcupacionPaciente' => 'integer',
        'IdTipoOcupacionPareja' => 'integer',
        'FechaRegistro' => 'datetime',

    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente')->withDefault();
    }
    public function responsable()
    {
        return $this->belongsTo(Empleado::class, 'IdResponsable', 'IdEmpleado')->withDefault();
    }
    public function gradoInstruccionPaciente()
    {
        return $this->belongsTo(GradoInstruccion::class, 'IdGradoInstruccionPaciente', 'IdGradoInstruccion')->withDefault();
    }
    public function gradoInstruccionPareja()
    {
        return $this->belongsTo(GradoInstruccion::class, 'IdGradoInstruccionPareja', 'IdGradoInstruccion')->withDefault();
    }
    public function ocupacionPaciente()
    {
        return $this->belongsTo(Ocupacion::class, 'IdTipoOcupacionPaciente', 'IdTipoOcupacion')->withDefault();
    }
    public function ocupacionPareja()
    {
        return $this->belongsTo(Ocupacion::class, 'IdTipoOcupacionPareja', 'IdTipoOcupacion')->withDefault();
    }
}
