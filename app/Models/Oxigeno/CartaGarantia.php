<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class CartaGarantia extends Model
{
    protected $table = 'ox_carta_garantia';
    public $timestamps = false;
    protected $fillable = [
        'monto',
        'tipo_acomp',
        'nom_acomp',
        'num_acomp',
        'manometro',
        'frasco_humidificador',
        'flujometro',
        'carro_portable',
        'fecha'
    ];

}
