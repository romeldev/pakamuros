<?php

namespace Modules\SISPRO\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\SISPRO\Models\Paquete;

class EnviarPaquete implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // public $tries = 3; // Número de intentos

    public $timeout = 30; // Segundos de espera

    protected $IdResumen;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($IdResumen)
    {
        $this->IdResumen = $IdResumen;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $paquete = Paquete::where('IdResumen', $this->IdResumen)->first();
            if($paquete){
                $paquete->enviar();
            }
        } catch (\Exception $e) {
            $this->failed($e);
        }
    }

    public function failed($exception)
    {
        echo $exception->getMessage() . "\n";
    }
}
