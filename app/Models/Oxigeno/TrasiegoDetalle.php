<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class TrasiegoDetalle extends Model
{
    protected $table = 'ox_trasiego_detalle';
    public $timestamps = false;
    public $incrementing = true;
    protected $dates = ['fecha'];
    protected $with = ['contenedor'];
    protected $fillable = [
        'id_contenedor',
        'anterior_litros',
        'actual_litros',
        'cantidad_litros',
    ];



    public function contenedor()
    {
        return $this->belongsTo('App\Models\Oxigeno\Contenedor', 'id_contenedor', 'id');
    }
}
