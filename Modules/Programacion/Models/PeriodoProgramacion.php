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
        'Abierto',
    ];
    protected $casts = [
        'IdPeriodoProgramacion' => 'integer',
        'FechaInicio' => 'datetime',
        'FechaCierre' => 'datetime',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdPeriodoProgramacion,
                'text'  => $item->AnioMes,
            ];
        });
    }



    public function saveData($request){   
        if($this->IdPeriodoProgramacion==null){
            $this->FechaInicio=now();
        }
        
        $this->Periodo=explode('-', $request->AnioMes)[0];
        $this->Mes=explode('-', $request->AnioMes)[1];        
        $this->FechaCierre=$request->FechaCierre;
        $this->Abierto=$request->Abierto;                     
        $this->save();   
        return $this;
    } 
    public function getAnioMesAttribute()
    {
        return $this->Periodo.'-'.$this->Mes;
    }
    public function deleteData(){
        return $this->delete();
    }  
    
    
}
