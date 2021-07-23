<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class MovimientoContenedor extends Model
{
    protected $table = 'ox_movimientos_contenedor';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha_reg', 'fecha_traslado'];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'fecha_reg' => 'datetime:d-m-Y h:i A',
        'fecha_traslado' => 'datetime:d-m-Y h:i A',
    ];
}
