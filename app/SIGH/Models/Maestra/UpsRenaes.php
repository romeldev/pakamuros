<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelSIGH;

class UpsRenaes extends ModelSIGH {

    protected $table = 'UPSRenaes';

    protected $primaryKey = 'IdUps';

    protected $fillable = [
        'UPS',
        'Descripcion',
        'IdEstado',
    ];

    protected $casts = [
        'IdEstado' => 'integer'
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Codigo.' - '.$item->Descripcion
            ];
        });
    }

    public function getCodigoAttribute()
    {
        return $this->attributes['UPS'];
    }

    public function setCodigoAttribute($value)
    {
        $this->attributes['UPS'] = $value;
    }
}
