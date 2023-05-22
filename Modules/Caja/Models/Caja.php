<?php

namespace Modules\Caja\Models;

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

    protected $casts = [
        "IdCaja" => "integer",
        "idTipoComprobante" => "integer",
        "idPartida" => "integer",
        "idCentroCosto" => "integer",
        "IdTipoComprobante2" => "integer"
    ];

    public function scopeDisplaySelect($query)
    {
        return $query->orderBy('Descripcion', 'ASC')->get()->transform( function($row) {
            return [
                'value' => $row->IdCaja,
                'text' => $row->Descripcion
            ];
        });
    }

    public static function listarTodas()
    {
        return DB::connection("sqlsrv_sigh")->select("exec CajaCajaSeleccionarTodos");
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class, 'IdCaja');
    }
}
