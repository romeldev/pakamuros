<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class IENivel extends ModelSIS {

    protected $table = 'm_IIEE_Nivel';

    protected $primaryKey =  'IdNivel';

    public $incrementing = false;

    protected $fillable = [
        'Nivel',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdNivel,
                'text'  => $item->Nivel
            ];
        });
    }

    public function grados()
    {
        return $this->hasMany(IEGrado::class, 'IdNivel', 'IdNivel');
    }
}
