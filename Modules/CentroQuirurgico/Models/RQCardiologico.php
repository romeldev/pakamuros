<?php

namespace Modules\CentroQuirurgico\Models;

class RQCardiologico extends RQSeguimiento
{

    protected static function booted()
    {
        static::addGlobalScope('RQCariologico', function ($query) {
            $query->where('IdTipo', 1);
        });
    }
}
