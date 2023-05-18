<?php

namespace Modules\SIS\Models;

use App\Models\ModelSIS;

class IEGrado extends ModelSIS {

    protected $table = 'm_IIEE_Grado';

    protected $primaryKey =  'IdGrado';

    public $incrementing = false;

    protected $fillable = [
        'IdNivel',
        'Grado',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdGrado,
                'text'  => $item->Grado,
                'IdNivel'  => (int) $item->IdNivel,
            ];
        });
    }

    public function nivel()
    {
        return $this->belongsTo(IENivel::class, 'IdNivel', 'IdNivel');
    }
}
