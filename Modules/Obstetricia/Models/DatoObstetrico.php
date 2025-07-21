<?php

namespace Modules\Obstetricia\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Atencion;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Common\Paciente;

class DatoObstetrico extends ModelBase
{

    use \Awobaz\Compoships\Compoships;

    protected $table = 'DatosObstetricos';

    protected $primaryKey = 'IdDatoObstetrico';

    public $timestamps = false;


    protected $fillable = [
        'IdPaciente',
        'IdAtencion',
        'IdResponsable',
        'IdCondicionMaterna',
        'FechaUltimaMenstruacion',
        'EdadGestacionalSemanas',
        'EdadGestacionalDias',
        'FechaProbableParto',
        'NroPartos',
        'NroCesareas',
        'Gesta',
        'Paridad',
        'FechaUltimaParto',
        'AntecedentesObstetricosImportantes',
        'FechaRegistro'
    ];

    protected $casts = [
        'IdAtencion' => 'integer',
        'IdPaciente' => 'integer',
        'IdResponsable' => 'integer',
        'IdCondicionMaterna' => 'integer',
        'FechaRegistro' => 'datetime',
        'FechaUltimaMenstruacion' => 'datetime',
        'FechaProbableParto' => 'datetime',
        'FechaUltimaParto' => 'datetime',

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
    public function condicionMaterna()
    {
        return $this->belongsTo(ObsCondicionMaterna::class, 'IdCondicionMaterna', 'IdCondicionMaterna')->withDefault();
    }


}
