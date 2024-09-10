<?php

namespace Modules\ConsultaExterna\Models;

use App\Models\ModelSIGH;
use Modules\Common\Models\Empleado;
use Modules\Programacion\Models\ProgramacionMedica;

class CuposTemp extends ModelSIGH {

    protected $table = 'CuposTemp';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'IdProgramacion',
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'IdEmpleado',
        'NombreEmpleado',
        'Ocupado',
        'FechaRegistro',
        'HoraRegistro'



    ];

    protected $casts = [
        'IdProgramacion' => 'integer',
        'IdEmpleado' => 'integer',
        'IdDepartamento' => 'integer',
        'Fecha' => 'date',
        'FechaRegistro' => 'date',
    ];

    public function programacion()
    {
        return $this->belongsTo(ProgramacionMedica::class, 'IdProgramacion', 'IdProgramacion')->withDefault();
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'IdEmpleado', 'IdEmpleado');
    }

    public function saveData($request){

        $nombreEmpleado = $request->user()->ApellidoPaterno.' '.$request->user()->Nombres;

        $this->IdProgramacion = $request->IdProgramacion;
        $this->Fecha = $request->Fecha;
        $this->HoraInicio = $request->HoraInicio;
        $this->HoraFin = $request->HoraFin;
        $this->IdEmpleado = userId();
        $this->NombreEmpleado = $nombreEmpleado;
        $this->FechaRegistro = now()->format('Y-m-d');
        $this->HoraRegistro = now()->format('H:i');
        $this->save();
    }
}
