<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;



class TipoHorario extends ModelSISRRHH
{
    protected $table = 'TipoHorario'; 
    protected $primaryKey = 'IdTipoHorario';
    protected $fillable = [
        'Codigo',
        'Horario'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoHorario,
                'text'  => $item->Horario
            ];
        });
    }
    
    
}
