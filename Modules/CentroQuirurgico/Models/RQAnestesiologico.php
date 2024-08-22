<?php

namespace Modules\CentroQuirurgico\Models;

class RQAnestesiologico extends RQSeguimiento
{

    protected static function booted()
    {
        static::addGlobalScope('RQAnestesiologico', function ($query) {
            $query->where('IdTipo', 2);
        });
    }
}
