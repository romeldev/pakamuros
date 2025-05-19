<?php

namespace Modules\Imagenologia\Models;

use App\SIGH\Models\Common\Atencion;


class AtencionImagenologia extends Atencion {


    protected static function booted()
    {
        static::addGlobalScope('Imagenologia', function ($query) {
            $query->whereHas('ServicioIngreso', function($q){
                $q->where('EsImagenologia', true);
            });
        });
    }

}