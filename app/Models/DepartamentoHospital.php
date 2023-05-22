<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartamentoHospital extends Model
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

    protected $table = 'DepartamentosHospital';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdDepartamento';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh';
    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
}
