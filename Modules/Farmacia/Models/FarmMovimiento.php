<?php

namespace Modules\Farmacia\Models;

use App\Models\Farmacia\FarmAlmacen;
use App\Models\Farmacia\FarmTipoConcepto;
use App\Models\ModelSIGH;
use App\User;
use Illuminate\Support\Facades\DB;
use Awobaz\Compoships\Compoships;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Farmacia\Models\EstadoMovimiento;
use Modules\Farmacia\Models\TipoDocumento;

class FarmMovimiento extends ModelSIGH
{
    use Compoships;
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
        "idAlmacenOrigen" => "integer",
        "idTipoConcepto" => "integer",
        "idAlmacenDestino" => "integer",
        "DocumentoIdtipo" => "integer",
        "idMotivoAnulacion" => "integer",
        "idUsuarioAnulacion" => "integer",
        "idUsuario" => "integer",
        "idEstadoMovimiento" => "integer",
        "fechaCreacion" => "datetime",
        "Total" => "float",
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

    public function estado(){
        return $this->belongsTo(EstadoMovimiento::class, 'idEstadoMovimiento', 'idEstadoMovimiento');
    }

    public function empleado()
    {
        return $this->belongsTo(User::class, 'idUsuario', 'IdEmpleado');
    }

    public function tipoDocumento() : BelongsTo
    {
        return $this->belongsTo(TipoDocumento::class, 'DocumentoIdtipo', 'idTipoDocumento');
    }
}
