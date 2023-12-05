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
                'value' => $item->IdUps,
                'text'  => $item->NombreUps,
                'IdDepartamento' => $item->IdDepartamento,
            ];
        });
    }

    public function DepartamentosHospital(){
        return $this->belongsTo(DepartamentosHospital::class,'IdDepartamento');
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps');
    }

    public function getNombreUpsAttribute()
    {
        return $this->Ups->Denominacion;
    }


}
