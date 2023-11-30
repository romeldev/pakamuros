<?php

namespace Modules\Programacion\Models;
use App\Models\ModelSISRRHH;


class Servicio extends ModelSISRRHH
{
    protected $table = 'Servicio'; 
    protected $primaryKey = 'IdServicio';
    protected $fillable = [
        'Denominacion',
        'IdTipoServicio',
        'IdServicioPlantilla',
        'IdUps'        
    ];
    protected $casts = [
        'IdServicio' => 'integer',
        'IdTipoServicio' => 'integer',
        'IdServicioPlantilla' => 'integer',
        'IdUps'=>'integer',       
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdServicio,
                'text'  => $item->Denominacion,
                'IdUps'  => $item->IdUps,
                'IdTipoServicio'  => $item->IdTipoServicio
                
            ];
        });
    }

    public function TipoServicio(){
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio');
    }
    
    public function ServicioPlantilla(){
        return $this->belongsTo(ServicioPlantilla::class,'IdServicioPlantilla');
    }

    public function Ups(){
        return $this->belongsTo(Ups::class,'IdUps');
    }

}
