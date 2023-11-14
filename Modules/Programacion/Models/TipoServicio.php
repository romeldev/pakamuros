<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class TipoServicio extends ModelSISRRHH
{
    protected $table = 'TipoServicio'; 
    protected $primaryKey = 'IdTipoServicio';
    protected $fillable = [
        'Descripcion',
        'Abreviatura',
        'Color'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoServicio,
                'text'  => $item->Descripcion
            ];
        });
    }
    
    
}
