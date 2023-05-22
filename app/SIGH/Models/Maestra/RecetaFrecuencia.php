<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class RecetaFrecuencia extends ModelBase {

    protected $table = 'receta_frecuencias';

    protected $primaryKey = 'IdFrecuencia';

    protected $fillable = [
        'Descripcion',
        'Factor',
        'SeCalcula',
    ];

    protected $casts = [
        'SeCalcula' => 'boolean',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdFrecuencia,
                'text'  => $item->Descripcion
            ];
        });
    }
}
