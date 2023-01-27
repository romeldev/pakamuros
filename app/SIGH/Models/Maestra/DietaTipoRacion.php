<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class DietaTipoRacion extends ModelBase {

    protected $table = 'dieta_tipo_raciones';

    protected $primaryKey = 'IdDietaTipoRacion';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDietaTipoRacion,
                'text'  => $item->Descripcion
            ];
        });
    }
}
