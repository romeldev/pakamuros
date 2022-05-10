<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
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

    protected $table = 'Servicios';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdServicio';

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
    public function especialidad()
    {
        return $this->hasOne('App\Models\Especialidad', 'IdEspecialidad', 'IdEspecialidad')->with('departamentoHospital');
    }
    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class,'IdTipoServicio','IdTipoServicio');
    }
}
