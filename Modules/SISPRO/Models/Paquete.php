<?php

namespace Modules\SISPRO\Models;

use App\Events\GenericEvent;
use App\Models\ModelSISPRO;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use Modules\SISPRO\Http\Resources\ResumenResource;
use Modules\SISPRO\Models\Maestra\EstadoPaquete;
use Modules\SISPRO\Models\Maestra\EstadoEnvio;
use Modules\SISPRO\Models\Maestra\PasoSemaforo;

use Illuminate\Support\Facades\Http;


class Paquete extends ModelSISPRO {

    protected $table = 'paquetes';

    protected $primaryKey =  'IdResumen';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'IdResumen',

        'IdEstadoEnvio',
        'Nombre',
        'Respuesta',
        'PaqueteId',

        'IdEstado',

        'PasoId',
        'PasoDescripcion',
        'PasoEstado',
        'AteCargadas',
        'AteDuplicadas',
        'AteConsolidadas',
        'AteObservadas',
        'AteProduccion',
        'Observaciones',


        'FechaConsulta'
    ];

    protected $casts = [
        'IdEstadoEnvio' => 'integer',
        'IdEstado' => 'integer',
        'Observaciones' => 'array',
        'FechaEnvio' => 'datetime',
        'FechaConsulta' => 'datetime',
    ];


    public function semaforo()
    {
        return $this->belongsTo(PasoSemaforo::class, 'PasoId', 'IdPaso');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoPaquete::class, 'IdEstado', 'IdEstado');
    }

    public function estadoEnvio()
    {
        return $this->belongsTo(EstadoEnvio::class, 'IdEstadoEnvio', 'IdEstado');
    }

    public function fuaResumen()
    {
        return $this->belongsTo(FuaResumen::class, 'IdResumen', 'IdResumen');
    }

    public function enviar()
    {
        if($this->IdEstadoEnvio!=EstadoEnvio::PENDIENTE){
            throw new \Exception("Error: el paquete ya registro envio previamente", 1);
        }

        $packPath = storage_path("app/fua/{$this->FuaResumen->NombrePaquete}");
        $fileContents = base64_encode(file_get_contents($packPath));

        $body = view('sispro::soap.registro_fua_batch', [
            'canal' => env('SIS_CANAL'),
            'usuario' => env('SIS_USUARIO'),
            'autorizacion' => env('SIS_AUTORIZACION'),
            'nombreZip' => $this->FuaResumen->NombrePaquete,
            'dataZip' => $fileContents,
        ])->render();

        $url = env('SIS_WEBSERVICE', 'http://pruebaws01.sis.gob.pe/cxf/esb/negocio/registroFuaBatch/v2/');

        $response = Http::withHeaders([
            'content-type' => 'text/xml; charset=utf-8',
        ])->withBody(
            $body, 'text/xml'
        )->post($url);

        if($response->status()==200){
            $xmlResponse = str_replace('soap:', '', $response->body());

            $xmlObject = simplexml_load_string($xmlResponse);
            $json = json_encode($xmlObject);
            $response = json_decode($json, true);
            $data = $response['Body']['registrarFuaResponse']?? null;


            $this->IdEstadoEnvio = $data['codigo'];
            $this->Nombre = $data['paqueteNombre']?? null;
            $this->Respuesta = $data['respuesta']?? null;
            $this->PaqueteId = $data['paqueteId']?? null;
            $this->FechaEnvio = now();
            $this->save();

            $data = new ResumenResource($this->fuaResumen);
            GenericEvent::dispatch('auth', 'paquete-consultado', $data);
        }
    }

    public function consultar()
    {
        $body = view('sispro::soap.consulta_paquete', [
            'canal' => env('SIS_CANAL'),
            'usuario' => env('SIS_USUARIO'),
            'autorizacion' => env('SIS_AUTORIZACION'),
            'nombrePaquete' => $this->Nombre,
        ])->render();

        $url = env('SIS_WEBSERVICE', 'http://pruebaws01.sis.gob.pe/cxf/esb/negocio/registroFuaBatch/v2/');

        $response = Http::withHeaders([
            'content-type' => 'text/xml; charset=utf-8',
        ])->withBody(
            $body, 'text/xml'
        )->post($url);

        if($response->status()==200){
            $xmlResponse = str_replace('soap:', '', $response->body());
            $xmlObject = simplexml_load_string($xmlResponse);
            $json = json_encode($xmlObject);
            $response = json_decode($json, true);
            $data = $response['Body']['consultarPaqueteResponse']?? null;

            $estadoPaquete = EstadoPaquete::firstWhere('Descripcion', $data['paqueteEstado']);

            $pasoId = $data['pasoDescripcion']? explode('.', $data['pasoDescripcion'])[0]?? null: null;

            $this->IdEstado = $estadoPaquete->IdEstado;

            $this->PasoId = $pasoId;
            $this->PasoDescripcion = $data['pasoDescripcion']?? null;
            $this->PasoEstado = $data['pasoEstado']?? null;
            $this->AteCargadas = $data['ateCargadas']?? null;
            $this->AteDuplicadas = $data['ateDuplicadas']?? null;
            $this->AteConsolidadas = $data['ateConsolidadas']?? null;
            $this->AteObservadas = $data['ateObservadas']?? null;
            $this->AteProduccion = $data['ateProduccion']?? null;
            $this->Observaciones = $data['observaciones']?? null;
            $this->FechaConsulta = now();
            $this->save();

            $data = new ResumenResource($this->fuaResumen);
            GenericEvent::dispatch('auth', 'paquete-consultado', $data);
        }
    }
}
