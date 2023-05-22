<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class TipoInterconsulta extends ModelBase {

    protected $table = 'tipos_interconsulta';

    protected $primaryKey = 'IdTipoInterconsulta';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdTipoInterconsulta,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
