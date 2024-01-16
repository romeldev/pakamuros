<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelSIGH;

class MotivoMovimientoHistoria extends ModelSIGH
{
    protected $table = 'MotivosMovimientoHistoria';

    protected $primaryKey = 'IdMotivo';

    protected $fillable = [
        'Descripcion'
    ];

    //protected $casts = []
    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'     => $item->IdMotivo,
                'text'      => $item->Descripcion,
            ];
        });
    }

}
