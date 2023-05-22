<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class TipoAlta extends Model
{
    /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;
    protected $table = 'TiposAlta';
    protected $primaryKey = 'IdTipoAlta';
    protected $connection = 'sqlsrv_sigh';


    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBY('Descripcion')->get()->transform(function ($item) {
            return [
                'value'           => $item->IdTipoAlta,
                'text'            => $item->Descripcion,
            ];
        });
    }
}
