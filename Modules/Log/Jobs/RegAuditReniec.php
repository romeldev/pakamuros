<?php

namespace Modules\Log\Jobs;

use App\SIGH\Models\Common\Auditoria;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Modules\Common\Models\AuditoriaReniec;

class RegAuditReniec implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $number;
    public $refer;
    public $user;
    public $device;
    public $response;
    public $observation;
    public $payload;
    public $response_code;
    public $requested_at;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($number, $refer, $user, $device, $response, $observation, $payload)
    {
        $this->onQueue('audit');

        $this->number = $number;
        $this->refer = $refer;
        $this->user = $user;
        $this->device = $device;
        $this->response = $response;
        $this->observation = $observation;
        $this->payload = $payload;
        $this->response_code = $response_code;
        $this->requested_at = now()->format('Y-m-d\TH:i:s.vP');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {

            $requested_at = Carbon::parse($this->requested_at);

            ExternalApiStat::create([
                'service_name' => 'reniec',
                'query_type' => 'search_document',
                'document_number' => $number,
                'search_params' => ['nrodoc' => $number],
                'was_successful' => $found,
                'response_code' => $response,
                'error_message' => $observation,
                'requested_at' => $requested_at,
            ]);

            Auditoria::create([
                'Accion' => Auditoria::CONSULTAR,
                'Tabla' => 'CONSULTA RENIEC',
                'IdRegistro' => $this->number,
                'IdEmpleado' => $this->user,
                'Payload' => $this->payload,
                'nombrePc' => $this->device,
                'FechaHora' => $requested_at,
            ]);

            AuditoriaReniec::create([
                'IdApp' => 'PAKAMUROS SOFT',
                'Usuario' => $this->user,
                'IpUsuario' => $this->device,
                'UrlAplicativo' => $this->url,
                'ModuloAplicativo' => $this->module,
                'TipoDocumentoConsulta' => "DNI",
                'NumeroDocumentoConsulta' => $this->number,
                'RespuestaConsulta' => $this->response,
                'Observaciones' => $this->observation,
                'Payload' => $this->payload,
                'FechaHoraConsulta'  => $requested_at,
            ]);
        } catch (\Throwable $e) {
            Log::error('RegAudit', ['error' => $e->getMessage()]);
        }
    }


    private function getUrlAndPathFormRefer($value)
    {
        $url = substr($value, 0, strpos($value,'spa') + 4);

        $queryPosition=strpos($value,'?');

        if ($queryPosition==0) {
            if(strlen($value) <= strpos($value,'spa') + 4)
                $module='Inicio';
            else
                $module=substr($value, strpos($value,'spa') + 4, strlen($refer) - (strpos($value, 'spa') + 4));
        }else{
            $module=substr($value, strpos($value,'spa') + 4, (strpos($value,'?')) - (strpos($value, 'spa') + 4));
        }

        return [$url, $module];
    }
}
