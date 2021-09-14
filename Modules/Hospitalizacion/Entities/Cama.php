<?php

namespace Modules\Hospitalizacion\Entities;

use Illuminate\Database\Eloquent\Model;

class Cama extends Model
{
    protected $connection = 'sqlsrv_sigh';
    protected $table = "Camas";
    protected $primaryKey = "IdCama";
    public $timestamps = false;
    public $incrementing = true;
    protected $fillable = [
        "Codigo",
        "IdServicioPropietario",
        "IdServicioUbicacionActual",
        "IdTiposCama",
        "IdCondicionOcupacion",
        "IdEstadoCama",
        "IdPaciente",
        "X",
        "Y",
        "CodigoFisico",
        "EsVirtual"
    ];


}
