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
        return $query->where('req_solicitud',false);
    }
}

