<?php

namespace Modules\Refcon\Models;

use App\Models\ModelBase;

class EstadoReferencia extends ModelBase {

    protected $table = 'RefEstadosReferencia';

    protected $primaryKey = 'IdEstado';

    public $timestamps = false;

    protected $fillable = [
        'Descripcion',
        'Color',
    ];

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

