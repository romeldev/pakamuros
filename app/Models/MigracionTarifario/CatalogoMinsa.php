<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class CatalogoMinsa extends Model
{
    protected $table        = "catalogo_minsa";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "nro";
    protected $fillable     = [
        "nro",
        "grupo_cod",
        "grupo_des",
        "seccion_cod",
        "seccion_des",
        "subseccion_cod",
        "subseccion_des",
        "proced_cod",
        "proced_des",
        "migracion_realizada",
    ];
}
