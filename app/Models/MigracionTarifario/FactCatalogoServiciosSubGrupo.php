<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosSubGrupo extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "FactCatalogoServiciosSubGrupo";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdServicioSubGrupo";
    protected $fillable     = [
        "IdServicioSubGrupo",
        "Descripcion",
        "IdServicioGrupo",
        "Codigo"
    ];
}
