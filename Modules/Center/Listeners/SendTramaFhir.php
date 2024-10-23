<?php

namespace Modules\Center\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Center\Events\AtencionFinalizada;
use Modules\Center\Models\ResumenAtencion;
use Illuminate\Support\Facades\Http;
use romanzipp\QueueMonitor\Traits\IsMonitored;
use Symfony\Component\Console\Output\ConsoleOutput;

use Modules\Center\Exceptions\SilentException;
use Modules\Center\Models\TramaFhir;
use Modules\Center\Services\PkcService;

class SendTramaFhir
implements ShouldQueue
{
    use InteractsWithQueue, IsMonitored;

    public $tries = 1;          // The number of times the job may be attempted.

    // public $maxExceptions = 2;  // The maximum number of exceptions to allow before failing.

    // public $retryAfter = 10;     // The number of seconds to wait before retrying the job.

    public $queue = 'tramas-fhir';

    public function handle(AtencionFinalizada $event)
    {
        $IdAtencion = $event->atencion->IdAtencion;

        $trama = TramaFhir::find($IdAtencion);

        $estado = null;
        $codigo = null;
        $resData = null;

        $errorMessage = null;

        // TODO: analizar cuando el servidor retorna codigo success 200 -> 300 pero sin una respuesta correcta

        try {
            $pkcService = new PkcService();
            $pkcService->loadConfig();

            $res = $pkcService->http()->post("api/fhir", $trama->ReqData);

            $codigo = $res->status();
            $data = $res->json();

            if ($res->successful()) {
                $estado = TramaFhir::ESTADO_COMPLETADO;
                $resData = $data;
                // $trama->Uuid = $data['data']['uuid']?? null;
            } else {
                $estado = TramaFhir::ESTADO_FALLIDO;
                $resData = is_array($data) ? $data : [ 'message' => $data ];

                $errorMessage = is_array($data)? $data['message']?? 'NO_MESSAGE': $data;
            }
        } catch (\Exception $e) {
            $estado = TramaFhir::ESTADO_FALLIDO;
            $codigo = 'EXC';
            $resData = [ 'message' => $e->getMessage() ];

            $errorMessage = $e->getMessage();
        }

        $trama->Estado = $estado;
        $trama->ResCodigo = $codigo;
        $trama->ResData = $resData;
        $trama->FechaEnvio = now();
        $trama->save();

        if($errorMessage) $this->handleError("[ATE-{$IdAtencion}]: {$codigo} {$errorMessage}");
    }

    public function handleError($message)
    {
        consoleWrite('error', $message);
        throw new SilentException($message);
        // $this->fail(new \Exception($message));
    }
}

