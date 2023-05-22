<?php

namespace App\Models\Mantenimiento;

use Illuminate\Database\Eloquent\Model;

class MServicio extends Model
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

    protected $table = 'm_servicios';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'ser_IdServicio';
    public $incrementing = false;

    // In Laravel 6.0+ make sure to also set $keyType
    protected $keyType = 'string';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv_sigh_sis';

     /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'ser_IdServicio',
        'ser_CodSer',
        'ser_Descripcion',
        'ser_IdTipoServicio',
        'ser_Uci',
        'ser_Hosp',
        'ser_IdEstado',
    ];

    public function arcs01()
    {
        return $this->hasMany('App\Models\Mantenimiento\ARC01','rc01_IdServicio','ser_IdServicio');
    }
}
