<?php

namespace App\Models\Inventario;

use Illuminate\Database\Eloquent\Model;

class InvCentroCosto extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps = false;
    const CREATED_AT        = 'fecha_reg';
    const UPDATED_AT        = 'fecha_act';
    protected $table        = 'inv_centros_costo';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'nombre',
        'id_empleado',
        'estado',
    ];
}
