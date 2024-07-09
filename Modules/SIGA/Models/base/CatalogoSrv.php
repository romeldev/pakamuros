<?php

namespace Modules\SIGA\Models\base;

use Illuminate\Database\Eloquent\Builder;

class CatalogoSrv extends CatalogoBienServicio
{
    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->where('TIPO_BIEN', 'S');
        });
    }

    public function getCodeConcatAttribute()
    {
        return "$this->GRUPO_BIEN . $this->CLASE_BIEN .  $this->FAMILIA_BIEN .  $this->ITEM_BIEN";
    }
}
