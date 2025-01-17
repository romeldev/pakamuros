<?php

namespace Modules\Refcon\Models\Maestro;

class Servicio extends _ModelMaestroRefcon {

    protected $table = 'RefServiciosV';

    protected $primaryKey = 'IdProducto';

    public $timestamps = false;

    protected $fillable = [
        'Codigo',
        'Nombre',
        'CodigoCpt',
    ];

    protected $casts = [
        'Nombre' => 'string',
    ];

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdProducto,
                'text'  => $item->Codigo.' - '.$item->Nombre,
            ];
        });
    }
}

