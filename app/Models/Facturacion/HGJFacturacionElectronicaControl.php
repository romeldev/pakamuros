<?php

namespace App\Models\Facturacion;

use Illuminate\Database\Eloquent\Model;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\FactTipoOperacion;
use Modules\Caja\Models\TipoComprobante;
use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;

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

    public function comprobante()
    {
        return $this->belongsTo(CajaComprobantePago::class, 'idComprobantePago')->withDefault();
    }

    public function tipoOperacionModel()
    {
        return $this->belongsTo(FactTipoOperacion::class, 'tipo_operacion');
    }

    public function tipoComprobante()
    {
        return $this->belongsTo(TipoComprobante::class, 'id_tipo_comprobante');
    }

    public function sendInvoice()
    {
        if ($this->enviado && $this->procesado) return;
        $comprobante = CajaComprobantePago::find($this->idComprobantePago);
        if (!$comprobante) {
            $this->ErrorMsg   =  "Comprobante no encontrado";
            $this->save();
        }
        try {
            if ($comprobante->idFarmacia) {
                $objetoFacturador = new IntegracionFacturacionFarmaciaController();
            } else {
                $objetoFacturador = new IntegracionFacturacionController();
            }
            $respuestaJSON = $objetoFacturador->newInvoice($this->idComprobantePago);
            if (gettype($respuestaJSON) === "integer") {
                $respuestaJSON = (string) $respuestaJSON;
            }
            $this->respuesta   = (string) $respuestaJSON;
            $this->enviado     = 1;
            $this->save();
            if (($respuesta = json_decode($respuestaJSON)) && $respuesta->success) {
                $this->procesado     = 1;
            }
            $this->save();
        } catch (\Throwable $th) {
            $this->ErrorMsg   = $th->getMessage();
            $this->save();
            // throw $th;
        }
    }
}
