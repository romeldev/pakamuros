<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSIGH;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\ConsultaExterna\Turno;
use Modules\Common\Models\Servicio;
use Modules\Common\Models\Ups;
use Modules\Firma\Models\Doc;
use Modules\His\Models\AtencionHis;
use Modules\His\Models\HisAtencion;
use Modules\Reporte\Traits\ReporteHojaHis;

class ProgramacionMedica extends ModelSIGH
{   
    use ReporteHojaHis;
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
        'IdActividad',
        
    ];
    protected $casts = [
        'IdProgramacionAsistencial' => 'integer',
        'IdServicio' => 'integer',
        'IdMedico' => 'integer',
        'IdTurno'=>'integer',       
        'IdPeriodoProgramacion'=>'integer',         
        'Fecha'=>'datetime',    
        'FechaReg'=>'datetime',
        'IdActividad' => 'integer'  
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

    public function docHojaHis()
    {
        return $this->hasOne(Doc::class, 'IdReporte', 'IdProgramacion')
            ->where('TipoReporte', Doc::HOJA_HIS)
            ->withDefault(['TipoReporte' => Doc::HOJA_HIS]);
    }

    public function atencionesHis(){
        return $this->hasManyThrough(
                AtencionHis::class,
                Cita::class,
                'IdProgramacion',
                'IdAtencion',
                'IdProgramacion',
                'IdAtencion'
        );
    }

    public function hisAtenciones(){
        return $this->hasManyThrough(
                HisAtencion::class,
                Cita::class,
                'IdProgramacion',
                'IdAtencion',
                'IdProgramacion',
                'IdAtencion'
        );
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
        $this->IdActividad = $request->IdActividad;        
        $this->save();   
        return $this;
    } 

    public function deleteData(){        
        return $this->delete();
    }  
   
}
