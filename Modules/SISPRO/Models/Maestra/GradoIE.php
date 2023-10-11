<?php

namespace Modules\SISPRO\Models\Maestra;

use App\Models\ModelSISPRO;

class GradoIE extends ModelSISPRO
{
    protected $table = 'm_grados_ie';

    protected $primaryKey =  'IdGrado';

    protected $fillable = [
        'Descripcion',
        'IdNivel',
    ];

    protected $casts = [
        'IdNivel' => 'integer',
    ];

    public function nivel()
    {
        return $this->belongsTo(NivelIe::class, 'IdNivel', 'IdNivel');
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdGrado,
                'text'  => $item->Descripcion,
                'IdNivel'  => $item->IdNivel,
            ];
        });
    }
}
