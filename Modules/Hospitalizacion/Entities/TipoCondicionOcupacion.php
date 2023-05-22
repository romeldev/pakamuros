<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class TipoCondicionOcupacion extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "TiposCondicionOcupacion";
    protected $primaryKey = "IdCondicionOcupacion";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Descripcion"
    ];
}
