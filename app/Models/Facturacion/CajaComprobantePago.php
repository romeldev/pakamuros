<?php

namespace App\Models\Facturacion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CajaComprobantePago extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaComprobantesPago";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdComprobantePago";
    protected $dates        = ["FechaCobranza", "fechaEmision"];

    protected $fillable     = [
        "IdComprobantePago",
        "NroSerie",
        "NroDocumento",
        "RazonSocial",
        "RUC",
        "SubTotal",
        "IGV",
        "Total",
        "FechaCobranza",
        "TipoCambio",
        "Observaciones",
        "IdTipoComprobante",
        "IdCuentaAtencion",
        "IdEstadoComprobante",
        "IdGestionCaja",
        "IdTipoPago",
        "IdTipoOrden",
        "Dctos",
        "IdPaciente",
        "IdCajero",
        "idTurno",
        "idCaja",
        "idFormaPago",
        "idFarmacia",
        "Exoneraciones",
        "Adelantos",
        "idTipoFinanciamiento",
        "fechaEmision",
        "DNI",
        "TieneCredito"
    ];

    public static function detalleComprobante($serie, $correlativo)
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaComprobantePagoServiciosPorNroSerieNroDocumentoConexion @NroSerie = '$serie', @NroDocumento='$correlativo';");
    }
    public static function detalleComprobanteFarmacia($serie, $correlativo)
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaComprobantePagoProductosPorNroSerieNroDocumento @NroSerie = '$serie', @NroDocumento='$correlativo';");
    }


}
