<?php

namespace Modules\Refcon\Models\Maestro;

class Financiador extends _ModelMaestroRefcon {

    protected $table = 'RefFinanciadores';

    protected $fillable = [
        'Descripcion',
    ];

    const SIS = "2";

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->Codigo,
                'text'  => $item->Descripcion,
            ];
        });
    }

    public function tiposSeguro()
    {
        return $this->hasMany(TipoSeguro::class, 'CodigoFinanciador', 'Codigo');
    }
}