<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamenPlantilla extends Model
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

    protected $table = 'ExamenPlantillas';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdExamenPlantilla';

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
        'Descripcion',
        'Estado',
        'IdAreaLaboratorio'
    ];

    /**
     * Las pruebas que pertenecen a una plantilla.
     */
    public function pruebas()
    {
        return $this->belongsToMany('App\Models\Prueba', 'ExamenPlantillaPrueba', 'IdExamenPlantilla', 'IdPrueba')->Ordered();
    }
    /**
     * Las pruebas que pertenecen a un area.
     */
    public function area()
    {
        return $this->belongsTo('App\Models\Laboratorio\AreaLaboratorio', 'IdAreaLaboratorio', 'IdAreaLaboratorio');
    }


}
