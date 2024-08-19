<?php

namespace Modules\SIGA\Models\base;

use App\SIGH\Models\Facturacion\CatalogoBienInsumo;
use Illuminate\Database\Eloquent\Builder;

class CatalogoBien extends CatalogoBienServicio
{
    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->where('TIPO_BIEN', 'B');
        });
    }

    public function getCodeConcatAttribute()
    {
        return "$this->GRUPO_BIEN$this->CLASE_BIEN$this->FAMILIA_BIEN$this->ITEM_BIEN";
    }

    public function insumoFarm()
    {
        return $this->hasOne(CatalogoBienInsumo::class, 'CodigoSiga', 'CodeConcat');
    }
}
