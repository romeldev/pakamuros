<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class MovimientoFisico extends Model
{
    protected $table = 'ox_marca';
    public $timestamps = false;
    protected $casts = ['id' => 'string'];
    protected $fillable = [
        'descripcion',
        'estado'
    ];
}
