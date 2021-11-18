<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Examen extends Model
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

    protected $table = 'Examenes';

    /**
     * PrimaryKey asociada con la tabla.
     *
     * @var string
     */

    protected $primaryKey = 'IdExamen';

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

    protected $with = ['subexamenes','empleadoValido','empleadoVerifico','pruebas'];
    protected $appends      = ['fecha_creacion_text','empleado_abrev'];

    protected $orderBy = 'Prioridad';
    protected $orderDirection = 'DESC';


     /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'IdExamen',
        'IdOrdenLaboratorio',
        'IdAreaLaboratorio',
        'Descripcion',
        'Comentarios',
        'FechaValidacion',
        'HoraValidadcion',
        'FechaTomaPrueba',
        'HoraTomaPrueba',
        'TipoMuestra',
        'examen_id',
        'child',
        'prioridad',
        'custom_view',
        'clave_e',
        'empleado_id'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'HoraTomaPrueba' => 'datetime:H:i',
        'child' => 'boolean',
        'examen_id' => 'integer',
        'FechaVerificacion' => 'datetime:d-m-Y h:i A'
    ];

    public function getFechaCreacionTextAttribute()
    {
        return (new Carbon($this->FechaCreacion))->format('Y-m-d H:i:s');
    }

    public function getEmpleadoAbrevAttribute()
    {
        return isset($this->empleado->abreviatura) ?  "EDICIÓN: ".$this->empleado->abreviatura: null;
    }

    /**
     * Las pruebas que pertenecen a un examen.
     */
    public function pruebas()
    {
        return $this->hasMany('App\Models\Prueba', 'IdExamen', 'IdExamen')->Ordered();
    }

    public function areaLaboratorio()
    {
        return $this->belongsTo('App\Models\Laboratorio\AreaLaboratorio','IdAreaLaboratorio','IdAreaLaboratorio');
    }
    public function empleadoValido()
    {
        return $this->belongsTo('App\User','IdEmpleadoValido','IdEmpleado');
    }
    public function empleadoVerifico()
    {
        return $this->belongsTo('App\User','IdEmpleadoVerifico','IdEmpleado');
    }
    public function empleado()
    {
        return $this->belongsTo('App\User','empleado_id','IdEmpleado');
    }
    /**
     * Get the subexamenes that owns the examen
     */
    public function subexamenes(){
        return $this->hasMany('App\Models\Examen','examen_id','IdExamen')->Orderede();
    }
    public function scopeOrderede($query)
    {
        if ($this->orderBy) {
            return $query->orderBy($this->orderBy, $this->orderDirection);
        }

        return $query;
    }

    public function scopeGetOrderede($query)
    {
        return $this->scopeOrdered($query)->get();
    }
    public function scopeCustomView($query)
    {
        return $query->select('Examenes.IdExamen','Examenes.Descripcion','Examenes.custom_view',"Examenes.IdOrdenLaboratorio","Examenes.clave_e")->where("custom_view", "!=",NULL);
    }

    public function scopeGetCustomView($query)
    {
        return $this->scopeCustomView($query)->get();
    }
}
