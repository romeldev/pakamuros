<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Cama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Camas";
    protected $primaryKey = "IdCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $with     = ['estado_cama', 'paciente'];
    protected $appends  = ['servicio_paciente_actual'];
    protected $fillable = [
        "Codigo",
        "IdServicioPropietario",
        "IdServicioUbicacionActual",
        "IdTiposCama",
        "IdCondicionOcupacion",
        "IdEstadoCama",
        "IdPaciente",
        "X",
        "Y",
        "CodigoFisico",
        "EsVirtual"
    ];

    protected $casts = [
        'IdServicioPropietario'     => 'integer',
        'IdServicioUbicacionActual' => 'integer',
        'EsVirtual'                 => 'boolean',
        'IdCondicionOcupacion'      => 'integer',
        'IdPaciente'                => 'integer',
        'IdEstadoCama'              => 'integer',
        'IdTiposCama'               => 'integer',
    ];


    public function estado_cama()
    {
        return $this->hasOne(EstadoCama::class, 'IdEstadoCama', 'IdEstadoCama');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }

    public function getServicioPacienteActualAttribute()
    {
        $atencion = Atencion::where('IdPaciente', $this->IdPaciente)
        ->where('IdTipoServicio', 3)
        ->orderBy('IdAtencion', 'desc')
        ->first();
        return ($atencion)?Servicio::find($atencion->IdServicioEgreso)->Nombre:'';
    }
}
