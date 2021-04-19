<?php

namespace App\Models\Laboratorio;

use Illuminate\Database\Eloquent\Model;

class OrdenRecogida extends Model
{
    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'ordenes_recogidas';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'id';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';

    protected $dateFormat = 'd-m-Y H:i:s';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id_orden',
        'tipo_doc',
        'apell_nom',
        'id_empleado',
        'nro_doc',
        'tipo_persona',
    ];
        /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime:d-m-Y h:i A'
    ];
}
