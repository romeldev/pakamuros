<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class Almacen extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps = false;
    protected $table        = 'alm_almacenes';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'nombre',
        'estado',
        'empleado_id',
        'centro_costo_id',
        'fecha_reg',
        'fecha_act',
    ];

    protected $casts = [
        'estado'          => 'boolean',
        'fecha_reg'       => 'datetime:d-m-Y H:i:s',
        'fecha_act'       => 'datetime:d-m-Y H:i:s',
        'centro_costo_id' => 'integer'
    ];
    /**
     * The responsables that belong to the almacen.
     */
    public function responsables()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany('App\User', "$database.dbo.alm_almacen_responsable", "almacen_id", "empleado_id", "id", "IdEmpleado");
    }
}
