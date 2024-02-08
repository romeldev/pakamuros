<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\ConsultaExterna\Turno;
use Modules\Common\Models\Servicio;
use Modules\Common\Models\Ups;

class ProgramacionMedica extends ModelSIGH
{
    protected $table = 'ProgramacionMedica'; 
    protected $primaryKey = 'IdProgramacion';
    protected $fillable = [
        'IdMedico',
        'IdDepartamento',
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'IdTipoProgramacion',
        'Descripcion',
        'IdTurno',
        'IdEspecialidad',
        'Color',
        'IdServicio',
        'IdTipoServicio',
        'FechaReg',
        'TiempoPromedioAtencion',
        'HoraFinProgramacion',        
        'IdPeriodoProgramacion',
        
    ];
    protected $casts = [
        'IdProgramacionAsistencial' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'IdTurno'=>'integer',       
        'IdPeriodoProgramacion'=>'integer',         
        'Fecha'=>'datetime',    
        'FechaReg'=>'datetime',  
    ];

    public function Servicios(){
        //return $this->belongsTo(Consultorio::class,'IdConsultorio')->withDefault();
        return $this->belongsTo(Consultorio::class,'IdServicio')->withDefault();
    }

    public function Medico(){
        return $this->belongsTo(Medico::class,'IdMedico')->withDefault();
    }

    public function Turno(){
        return $this->belongsTo(Turno::class,'IdTurno');
    }

    public function PeriodoProgramacion(){
        return $this->belongsTo(PeriodoProgramacion::class,'IdPeriodoProgramacion')->withDefault();
    }

    public function Especialidades(){
        return $this->belongsTo(Servicio::class,'IdEspecialidad')->withDefault();
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps')->withDefault();
    }

    public function Citas(){
        return $this->hasMany(Cita::class,'IdProgramacion');
    }

    
    public function saveData($request, $fecha){  
        
        $this->IdMedico=$request->IdMedico;
        $this->IdDepartamento=$request->IdDepartamento;
        $this->Fecha=$fecha;        
        $this->HoraInicio=$request->HoraInicio;
        $this->HoraFin=$request->HoraFin;        
        $this->IdTipoProgramacion=$request->IdTipoProgramacion;
        $this->Descripcion=$request->Descripcion;
        $this->IdTurno=$request->IdTurno;
        $this->IdEspecialidad=$request->IdEspecialidad;
        $this->Color=$request->Color;
        $this->IdServicio=$request->IdServicio;  
        $this->IdTipoServicio=$request->IdTipoServicio;
        $this->FechaReg=now();        
        $this->TiempoPromedioAtencion=$request->TiempoPromedioAtencion;
        $this->HoraFinProgramacion=$request->HoraFinProgramacion;  
        $this->IdPeriodoProgramacion=$request->IdPeriodoProgramacion;        
        $this->save();   
        return $this;
    } 

    public function saveReprogramacion($request, $fecha){  
        
        // Obtener la programación que deseas actualizar
        $programacion = ProgramacionMedica::find($request->IdProgramacion); // $id es el ID de la programación que deseas actualizar

        // Verificar si la programación existe
        if($programacion) {
            // Actualizar los datos de la programación utilizando el método saveData o saveReprogramacion
            //dd($programacion->citas()->get());
            $programacion->saveReprogramacion($request, $fecha); // $request es la solicitud con los datos actualizados y $nuevaFecha es la nueva fecha
            // Alternativamente, puedes usar $programacion->saveData($request, $nuevaFecha);

            // Opcional: Puedes realizar otras operaciones después de guardar los datos, si es necesario

            // Devolver una respuesta o redireccionar según sea necesario
            return response()->json(['message' => 'Datos de programación actualizados correctamente']);
        } else {
            // La programación no fue encontrada, devolver una respuesta de error o manejar la situación según sea necesario
            return response()->json(['message' => 'La programación no fue encontrada'], 404);
        }
        


/*
        $this->IdMedico=$request->IdMedico;
        $this->IdDepartamento=$request->IdDepartamento;
        $this->Fecha=$fecha;        
        $this->HoraInicio=$request->HoraInicio;
        $this->HoraFin=$request->HoraFin;        
        $this->IdTipoProgramacion=$request->IdTipoProgramacion;
        $this->Descripcion=$request->Descripcion;
        $this->IdTurno=$request->IdTurno;
        $this->IdEspecialidad=$request->IdEspecialidad;
        $this->Color=$request->Color;
        $this->IdServicio=$request->IdServicio;  
        $this->IdTipoServicio=$request->IdTipoServicio;
        $this->FechaReg=now();        
        $this->TiempoPromedioAtencion=$request->TiempoPromedioAtencion;
        $this->HoraFinProgramacion=$request->HoraFinProgramacion;  
        $this->IdPeriodoProgramacion=$request->IdPeriodoProgramacion;        
        $this->save();   
        return $this;*/
    } 


    public function deleteData(){        
        return $this->delete();
    }  

   
}
