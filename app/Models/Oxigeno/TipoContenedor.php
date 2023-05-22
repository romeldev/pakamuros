<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class TipoContenedor extends Model
{
    protected $table = 'ox_tipo_contenedor';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = [
        'id',
        'descripcion',
        'produccion',
        'estado',
    ];
}
