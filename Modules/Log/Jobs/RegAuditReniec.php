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
use Modules\Log\Events\NewExternalRequestApi;
use Modules\Log\Models\ExternalApiStat;

class RegAuditReniec implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $appId;
    public $number;
    public $url;
    public $module;
    public $userId;
    public $userDoc;
    public $device;
    public $response;
    public $observation;
    public $payload;
    public $requested_at;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($appId, $number, $url, $module, $userId, $userDoc, $device, $response, $observation, $payload)
    {
        $this->onQueue('audit');

        $this->appId = $appId;
        $this->number = $number;
        $this->url = $url;
        $this->module = $module;
        $this->userId = $userId;
        $this->userDoc = $userDoc;
        $this->device = $device;
        $this->response = $response;
        $this->observation = $observation;
        $this->payload = $payload;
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
            $stat = ExternalApiStat::create([
                'service_name' => 'reniec',
                'query_type' => 'search_document',
                'document_number' => $this->number,
                'search_params' => ['nrodoc' => $this->number],
                'was_successful' => $this->response === '0000',
                'response_code' => $this->response,
                'error_message' => $this->observation,
                'requested_at' => Carbon::parse($this->requested_at),
            ]);

            if($this->appId === 'PAKAMUROS SOFT') {
                Auditoria::create([
                    'Accion' => Auditoria::CONSULTAR,
                    'Tabla' => 'CONSULTA RENIEC',
                    'IdRegistro' => $this->number,
                    'IdEmpleado' => $this->userId,
                    'Payload' => $this->payload,
                    'nombrePc' => $this->device,
                    'FechaHora' => Carbon::parse($this->requested_at),
                ]);
            }

            AuditoriaReniec::create([
                'IdApp' => $this->appId,
                'Usuario' => $this->userDoc,
                'IpUsuario' => $this->device,
                'UrlAplicativo' => $this->url,
                'ModuloAplicativo' => $this->module,
                'TipoDocumentoConsulta' => "DNI",
                'NumeroDocumentoConsulta' => $this->number,
                'RespuestaConsulta' => $this->response,
                'Observaciones' => $this->observation,
                'Payload' => $this->payload,
                'FechaHoraConsulta'  => Carbon::parse($this->requested_at),
            ]);


        } catch (\Throwable $e) {
            Log::error('RegAudit', ['error' => $e->getMessage()]);
        }
    }
}
