<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\HistoriaClinica\MotivoMovimientoHistoria;
use App\Models\ModelSIGH;
use App\Models\Paciente;
use App\Models\Atencion;
use App\SIGH\Models\Common\Cita;
use App\User;
use Modules\Programacion\Models\Consultorio;

class MovimientoHistoria extends ModelSIGH
{
    protected $table = 'MovimientosHistoriaClinica';

    protected $primaryKey = 'IdMovimiento';

    protected $fillable = [
        'IdPaciente',
        'FechaMovimiento',
        'IdMotivo',
        'Observacion',
        'IdServicioOrigen',
        'IdServicioDestino',
        'NroFolios',
        'IdEmpleadoArchivo',
        'IdEmpleadoTransporte',
        'IdEmpleadoRecepcion',
        'IdGrupoMovimiento',
        'IdAtencion',
    ];

    protected $casts = [
        'IdPaciente' => 'integer',
        'FechaMovimiento' => 'datetime',
        'IdMotivo' => 'integer',
        'IdServicioOrigen' => 'integer',
        'IdServicioDestino' => 'integer',
        'NroFolios' => 'integer',
        'IdEmpleadoArchivo' => 'integer',
        'IdEmpleadoTransporte' => 'integer',
        'IdEmpleadoRecepcion' => 'integer',
        'IdGrupoMovimiento' => 'integer',
        'IdAtencion' => 'integer',
    ];
    public function motivo()
    {
        return $this->belongsTo(MotivoMovimientoHistoria::class, 'IdMotivo');
    }
    public function cita(){
        return $this->belongsTo(Cita::class, 'IdAtencion','IdAtencion');//->withDefault();
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente');
    }

    public function origen()
    {
        return $this->belongsTo(Consultorio::class, 'IdServicioOrigen');
    }

    public function destino()
    {
        return $this->belongsTo(Consultorio::class, 'IdServicioDestino');
    }

    public function empleadoArchivo()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoArchivo','IdEmpleado');
    }
    public function empleadoTransporte()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoTransporte','IdEmpleado');
    }
    public function empleadoRecepcion()
    {
        return $this->belongsTo(User::class, 'IdEmpleadoRecepcion','IdEmpleado');
    }
    public function atencion(){
        return $this->belongsTo(Atencion::class,'IdAtencion');
    }
    /*public function ultimoMovimiento(){ //all
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente')->latest('IdMovimiento');
    }*/
}
