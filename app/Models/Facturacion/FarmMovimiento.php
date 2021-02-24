<?php

namespace App\Models\Facturacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class FarmMovimiento extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "farmMovimiento";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "MovNumero";
    protected $dates        = ["fechaAnulacion", "fechaCreacion"];

    protected $fillable     = [
        "MovNumero",
        "MovTipo",
        "idAlmacenOrigen",
        "idAlmacenDestino",
        "idTipoConcepto",
        "DocumentoIdtipo",
        "DocumentoNumero",
        "Observaciones",
        "Total",
        "idMotivoAnulacion",
        "fechaAnulacion",
        "idUsuarioAnulacion",
        "fechaCreacion",
        "idUsuario",
        "idEstadoMovimiento"
    ];

    public static function movimientoVentas($mov_numero)
    {
        return DB::connection("sqlsrv_sigh")->table("farmMovimientoVentas")
        ->where('movNumero',$mov_numero)
        ->first();
    }
    public static function detallesMovimientoVentas($mov_numero)
    {
        return DB::connection("sqlsrv_sigh")->select("exec FarmMovimientoVentasDetalleSeleccionarPorMovNumero @MovNumero = '$mov_numero', @MovTipo = 'S';");
    }
}
