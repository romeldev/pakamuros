<?php

namespace App\Models\Mantenimiento;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosPtos extends Model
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

    protected $table = 'FactCatalogoServiciosPtos';

    /**
     * primaryKey
     *
     * @var integer
     * @access protected
     */
    protected $primaryKey = null;

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';

    protected $fillable = ['idPuntoCarga','idProducto','EsPreVenta'];
}
