<?php

namespace Modules\Inventario\Models;

use Illuminate\Database\Eloquent\Model;

class Almacen extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps = false;
    protected $table        = 'inv_almacenes';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'nombre',
        'estado',
        'id_empleado',
        'id_centro_costo',
        'fecha_reg',
        'fecha_act',
    ];

    protected $casts = [
        'estado'          => 'boolean',
        'fecha_reg'       => 'datetime:d-m-Y H:i:s',
        'fecha_act'       => 'datetime:d-m-Y H:i:s',
        'id_centro_costo' => 'integer'
    ];
    /**
     * The responsables that belong to the almacen.
     */
    public function responsables()
    {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany('App\User', "$database.dbo.inv_almacen_responsable", "id_almacen", "id_empleado", "id", "IdEmpleado");
    }
}
