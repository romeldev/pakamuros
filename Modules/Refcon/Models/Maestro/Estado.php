<?php

namespace Modules\Refcon\Models\Maestro;

class Estado extends _ModelMaestroRefcon {

    protected $table = 'RefEstados';

    protected $primaryKey = 'IdEstado';

    protected $keyType = 'int';

    public $incrementing = true;

    protected $fillable = [
        'Descripcion',
        'Color',
        'Tipo',
    ];

    protected $casts = [];

    const BAJA = 0;
    const REGISTRADO = 1;
    const PENDIENTE = 2;	
    const ACEPTADO = 3;	
    const RECHAZADO = 4;	
    const RECIBIDO = 5;
    const CITADO = 7;
    const CONTRAREFERIDO = 8;
    const OBSERVADO = 9;

    const LOCAL = 10;

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value' => $item->IdEstado,
                'text'  => $item->Descripcion,
            ];
        });
    }
}

