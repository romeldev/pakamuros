<?php

namespace Modules\Programacion\Models;

use App\Models\ModelSIGH;


class PeriodoProgramacion extends ModelSIGH
{
    protected $table = 'PeriodoProgramacion'; 
    protected $primaryKey = 'IdPeriodoProgramacion';

    protected $fillable = [
        'Anio',
        'Mes',
        'FechaInicio',
        'FechaCierre',
        'Abierto',
        'IdUsuarioCrea',
        'IdUsuarioModifica',
        'FechaCrea',
        'FechaModifica',
    ];
    protected $casts = [
        'IdPeriodoProgramacion' => 'integer',
        'FechaInicio' => 'datetime',
        'FechaCierre' => 'datetime',
        'IdUsuarioCrea' => 'integer',
        'IdUsuarioModifica'=> 'integer',
        'FechaCrea' => 'datetime',
        'FechaModifica' => 'datetime'

    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->orderBy('Anio', 'desc')
        ->orderBy('Mes', 'desc')        
        ->get()->transform(function ($item) {
            return [
                'value' => $item->IdPeriodoProgramacion,
                'text'  => $item->AnioMes,
            ];
        });
    }



    public function saveData($request){   
        if($this->IdPeriodoProgramacion==null){
            $this->FechaInicio=now();
            $this->IdUsuarioCrea = userId();
            $this->FechaCrea = now();
        }else{
            $this->IdUsuarioModifica = userId();
            $this->FechaModifica = now();
        }
        
        $this->Anio=explode('-', $request->AnioMes)[0];
        $this->Mes=explode('-', $request->AnioMes)[1];        
        $this->FechaCierre=$request->FechaCierre;
        $this->Abierto=$request->Abierto;                     
        $this->save();   
        return $this;
    } 
    public function getAnioMesAttribute()
    {
        return $this->Anio.'-'.$this->Mes;
    }
    public function deleteData(){
        return $this->delete();
    }  
    
    public function programacionesMedicas()
    {
        return $this->hasMany(ProgramacionMedica::class, 'IdPeriodoProgramacion');
    }
}
