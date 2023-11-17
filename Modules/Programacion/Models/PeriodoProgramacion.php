<?php

namespace Modules\Programacion\Models;

use App\Models\ModelSISRRHH;


class PeriodoProgramacion extends ModelSISRRHH
{
    protected $table = 'PeriodoProgramacion'; 
    protected $primaryKey = 'IdPeriodoProgramacion';

    protected $fillable = [
        'Periodo',
        'Mes',
        'FechaInicio',
        'FechaCierre',
        'Abierto'
    ];
    protected $casts = [
        'IdPeriodoProgramacion' => 'integer',
        'FechaInicio' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function saveData($request){        
        $this->Periodo=$request->Periodo;
        $this->Mes=$request->Mes;
        $this->FechaInicio=$request->FechaInicio;
        $this->FechaCierre=$request->FechaCierre;
        $this->Abierto=$request->Abierto;                     
        $this->save();   
        return $this;
    } 
    public function deleteData(){
        return $this->delete();
    }  
    
    
}
