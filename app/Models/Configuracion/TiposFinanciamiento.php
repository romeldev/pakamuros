<?php

namespace App\Models\Configuracion;

use Illuminate\Database\Eloquent\Model;

class TiposFinanciamiento extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "TiposFinanciamiento";
    public $incrementing    = true;
    public $timestamps      = false;
    protected $primaryKey   = "IdTipoFinanciamiento";
    protected $fillable     = [
        "IdTipoFinanciamiento",
        "Descripcion",
        "esOficina",
        "esSalida",
        "SeIngresPrecios",
        "EsFarmacia",
        "idCajaTiposComprobante",
        "tipoVenta",
        "SeImprimeComprobante",
        "esFuenteFinanciamiento",
        "GeneraPago",
        "idTipoConcepto",
        "PorcPrecio"
    ];
}
