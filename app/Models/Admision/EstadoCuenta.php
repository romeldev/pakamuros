<?php

namespace App\Models\Admision;

use Illuminate\Database\Eloquent\Model;

class EstadoCuenta extends Model
{
    /**
     * Indica si el modelo tiene marcas de tiempo.
     *
     * @var bool
     */

    public $timestamps = false;
    protected $table = 'EstadosCuenta';
    protected $primaryKey = 'IdEstado';
    protected $connection = 'sqlsrv_sigh';
}
