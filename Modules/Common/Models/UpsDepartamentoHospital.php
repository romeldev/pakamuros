<?php

namespace Modules\Common\Models;
use App\Models\ModelSIGH;


class UpsDepartamentoHospital extends ModelSIGH
{
  protected $table = 'UpsDepartamentosHospital'; 
    protected $primaryKey = 'IdUpsDepartamentosHospital';
    protected $fillable = [
        'IdUps',
        'IdDepartamentosHospital',
        'Estado',
    ];

    protected $casts = [
        'IdUpsDepartamentosHospital' => 'integer',
        'IdUps' => 'integer',
        'IdDepartamentosHospital' => 'integer',   
    ];
    
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUpsDepartamentosHospital,
                'text'  => $item->NombreUps,
                'IdDepartamentosHospital' => $item->IdDepartamentosHospital,
            ];
        });
    }

    public function DepartamentoHospital(){
        return $this->belongsTo(DepartamentoHospital::class,'IdDepartamentosHospital')->withDefault();
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps');
    }

    public function getNombreUpsAttribute()
    {
        return $this->Ups->Denominacion;
    }

    public function saveData($request){                  
             
        $this->IdUps=$request->IdUps;
        $this->IdDepartamentosHospital=$request->IdDepartamentosHospital;                     
        $this->Estado=$request->Estado;                     
        $this->save();   
        return $this;
    } 

    public function deleteData(){
        return $this->delete();
    }  
    


}
