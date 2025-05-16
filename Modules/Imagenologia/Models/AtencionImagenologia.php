<?php

namespace Modules\Imagenologia\Models;

use App\SIGH\Models\Common\Atencion;


class AtencionImagenologia extends Atencion {


    protected static function booted()
    {
        static::addGlobalScope('Imagenologia', function ($query) {
            $query->where('IdServicioIngreso',);
        });
    }

}