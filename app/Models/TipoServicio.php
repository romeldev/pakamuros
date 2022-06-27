<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoServicio extends Model
{
     /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;

    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'TiposServicio';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdTipoServicio';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';

    public function scopeDisplaySelect($builder)
    {
        return $builder->OrderBY('Descripcion')->get()->transform(function ($item) {
            return [
                'value'           => $item->IdTipoServicio,
                'text'            => $item->Descripcion,
                'color'            => $item->Color,
            ];
        });
    }

    public function scopeOrderByDescripcion($builder)
    {
        return $builder->OrderBy('Descripcion','asc');
    }
}
