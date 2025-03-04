<?php

namespace App\SIGH\Models\Common;

use App\Models\ModelBase;

class PacienteParentesco extends ModelBase {

    protected $table = 'PacienteParentesco';

    protected $primaryKey = 'IdParentesco';
    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Activo',
    ];

    protected $casts = [
        'Activo' => 'boolean',
    ];

    const PADRE = 'Padre';
    const MADRE = 'Madre';

    const ID_MADRE = 2;
    const ID_PADRE = 1;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdParentesco,
                'text'  => $item->Descripcion
            ];
        });
    }

}
