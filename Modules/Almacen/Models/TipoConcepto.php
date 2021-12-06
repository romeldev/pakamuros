<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class TipoConcepto extends Model
{
    public $timestamps = false;
    protected $table        = 'alm_tipos_concepto';

    protected $casts = [
        'es_entrada'     => 'boolean',
        'es_salida'      => 'boolean',
        'req_solicitud'  => 'boolean',
    ];

    public function scopeNotReqSolicitud($query)
    {
        return $query->where('req_solicitud', false);
    }

    public function scopeDisplaySelect($builder)
    {
        return $builder->get()->transform(function ($item) {
            return [
                'value'           => $item->id,
                'text'            => $item->nombre,
                'es_entrada'      => $item->es_entrada,
                'es_salida'       => $item->es_salida,
                'req_solicitud'   => $item->req_solicitud,
                'text'            => $item->nombre,
            ];
        });
    }
}
