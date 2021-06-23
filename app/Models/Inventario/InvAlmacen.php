<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;

class InvAlmacen extends Model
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
        'id_ubicacion',
        'fecha_reg',
        'fecha_act',
    ];

    protected $casts = [
        'estado'    => 'boolean',
        'fecha_reg' => 'datetime:d-m-Y H:i:s',
        'fecha_act' => 'datetime:d-m-Y H:i:s',
    ];
}
