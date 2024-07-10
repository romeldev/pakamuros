<?php

namespace Modules\SIGA\Models\base;

use Illuminate\Database\Eloquent\Builder;

class UnidadMedida extends CatalogoBienServicio
{
    protected $connection   = "siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'unidad_medida';
    protected $primaryKey   = 'UNIDAD_MEDIDA';

    protected static function booted()
    {
        static::addGlobalScope('isbien', function (Builder $builder) {
            $builder->where('TIPO_BIEN', 'B');
        });
    }

    public function getCodeConcatAttribute()
    {
        return "$this->GRUPO_BIEN . $this->CLASE_BIEN .  $this->FAMILIA_BIEN .  $this->ITEM_BIEN";
    }
}
