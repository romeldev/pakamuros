<?php

namespace Modules\SIS\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\SIS\Services\PackageProcessService;
use Modules\SISPRO\Models\Paquete;
use Illuminate\Support\Facades\Log;
use Modules\SIS\Models\PackageProcess;

class CheckPackageStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 6; // total de reintentos permitidos
    public $backoff = 10; // 10 segundos entre reintentos
    // public $backoff = 600; // 10 minutos entre reintentos

    public int $packageId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $packageId)
    {
        $this->packageId = $packageId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(PackageProcessService $packageService)
    {
        $package = Paquete::find($this->packageId);
        if(!$package) {
            Log::error('FUA PACKAGE NOT FOUND', ['packageId' => $this->packageId]);
            return;
        }

        $packageProcess = PackageProcess::where('IdPackage', $this->packageId)->first();

        if($packageProcess && $packageProcess->Finished) {
            Log::info("Paquete (ID: {$this->packageId}) ya fue procesado, no se requiere reintento.");
            return;
        }

        try {
            $resultado = $packageService->checkPackage($this->packageId);

            if (!$resultado->Finished) {
                // Estado no es FINALIZADO, lanzar excepción para que Laravel reintente
                throw new \Exception("Paquete {$this->packageId} aún no finalizado, estado actual: {$resultado->CheckStatus}");
            }

            Log::info("✅ Paquete {$this->packageId} finalizado correctamente.");
        } catch (\Throwable $e) {
            Log::warning("🔁 Reintentando paquete {$this->packageId}: {$e->getMessage()}");
            throw $e; // Laravel manejará el reintento
        }


    }
}
