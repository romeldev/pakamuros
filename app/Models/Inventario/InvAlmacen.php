<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;

class InvAlmacen extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    const CREATED_AT        = 'fecha_reg';
    const UPDATED_AT        = 'fecha_act';
    protected $table        = 'inv_almacenes';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'nombre',
        'estado',
        'id_empleado',
        'fecha_act',
    ];
}
