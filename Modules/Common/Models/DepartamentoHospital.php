<?php
namespace Modules\Common\Models;
 
use App\Models\ModelSIGH;



class DepartamentoHospital extends ModelSIGH
{
    protected $table = 'DepartamentosHospital';

    protected $primaryKey = 'IdDepartamento';

    protected $fillable = [
        'Nombre',       
    ];
    
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDepartamento,
                'text'  => $item->Nombre,
            ];
        });
    }

   
}
