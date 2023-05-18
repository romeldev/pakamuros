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
                'value' => $item->UPS,
                'text'  => $item->UPS.' - '.$item->Descripcion
            ];
        });
    }
}
