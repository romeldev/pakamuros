<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoSolicitud extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps      = false;
    protected $table        = 'alm_estados_solicitud';


    protected $casts = [
        'is_option'     => 'boolean',
        'is_discharge'  => 'boolean',
    ];
}
