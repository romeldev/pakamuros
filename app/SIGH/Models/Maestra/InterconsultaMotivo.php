<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class InterconsultaMotivo extends ModelBase {

    protected $table = 'interconsulta_motivos';

    protected $primaryKey = 'IdInterconsultaMotivo';

    public $timestamps = false;

    protected $fillable = [
        // 'IdInterconsultaMotivo',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdInterconsultaMotivo,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
