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

    protected $with = ['subexamenes','parents_id'];


     /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'Descripcion',
        'codigo',
        'Estado',
        'confidencial',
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
        'confidencial'              => 'boolean',
        'ExamenPlantilla_id' => 'integer',
        'IdExamenPlantilla' => 'integer',
        'parent_id' => 'integer',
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
     *//*
    public function subexamenes(){
        return $this->hasMany('App\Models\ExamenPlantilla','ExamenPlantilla_id','IdExamenPlantilla');
    }*/
    /**
     * Get the subexamenes that owns the examen
     */
    public function parents(){
        return $this->belongsToMany('App\Models\ExamenPlantilla', 'plantilla_plantilla', 'child_id', 'parent_id');
    }
    public function parents_id(){
        return $this->belongsToMany('App\Models\ExamenPlantilla', 'plantilla_plantilla', 'child_id', 'parent_id')->ParentsID()->without(['subexamenes','parents_id']);
    }
    public function subexamenes(){
        return $this->belongsToMany('App\Models\ExamenPlantilla', 'plantilla_plantilla', 'parent_id', 'child_id')->without(['subexamenes']);
    }

    public function scopeParentsID($query)
    {
        return $query->select('parent_id');
    }

    public function scopeGetParentsID($query)
    {
        return $this->scopeParentsID($query)->get();
    }

}
