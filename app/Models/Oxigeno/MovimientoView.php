<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class MovimientoView extends Model
{
    protected $table = 'v_ox_movimiento';
    public $incrementing = false;

    protected $fillable = [
        'fecha_hora',
        'fecha_hora_unix'
    ];
}
