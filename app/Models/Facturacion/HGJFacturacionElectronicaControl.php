<?php

namespace App\Models\Facturacion;

use Illuminate\Database\Eloquent\Model;
use Modules\Caja\Models\CajaComprobantePago;
use Modules\Caja\Models\FactTipoOperacion;
use Modules\Caja\Models\TipoComprobante;
use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use Modules\Common\Models\Parametro;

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

    private function processHttpResponse($respuestaJSON)
    {
        if (gettype($respuestaJSON) === "integer") {
            $respuestaJSON = (string) $respuestaJSON;
        }
        $this->respuesta   = (string) $respuestaJSON;
        $this->enviado     = 1;
        $this->save();
        if (($respuesta = json_decode($respuestaJSON)) && $respuesta->success) {
            $this->procesado     = 1;
            $this->save();
        }
    }

    public function sendInvoice()
    {
        if ($this->enviado && $this->procesado) return;
        try {
            if (!$this->comprobante()->exists()) {
                $this->ErrorMsg   =  "Comprobante no encontrado";
                $this->save();
                // throw new \Exception("Comprobante no encontrado");
            }
            $comprobante = $this->comprobante;
            if (isset($this->comprobante->datoAdicional) && $this->id_tipo_comprobante == 2) {
                $this->comprobante->datoAdicional->fact_doc_id_receptor = 6;
                $this->comprobante->datoAdicional->save();
            }
            if ($comprobante->idFarmacia) {
                $objetoFacturador = new IntegracionFacturacionFarmaciaController();
            } else {
                $objetoFacturador = new IntegracionFacturacionController();
            }
            $respuestaJSON = $objetoFacturador->newInvoice($this->idComprobantePago);
            $this->processHttpResponse($respuestaJSON);
        } catch (\Throwable $th) {
            $this->ErrorMsg   = $th->getMessage();
            $this->save();
            throw $th;
        }
    }

    public function requestStatus()
    {
        $key = Parametro::findKey('FACTURACION.TOKEN');
        $endpoint = Parametro::findKey('FACTURACION.URL');
        $url = $endpoint . "documents/status";
        $curl = curl_init();
        $comprobante = $this->comprobante;
        $serie_number = $comprobante->NroSerie . '-' . (int)$comprobante->NroDocumento;
        $json = json_encode([
            "external_id" => null,
            "serie_number" => $serie_number,
        ]);

        curl_setopt_array($curl, array(
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $json,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                "Authorization: Bearer $key"
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $this->processHttpResponse($response);
        return $this;
    }
}
