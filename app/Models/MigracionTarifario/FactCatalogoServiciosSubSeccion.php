<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosSubSeccion extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "FactCatalogoServiciosSubSeccion";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdServicioSubSeccion";
    protected $fillable     = [
        "IdServicioSubSeccion",
        "Codigo",
        "Descripcion",
        "IdServicioSeccion"
    ];
}
