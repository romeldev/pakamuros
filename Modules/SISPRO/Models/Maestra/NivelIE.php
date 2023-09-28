<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class NivelIE extends ModelSISPRO
{
    protected $table = 'm_niveles_ie';

    protected $primaryKey =  'IdNivel';

    protected $fillable = [
        'Descripcion'
    ];

    public function grados()
    {
        return $this->hasMany(GradoIE::class, 'IdNivel', 'IdNivel');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdNivel,
                'text'  => $item->Descripcion
            ];
        });
    }
}
