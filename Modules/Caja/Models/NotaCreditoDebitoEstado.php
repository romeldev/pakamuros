<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class NotaCreditoDebitoEstado extends ModelSIGH
{
    protected $table        = 'NotaCreditoDebitoEstadoNota';
    protected $primaryKey   = 'IdEstado';

    protected $fillable     = [
        'EstadoNota'
    ];

}
