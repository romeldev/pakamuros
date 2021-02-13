<?php

namespace App\Models\MigracionTarifario;

use Illuminate\Database\Eloquent\Model;

class FactCatalogoServicios extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "FactCatalogoServicios";
    public $incrementing    = true;
    public $timestamps      = false;
    protected $primaryKey   = "IdProducto";
    protected $fillable     = [
        "IdProducto",
        "Codigo",
        "Nombre",
        "IdServicioGrupo",
        "IdServicioSubGrupo",
        "IdServicioSeccion",
        "IdServicioSubSeccion",
        "IdPartida",
        "IdCentroCosto",
        "CodMINSA",
        "CodMINSAnoActualiza",
        "EsCPT",
        "idOpcs",
        "NombreMINSA",
        "idEstado",
        "codigoSIS",
        "LabResultadoAutomatico",
        "idProveedor",
        "equipoCodigo",
    ];
}
