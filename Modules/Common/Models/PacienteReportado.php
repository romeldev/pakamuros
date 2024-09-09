<?php
namespace Modules\Common\Models;

use App\Models\ModelBase;
use App\SIGH\Models\Common\Empleado;
use App\SIGH\Models\Common\Paciente;

class PacienteReportado extends ModelBase {

    protected $table = "PacientesReportados";

    protected $primaryKey = 'Id';
    public $timestamps      = false;

    protected $fillable = [
        'IdPaciente',
        'Observacion',
        'Respuesta',
        //'Atendido',
        'Estado',
        'IdUsuarioCrea',
        'IdUsuarioAutoriza',
        'IdUsuarioResuelve',
        'FechaRegistro',
        'FechaResolucion',
    ];

    protected $casts  = [
        'IdPaciente'        => 'integer',
        'IdUsuarioCrea'     => 'integer',
        'IdUsuarioAutoriza' => 'integer',
        'IdUsuarioResuelve' => 'integer',
        'FechaRegistro'     => 'datetime',
        'FechaResolucion'   => 'datetime',
        'Estado' => 'integer'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class,'IdPaciente');
    }

    public function usuarioCrea(){
        return $this->belongsTo(Empleado::class,'IdUsuarioCrea','IdEmpleado');
    }

    public function usuarioAutoriza(){
        return $this->belongsTo(Empleado::class,'IdUsuarioAutoriza','IdEmpleado');
    }

    public function usuarioResuelve(){
        return $this->belongsTo(Empleado::class,'IdUsuarioResuelve','IdEmpleado');
    }


    public function saveData($request){

        $this->IdPaciente   = $request->IdPaciente;
        $this->Observacion  = $request->Observacion;
        $this->Respuesta    = $request->Respuesta;
        //$this->Atendido     = $request->Atendido ?? false;
        $this->Estado       = $request->Estado ?? 1;
        if ($this->Id == null) {
            $this->IdUsuarioCrea    = userId();
            $this->FechaRegistro    = now();
        }
        $this->IdUsuarioAutoriza    = $request->IdUsuarioAutoriza;
        $this->IdUsuarioResuelve    = $request->IdUsuarioResuelve;
        $this->FechaResolucion      = $request->FechaResolucion;
        $this->save();
        return $this;
    }
}
