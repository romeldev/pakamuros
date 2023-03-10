<?php

namespace App\Models\Facturacion;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\Farmacia\FarmTipoConcepto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;

class FarmMovimiento extends Model
{
    use Compoships;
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

    protected $casts = [
        "fechaCreacion" => "datetime",
    ];

    public static function movimientoVentas($mov_numero)
    {
        return DB::connection("sqlsrv_sigh")->table("farmMovimientoVentas")
            ->where('movNumero', $mov_numero)
            ->first();
    }
    public static function detallesMovimientoVentas($mov_numero)
    {
        return DB::connection("sqlsrv_sigh")->select("exec FarmMovimientoVentasDetalleSeleccionarPorMovNumero @MovNumero = '$mov_numero', @MovTipo = 'S';");
    }

    public function venta()
    {
        return $this->belongsTo(FarmMovimientoVenta::class, ['MovNumero', 'MovTipo'], ['movNumero', 'movTipo']);
    }

    public function notaIngreso()
    {
        return $this->belongsTo(FarmMovimientoNotaIngreso::class, ['MovNumero', 'MovTipo'], ['MovNumero', 'MovTipo']);
    }

    public function tipoConcepto()
    {
        return $this->belongsTo(FarmTipoConcepto::class, 'idTipoConcepto', 'idTipoConcepto');
    }

    public function origen()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacenOrigen', 'idAlmacen');
    }

    public function destino()
    {
        return $this->belongsTo(FarmAlmacen::class, 'idAlmacenDestino', 'idAlmacen');
    }
}
