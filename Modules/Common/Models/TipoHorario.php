<?php

namespace Modules\Common\Models;
use App\Models\ModelSIGH;



class TipoHorario extends ModelSIGH
{
    protected $table = 'TipoHorario'; 
    protected $primaryKey = 'IdTipoHorario';
    protected $fillable = [
        'Codigo',
        'Horario'
    ];

    protected $casts = [
        'IdTipoHorario' => 'integer',        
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
