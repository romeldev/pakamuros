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

class SendResumenAtencion implements ShouldQueue
{
    use InteractsWithQueue, IsMonitored;

    public $tries = 1;          // The number of times the job may be attempted.

    // public $maxExceptions = 2;  // The maximum number of exceptions to allow before failing.

    // public $retryAfter = 10;     // The number of seconds to wait before retrying the job.

    public $queue = 'resumenes';

    public function handle(AtencionFinalizada $event)
    {

        $IdAtencion = $event->atencion->IdAtencion;

        $resumenAtencion = ResumenAtencion::where('IdAtencion', $IdAtencion)->first();

        $estado = null;
        $codigo = null;
        $respuesta = null;

        $errorMessage = null;

        // TODO: analizar cuando el servidor retorna codigo success 200 -> 300 pero sin una respuesta correcta

        try {
            $res = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->post('http://pkcenter.test/api/repo/atenciones/registrar', $resumenAtencion->Resumen);

            $codigo = $res->status();
            $data = $res->json();

            if ($res->successful()) {
                $estado = ResumenAtencion::ESTADO_COMPLETADO;
                $respuesta = $data['data']?? null;
                $resumenAtencion->Uuid = $data['data']['uuid']?? null;
            } else {
                $estado = ResumenAtencion::ESTADO_FALLIDO;
                $respuesta = is_array($data) ? $data : [ 'message' => $data ];

                $errorMessage = is_array($data)? $data['message']?? 'NO_MESSAGE': $data;
            }
        } catch (\Exception $e) {
            $estado = ResumenAtencion::ESTADO_FALLIDO;
            $codigo = 'EXC';
            $respuesta = [ 'message' => $e->getMessage() ];

            $errorMessage = $e->getMessage();
        }

        $resumenAtencion->Estado = $estado;
        $resumenAtencion->ResCodigo = $codigo;
        $resumenAtencion->ResData = $respuesta;
        $resumenAtencion->FechaEnvio = now();
        $resumenAtencion->save();

        if($errorMessage) $this->handleError("[ATE-{$IdAtencion}]: {$codigo} {$errorMessage}");
    }

    public function handleError($message)
    {
        consoleWrite('error', $message);
        throw new SilentException($message);
        // $this->fail(new \Exception($message));
    }
}

