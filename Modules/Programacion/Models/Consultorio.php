<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class Consultorio extends ModelSISRRHH
{
    protected $table = 'Consultorio'; 
    protected $primaryKey = 'IdConsultorio';
    protected $fillable = [
        'Denominacion',
        'IdServicio'
    ];

    protected $casts = [
        'IdConsultorio' => 'integer',
        'IdServicio' => 'integer',        
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdConsultorio,
                'text'  => $item->Denominacion,
                'IdServicio'  => $item->IdServicio,
            ];
        });
    } 

    public function Servicio(){
        return $this->belongsTo(Servicio::class,'IdServicio');
    }


}
    
    
