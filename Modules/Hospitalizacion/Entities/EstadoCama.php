<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class EstadoCama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "EstadosCama";
    protected $primaryKey = "IdEstadoCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion"
    ];
}
