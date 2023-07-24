<?php

namespace Modules\SISPRO\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\SISPRO\Models\Paquete;

class ConsultarPaquete implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $nombre;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($nombre)
    {
        $this->nombre = $nombre;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $paquete = Paquete::where('Nombre', $this->nombre)->first();

            if($paquete) {
                $paquete->consultar();
            }
        } catch (\Exception $e) {
            echo $e->getMessage() . " -  demo\n";
            failedJob($this->job, $e->getMessage());
            throw $e;
        }
    }
}
