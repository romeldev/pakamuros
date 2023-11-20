<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class Departamento extends ModelSISRRHH
{
    protected $table = 'Departamento'; 
    protected $primaryKey = 'IdDepartamento';
    protected $fillable = [
        'Denominacion'        
    ];
    
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDepartamento,
                'text'  => $item->Denominacion
            ];
        });
    }
   
}
