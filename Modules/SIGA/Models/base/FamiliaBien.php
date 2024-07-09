<?php

namespace Modules\SIGA\Models\base;

use Illuminate\Database\Eloquent\Builder;

class FamiliaBien extends FamiliaBienSrv
{
    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->where('tipo_bien',  'B');
        });
    }
}
