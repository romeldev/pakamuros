<?php

namespace Modules\Susalud\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Modules\Susalud\Services\AcreditacionService;

class AutorizarAcreditacionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    protected int $idAcreditacion;

    protected bool $logEnabled;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $idAcreditacion, bool $logEnabled = false)
    {
        $this->idAcreditacion = $idAcreditacion;
        $this->logEnabled = $logEnabled;
        $this->onQueue('susalud');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(AcreditacionService $acreditacionService)
    {
        $acreditacion = null;
        try {
            $acreditacion = $acreditacionService->generateAutorizacion($this->idAcreditacion);
            // $endTime = microtime(true); // ⏱️ Fin
            if ($this->logEnabled) {
                 if($acreditacion->ESTADO === 'AUTORIZADA') {
                    Log::info("Acreditación autorizada con ID: {$this->idAcreditacion}. Nro Autorización: {$acreditacion->NRO_AUTORIZACION}");
                } else {
                    Log::error("No se pudo autorizar la acreditación con ID: {$this->idAcreditacion}. Estado: {$acreditacion->ESTADO}. Mensaje: {$acreditacion->ESTADO_MENSAJE}");
                }
            }
        } catch (\Exception $e) {
            Log::error("Error al autorizar la acreditación ({$this->idAcreditacion}). Error: {$e->getMessage()}");
        }
    }
}
