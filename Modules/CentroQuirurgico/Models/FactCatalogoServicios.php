<?php

namespace App\Modules\CentroQuirurgico\Models;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServicios extends Model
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

    protected $table = 'FactCatalogoServicios';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdProducto';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';
}
