<?php

namespace Modules\CentroQuirurgico\Models;

class RQOtro extends RQSeguimiento
{

    protected static function booted()
    {
        static::addGlobalScope('RQCariologico', function ($query) {
            $query->where('IdTipo', 1);
        });
    }
}
