<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    /**
     * Tabla asociada con el modelo.
     *
     * @var string
     */

    protected $table = 'Log';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdLog';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';

    protected $dateFormat = 'Y-M-d H:i:s';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdLog',
        'Accion',
        'Tabla',
        'IdReferencia',
        'IdEmpleado',
        'Detalle'
    ];

    public static function crear($accion, $tabla, $id_referencia = null, $detalle = null, $id_empleado = null)
    {
        $log = Log::create([
            "Accion" => $accion,
            "Tabla" => $tabla,
            "IdReferencia" => $id_referencia,
            "IdEmpleado" => $id_empleado,
            "Detalle" => $detalle
        ]);
        return $log;
    }
}
