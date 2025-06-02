<?php

namespace Modules\Repositorio\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\Repositorio\Models\FhirSync;
use Modules\Repositorio\Services\Fhir\FhirSyncHandlerFactory;

class FhirSyncJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $fhirSyncId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $fhirSyncId)
    {
        $this->fhirSyncId = $fhirSyncId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(FhirSyncHandlerFactory $factory)
    {
        $sync = FhirSync::findOrFail($this->fhirSyncId);
        $sync->update(['status' => 'processing', 'last_attempt_at' => now()]);

        try {
            $handler = $factory->make($sync);
            $handler->handle($sync);
        } catch (\Throwable $e) {
            $sync->update(['status' => 'failed', 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}
