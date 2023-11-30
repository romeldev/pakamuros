<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;




class Turno extends ModelSISRRHH
{   
    protected $table = 'Turno'; 
    protected $primaryKey = 'IdTurno';
    protected $fillable = [
        'Codigo',
        'Descripcion',
        'IdTipoTurno',
        'IdTipoHorario',
        'IdTipoServicio',
        'HoraInicio',
        'HoraFin',
        'InicioBreak',
        'FinBreak',        
        'Estado'
    ];
    protected $casts = [
        'IdTipoTurno' => 'integer',
        'IdTipoHorario' => 'integer',
        'IdTipoServicio' => 'integer',
        'HoraInicio'=>'datetime',
        'HoraFin'=>'datetime',
        'InicioBreak'=>'datetime',
        'FinBreak'=>'datetime',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTurno,
                'text'  => $item->Descripcion,
                'IdTipoServicio' => $item->IdTipoServicio,
                'HoraInicio' => $item->HoraInicio,
                'HoraFin' => $item->HoraFin,
            ];
        });
    }

    public function TipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio');
    }
    public function TipoTurno(){
        return $this->belongsTo(TipoTurno::class,'IdTipoTurno');
    }
    public function TipoHorario(){
        return $this->belongsTo(TipoHorario::class,'IdTipoHorario');
    }

    public function saveData($request){        
        $this->Codigo=$request->Codigo;
        $this->Descripcion=$request->Descripcion;
        $this->HoraInicio=$request->HoraInicio;
        $this->HoraFin=$request->HoraFin;
        $this->InicioBreak=$request->InicioBreak;
        $this->FinBreak=$request->FinBreak;        
        $this->Estado=$request->Estado;
        $this->IdTipoServicio=$request->IdTipoServicio;
        $this->IdTipoTurno=$request->IdTipoTurno;
        $this->IdTipoHorario=$request->IdTipoHorario;                
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    }   
}
