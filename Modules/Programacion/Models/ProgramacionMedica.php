<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSIGH;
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
        'HoraInicio'=>'datetime',
        'HoraFin'=>'datetime',
        'FechaReg'=>'datetime',  
    ];

    public function Servicios(){
        //return $this->belongsTo(Consultorio::class,'IdConsultorio')->withDefault();
        return $this->belongsTo(Consultorio::class,'IdServicio')->withDefault();
    }

    public function Medicos(){
        return $this->belongsTo(Medicos::class,'IdMedico');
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

    
    public function saveData($request){        
        $this->Fecha=$request->Fecha;
        $this->HoraInicio=$request->HoraInicio;
        $this->HoraFin=$request->HoraFin;
        $this->FechaRegistro=now();
        $this->TiempoPromedioAtencion=$request->TiempoPromedioAtencion;
        $this->IdConsultorio=$request->IdConsultorio;        
        $this->IdMedico=$request->IdMedico;
        $this->IdTurno=$request->IdTurno;
        $this->IdPeriodoProgramacion=$request->IdPeriodoProgramacion;
        $this->IdEstadoRegistroProgramacion=$request->IdEstadoRegistroProgramacion;                
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    }  

   
}
