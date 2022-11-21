<?php

namespace App\Models\Facturacion;
use Illuminate\Database\Eloquent\Model;

class HGJFacturacionElectronicaControl extends Model
{
    protected $table        = "HGJ_FACTURACION_ELECTRONICA_CONTROL";
    protected $connection   = "sqlsrv";
    public $timestamps      = false;
    protected $primaryKey   = "id";
    protected $fillable     = [
        "id",
        "idComprobantePago",
        "tipo_operacion",
        "fecha",
        "enviado",
        "procesado",
        "respuesta"
    ];

    protected $casts = [
        "id" => "integer",
        "idComprobantePago" => "integer",
        "enviado" => "boolean",
        "procesado" => "boolean"
    ];

    public function scopePendiente($query)
    {
        return $query->where('enviado', 0)->orderBy('id', 'asc');
    }

    public function scopePorProcesar($query)
    {
        return $query->where('procesado', 0);
    }
}
