<?php

namespace Modules\SIGA\Models\base;

use Illuminate\Database\Eloquent\Builder;

class OrdenPresupuestoBien extends OrdenPresupuesto
{
    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->where('TIPO_BIEN',  'B');
        });
    }
}
