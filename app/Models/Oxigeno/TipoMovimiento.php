<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class TipoMovimiento extends Model
{
    protected $table = 'ox_tipo_movimiento';
    public $timestamps = false;
    public $incrementing = false;
    protected $fillable = [
        'id',
        'tipo',
        'descripcion',
        'estado'
    ];
}
