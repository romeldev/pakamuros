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

    protected $with = ['subexamenes'];


     /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'Descripcion',
        'Estado',
        'IdAreaLaboratorio',
        'ExamenPlantilla_id',
        'child',
        'prioridad',
        'custom_view'
    ];

        /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'child'              => 'boolean',
        'ExamenPlantilla_id' => 'integer',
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

    /**
     * Get the subexamenes that owns the examen
     */
    public function subexamenes(){
        return $this->hasMany('App\Models\ExamenPlantilla','ExamenPlantilla_id','IdExamenPlantilla');
    }

}
