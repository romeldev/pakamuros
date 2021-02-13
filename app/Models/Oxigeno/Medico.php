<?php

namespace App\Models\Oxigeno;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = 'v_medicos';
    public $timestamps = false;
    protected $fillable = [
        'id',
        'colegiatura',
        'nombres',
        'nro_documento',
        'cod_colegio',
        'des_colegio'
    ];
}
