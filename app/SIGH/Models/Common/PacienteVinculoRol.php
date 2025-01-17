<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class PacienteVinculoRol extends ModelBase {

    protected $table = 'PacienteVinculoRol';

    protected $primaryKey = 'IdVinculoRol';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Activo',
    ];

    const REPRESENTANTE_LEGAL = 'Representante Legal';

    protected $casts = [
        'Activo' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdVinculoRol,
                'text'  => $item->Descripcion
            ];
        });
    }

}
