<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServiciosGrupo extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "FactCatalogoServiciosGrupo";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdServicioGrupo";
    protected $fillable     = [
        'IdServicioGrupo',
        'Codigo',
        'Descripcion'
    ];
}
