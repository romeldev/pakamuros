<?php

namespace Modules\Refcon\Models\Maestro;

class Seguro extends _ModelMaestroRefcon {

    protected $table = 'RefSeguros';

    protected $primaryKey = 'IdSeguro';

    protected $keyType = 'int';

    public $incrementing = true;

    protected $fillable = [
        'Codigo',
        'Descripcion',
        'CodigoFinanciador',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion,
                'CodigoFinanciador'  => $item->CodigoFinanciador,
            ];
        });
    }
}

