<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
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

    protected $table = 'Especialidades';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdEspecialidad';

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
    public function departamentoHospital()
    {
        return $this->hasOne('App\Models\DepartamentoHospital', 'IdDepartamento', 'IdDepartamento');
    }
}
