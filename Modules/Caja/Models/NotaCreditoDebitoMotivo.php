<?php

namespace Modules\Caja\Models;

use App\Models\ModelSIGH;

class NotaCreditoDebitoMotivo extends ModelSIGH
{
    protected $table        = 'NotaCreditoDebitoMotivo';
    protected $primaryKey   = 'IdMotivo';

    protected $fillable     = [
        'Motivo'
    ];

}
