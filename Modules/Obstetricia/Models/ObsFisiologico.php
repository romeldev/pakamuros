<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;

class ObsFisiologico extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'ObsFisiologicos';

    protected $primaryKey = 'IdFisiologico';

    public $timestamps = false;


    protected $fillable = [
        'IdAtencion',
        'Menarquia',
        'RegimenCatamenial',
        'Dismenorrea',
        'Disparunia',
        'Colporragia',
        'PRelacionSexual',
        'ParejaSexual',
        'URelacionSexual',
        'MetodosAnticonceptivos',
        'VacunaAntitetanica',
        'Papanicolau',
        'AtencionPreNatal',
        'EstablecimientoAtencionAPN',
        'ManipEmpirica',
        'IdPaciente',
        'FechaRegistro',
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
