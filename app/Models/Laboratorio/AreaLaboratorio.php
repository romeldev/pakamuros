<?php

namespace App\Models\Laboratorio;

use Illuminate\Database\Eloquent\Model;

class AreaLaboratorio extends Model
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

    protected $table = 'AreasLaboratorio';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdAreaLaboratorio';

    /**
     * Nombre de conexion del modelo.
     *
     * @var string
     */
    protected $connection = 'sqlsrv';

    /**
     * Atributos que no se ocultaran
     */
    protected $hidden = [
        'pivot',
    ];


     /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdAreaLaboratorio',
        'Nombre',
        'Estado',
        'Detalle'
    ];
}
