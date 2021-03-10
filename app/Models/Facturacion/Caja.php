<?php

namespace App\Models\Facturacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Caja extends Model
{
    protected $connection   = "sqlsrv_sigh";
    protected $table        = "CajaCaja";
    public $incrementing    = false;
    public $timestamps      = false;
    protected $primaryKey   = "IdCaja";

    protected $fillable     = [
        "IdCaja",
        "Codigo",
        "Descripcion",
        "loginPC",
        "ImpresoraDefault",
        "Impresora2",
        "idTipoComprobante",
        "SerieImpresoraDefault",
        "SerieImpresora2",
        "idPartida",
        "idCentroCosto",
        "FormatoImpDefaultCinta",
        "FormatoImp2Cinta",
        "IdTipoComprobante2"
    ];

    public static function listarTodas()
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaCajaSeleccionarTodos ");
    }
}
