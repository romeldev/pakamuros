<?php

namespace Modules\Almacen\Models\SIGA;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class UnidadMedida extends Model
{
    protected $connection   = "sqlsrv_siga";
    protected $dateFormat   = 'd-m-Y H:i:s';
    public    $timestamps   = false;
    protected $table        = 'unidad_medida';
    protected $primaryKey   = 'UNIDAD_MEDIDA';
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::addGlobalScope('isActivo', function (Builder $builder) {
            $builder->where('ESTADO', '=', 'A');
        });
    }

    public function scopeOrdered($builder)
    {
        $builder->OrderBy('NOMBRE','ASC');
    }
}
