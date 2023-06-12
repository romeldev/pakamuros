<?php

namespace Modules\ArchivoClinico\Jobs;

use App\SIGH\Models\Common\Cita;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\ArchivoClinico\Events\CitaAsignadaEvent;
use Modules\ArchivoClinico\Models\CitaAsignada;

class CitaAsignadaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private int $IdCita;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $IdCita)
    {
        $this->IdCita = $IdCita;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $citaAsig = CitaAsignada::where('cita_id', $this->IdCita)->first();
            if (!$citaAsig) {
                $cita = Cita::with('paciente')->find($this->IdCita);
                $citaAsig = CitaAsignada::NewFromCita($cita);
            }
            event(new CitaAsignadaEvent($citaAsig));
        } catch (\Exception $e) {
            $this->failed($e);
        }
    }

    public function failed($exception)
    {
        echo $exception->getMessage() . "\n";
        CitaAsignadaJob::dispatch($this->IdCita)->delay(Carbon::now()->addSeconds(60));
    }
}
