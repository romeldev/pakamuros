<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class TipoReceta extends Model
{
    protected $table = 'ox_tipo_receta';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = [
        'id',
        'descripcion',
        'estado'
    ];
}
