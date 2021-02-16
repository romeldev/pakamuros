<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class TrasiegoDetalle extends Model
{
    protected $table = 'ox_trasiego';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha'];
    protected $fillable = [
        'fecha',
        'hora',
        'id_contenedor',
        'anterior_litros',
        'actual_litros',
        'cantidad_litros',
    ];
}
