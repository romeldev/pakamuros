<?php

namespace Modules\ArchivoClinico\Models;

use App\Models\ModelBase;

class MotivoHCNoUbicada extends ModelBase
{
    protected $table = 'arch_motivos_hc_no_ubicada';

    protected $fillable = [
        'descripcion',
        "empleado_id"
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBy('descripcion')->get()
            ->transform(function ($item) {
                return [
                    'value' => $item->id,
                    'text'  => $item->descripcion,
                ];
            });
    }

}
