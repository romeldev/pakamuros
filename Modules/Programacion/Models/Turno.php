<?php

namespace Modules\Programacion\Models;
use App\SIGH\Models\ConsultaExterna\Turno as ConsultaExternaTurno;



class Turno extends ConsultaExternaTurno
{    
    protected $primaryKey = 'IdTurno';
    
    public function saveData($request){        
        $this->Codigo=$request->Codigo;
        $this->Descripcion=$request->Descripcion;
        $this->HoraInicio=$request->HoraInicio;
        $this->HoraFin=$request->HoraFin;
        $this->IdTipoServicio=$request->IdTipoServicio;
        $this->IdEspecialidad=$request->IdEspecialidad;
        $this->IdTipoTurnoRef=$request->IdTipoTurnoRef;
        $this->Pakamuros=$request->Pakamuros;
        $this->save();
         //dd($this->toArray());
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    }   
}
