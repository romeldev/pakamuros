<?php

namespace Modules\Maestro\Models;

use App\Models\ModelSIGH;

class TipoSexo extends ModelSIGH {

    protected $table = 'TiposSexo';

    protected $primaryKey = 'IdTipoSexo';

    const MASCULINO = 1;

    const FEMENINO = 2;

    protected $fillable = [
        'Descripcion',
        'IdSexoSis',
        'CodigoHis'
    ];

    protected $casts = [
        'IdTipoSexo' => 'integer',
        'IdSexoSis' => 'integer',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoSexo,
                'text'  => $item->Descripcion
            ];
        });
    }
}
