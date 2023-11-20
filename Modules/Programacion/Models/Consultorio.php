<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class Consultorio extends ModelSISRRHH
{
    protected $table = 'Consultorio'; 
    protected $primaryKey = 'IdConsultorio';
    protected $fillable = [
        'Denominacion',
        'idServicio'
    ];

    protected $casts = [
        'IdConsultorio' => 'integer',
        'idServicio' => 'integer',        
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdConsultorio,
                'text'  => $item->Denominacion
            ];
        });
    } 

    public function Servicio(){
        return $this->belongsTo(Servicio::class,'idServicio');
    }


}
    
    
