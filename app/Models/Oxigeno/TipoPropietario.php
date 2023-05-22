<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class TipoPropietario extends Model
{
    protected $table = 'ox_tipo_propietario';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = [
        'id',
        'descripcion',
        'estado'
    ];

}
