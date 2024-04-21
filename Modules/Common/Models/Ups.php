<?php

namespace Modules\Common\Models;

use App\Models\ModelSIGH;


class Ups extends ModelSIGH
{
    protected $table = 'Ups';
    
    protected $primaryKey = 'IdUps';

    protected $fillable = [
        'Denominacion',
        'CodigoSuSalud'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdUps,
                'text'  => $item->Denominacion
            ];
        });
    }

    public function getCodigoAttribute()
    {
        return $this->CodigoSuSalud;
    }

    public function getDescripcionAttribute()
    {
        return $this->Denominacion;
    }
 
}
