<?php

namespace Modules\Center\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Console\Output\ConsoleOutput;

class SyncAtencion implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // public $tries = 5;          // The number of times the job may be attempted.

    // public $maxExceptions = 3;  // The maximum number of exceptions to allow before failing.

    // public $timeout = 120;      // The number of seconds the job can run before timing out.

    // public $retryAfter = 10;     // The number of seconds to wait before retrying the job.

    public $data = [];

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        $this->configServices();

        $services = [
            'http://pkcenter.com/ok',
            'http://pkcenter.com/error',
            'http://pkcenter.com/exception',
            'http://servicioquenoexiste.com',
        ];

        $option = rand(0, rand(0, count($services) - 1));

        $option = [0, 3][rand(0, 1)]; // solo ok y servicio que no existe
        
        $service = $services[$option];
        
        try {
            $res = Http::post($service);

            if ($res->successful()) {
                $this->consoleWrite('success', $res['data']);
            } elseif ($res->clientError()) {
                $this->handleError($res['errors']);
            } elseif ($res->serverError()) {
                $this->handleError($res['errors']);
            } 
        } catch (\Exception $e) {
            $this->handleError($e->getMessage());
        }
    }

    public function handleError($message)
    {
        $this->consoleWrite('error', $message);
        $this->fail(new \Exception($message));
    }

    public function configServices()
    {
        Http::fake([
            'http://pkcenter.com/ok' => Http::response(['data' => 'Datos registrados!'], 200, [], 1000),
            'http://pkcenter.com/error' => Http::response(['errors' => 'Errores de validacion'], 422, [], 2000),
            'http://pkcenter.com/exception' => Http::response(['errors' => 'Ocurrio un error no controlado'], 500, [], 3000),
        ]);
    }

    public function consoleWrite($type, $message)
    {
        $options = [
            'error' => 'fg=red',
            'success' => 'fg=green',
            'warning' => 'fg=yellow',
            'info' => 'fg=blue',
        ];
        $option = $options[$type] ?? 'fg=white';
        $output = new ConsoleOutput();
        $output->writeln("<$option>$message</$option>");
    }
}
