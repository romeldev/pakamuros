<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class EspecialidadCE extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "EspecialidadCE";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdEspecialidadCE";
    protected $fillable     = [
        "IdEspecialidadCE",
        "IdEspecialidad",
        "TiempoPromediAtencion",
        "IdProductoConsulta",
        "IdProductoInterconsulta",
    ];
}
