<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosSeccion extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "FactCatalogoServiciosSeccion";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdServicioSeccion";
    protected $fillable     = [
        "IdServicioSeccion",
        "Codigo",
        "Descripcion",
        "IdServicioSubGrupo"
    ];
}
