<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;
use App\SIGH\Models\Maestra\TipoServicio;

/*El servio es un alias vinculado a la tabla especialidades */
class Servicio  extends ModelSIGH
{
    protected $table = 'Especialidades'; 
    protected $primaryKey = 'IdEspecialidad';
    protected $fillable = [
        'Nombre',
        'IdDepartamento',
        'TiempoPromedioAtencion',
        'MedicoNoMedico',
        'IdServicioCatalogo',
        'IdUps',        
        'IdTipoServicio2',
        
    ];
    protected $casts = [
        'IdEspecialidad' => 'integer',
        'IdDepartamento'=>'integer',        
        'IdServicioCatalogo' => 'integer',
        'IdUps'=>'integer',   
        'IdTipoServicio2' => 'integer',   
        'MedicoNoMedico' => 'integer',
        'TiempoPromedioAtencion' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEspecialidad,
                'text'  => $item->Nombre,
                'IdUps'  => $item->IdUps,
                'IdTipoServicio2'  => $item->IdTipoServicio2,
                'IdDepartamento'=>$item->IdDepartamento,
                
            ];
        });
    }

    public function TipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio2')->withDefault();
    }
  
    public function DepartamentoHospital(){
        return $this->belongsTo(DepartamentoHospital::class,'IdDepartamento')->withDefault();;
    }

    public function ServicioCatalogo(){
        return $this->belongsTo(ServicioCatalogo::class,'IdServicioCatalogo')->withDefault();
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps')->withDefault()->withDefault();;
    }

    public function saveData($request){                  
             
        $this->Nombre=$request->Nombre;
        $this->IdDepartamento=$request->IdDepartamento;                     
        $this->TiempoPromedioAtencion=$request->TiempoPromedioAtencion;  
        $this->MedicoNoMedico=$request->MedicoNoMedico;  
        $this->IdServicioCatalogo=$request->IdServicioCatalogo;  
        $this->IdUps=$request->IdUps;                     
        $this->IdTipoServicio2=$request->IdTipoServicio2;                     
        $this->save();   
        return $this;
    } 
    
    public function deleteData(){
        return $this->delete();
    } 

}
