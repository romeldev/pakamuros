<?php

namespace App\SIGH\Models\Maestra;

use App\Models\ModelBase;

class MotivoInterconsulta extends ModelBase {

    protected $table = 'motivos_interconsulta';

    protected $primaryKey = 'IdMotivoInterconsulta';

    public $timestamps = false;

    protected $fillable = [
        // 'IdMotivoInterconsulta',
        'Descripcion',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdMotivoInterconsulta,
                'text'  => $item->Descripcion,
            ];
        });
    }
}
