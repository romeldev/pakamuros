<?php

namespace Modules\Refcon\Models\Maestro;

class Diagnostico extends _ModelMaestroRefcon {

    protected $table = 'RefDiagnosticosV';

    protected $primaryKey = 'IdDiagnostico';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'CodigoSis',
        'CodigoSinPto',
        'CodigoHis',
        'Descripcion',
    ];

    protected $casts = [
        'Descripcion' => 'string',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdDiagnostico,
                'text'  => $item->Codigo.' - '.$item->Descripcion,
            ];
        });
    }
}

