<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;

class ProgramacionAsistencial extends ModelSISRRHH
{
    protected $table = 'ProgramacionAsistencial'; 
    protected $primaryKey = 'IdProgramacionAsistencial';
    protected $fillable = [
        'Fecha',
        'HoraInicio',
        'HoraFin',
        'FechaRegistro',
        'TiempoPromedioAtencion',
        'IdConsultorio',
        'IdMedico',
        'IdTurno',
        'IdPeriodoProgramacion',
        'IdEstadosRegistroProgramacion',
    ];
    protected $casts = [
        'IdProgramacionAsistencial' => 'integer',
        'IdConsultorio' => 'integer',
        'IdMedico' => 'integer',
        'IdTurno'=>'integer',       
        'IdPeriodoProgramacion'=>'integer', 
        'IdEstadosRegistroProgramacion'=>'integer',       
        'Fecha'=>'datetime',
        'HoraInicio'=>'datetime',
        'HoraFin'=>'datetime',
        'FechaRegistro'=>'datetime',  
    ];

    public function Consultorio(){
        return $this->belongsTo(Consultorio::class,'IdConsultorio');
    }

    public function Medicos(){
        return $this->belongsTo(Medicos::class,'IdMedico');
    }

    public function Turno(){
        return $this->belongsTo(Turno::class,'IdTurno');
    }

    public function PeriodoProgramacion(){
        return $this->belongsTo(PeriodoProgramacion::class,'IdPeriodoProgramacion');
    }

    public function EstadosRegistroProgramacion(){
        return $this->belongsTo(EstadosRegistroProgramacion::class,'IdEstadosRegistroProgramacion');
    }

   
}
