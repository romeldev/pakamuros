<?php

namespace App\Models\Facturacion;
use Illuminate\Database\Eloquent\Model;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\FactTipoOperacion;
use Modules\Caja\Models\TipoComprobante;

class HGJFacturacionElectronicaControl extends Model
{
    protected $table        = "SISJAEN.dbo.HGJ_FACTURACION_ELECTRONICA_CONTROL";
    protected $connection   = "sqlsrv";
    public $timestamps      = false;
    protected $primaryKey   = "id";
    protected $dates        = ["fecha"];

    protected $fillable     = [
        "id",
        "id_tipo_comprobante",
        "idComprobantePago",
        "tipo_operacion",
        "fecha",
        "enviado",
        "procesado",
        "origen",
        "respuesta",
        "IdDevolucion",
        "ErrorMsg",
    ];

    protected $casts = [
        "id" => "integer",
        "idComprobantePago" => "integer",
        "enviado" => "boolean",
        "fecha" => "datetime",
        "procesado" => "boolean",
        "IdDevolucion" => "integer",
    ];

    public function scopePendiente($query)
    {
        return $query->where('enviado', 0)->orderBy('id', 'asc');
    }

    public function scopePorProcesar($query)
    {
        return $query->where('procesado', 0);
    }

    public function setFechaAttribute($value)
    {
        $this->attributes['fecha'] = date('d-m-Y H:i:s', strtotime($value));
    }

    public function getRespuestaAttribute($value)
    {
        return json_decode($value);
    }

    public function comprobante() {
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago')->withDefault();
    }

    public function tipoOperacionModel() {
        return $this->belongsTo(FactTipoOperacion::class, 'tipo_operacion');
    }

    public function tipoComprobante() {
        return $this->belongsTo(TipoComprobante::class, 'id_tipo_comprobante');
    }
}
