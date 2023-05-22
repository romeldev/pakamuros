<?php

namespace Modules\Almacen\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $dateFormat   = 'd-m-Y H:i:s';
    public $timestamps = false;
    protected $table        = 'alm_productos';

    /**
     * Atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'id',
        'SEC_EJEC',
        'TIPO_BIEN',
        'GRUPO_BIEN',
        'CLASE_BIEN',
        'FAMILIA_BIEN',
        'ITEM_BIEN',
        'nombre',
        'marca_id',
        'unidad_medida_id',
        'fecha_reg',
        'fecha_act',
    ];

    protected $casts = [
        'fecha_reg'       => 'datetime:d-m-Y H:i:s',
        'fecha_act'       => 'datetime:d-m-Y H:i:s',
    ];
}

