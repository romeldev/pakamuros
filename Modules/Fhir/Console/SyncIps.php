<?php

namespace Modules\Fhir\Console;

use App\SIGH\Models\Common\Atencion;
use Barryvdh\Reflection\DocBlock\Tag\SourceTag;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;


use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;

class SyncIps extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fhir:sync-ips';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sinconizar atenciones hacia el servidor FHIR';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {

        // memory unlimit
        ini_set('memory_limit', '-1');

        $start = microtime(true); // ⏱️ Inicio

        $query = Atencion::query()
        ->where('IdTipoServicio', 1)
        ->where('EsPacienteExterno', '<>', 1)
        ->where('idEstadoAtencion', '<>', 0)
        ->whereNotNull('IdServicioEgreso')
        ->whereNotNull('IdMedicoEgreso')
        ->whereNotNull('FechaEgreso')
        ;

        $atenciones = $query
            // ->limit(100000)
            ->select(['IdAtencion'])
            ->get();

        // dd($atenciones->count());

        $client = new Client();

        $promises = [];

        $counter = 0;

        foreach ($atenciones as $atencion) {
            $id = $atencion->IdAtencion;
            // $url = "http://localhost:9090/fhir/Ips/{$id}";
            $url = "http://localhost:9090/fhir/Ips/{$id}/send";
            $promises[$id] = $client->getAsync($url);

            if(count($promises) == 10 ) {
                $this->fetchExec($promises, $counter);
                $promises = [];
            }
        }

        if(count($promises) > 0) {
            $this->fetchExec($promises, $counter);
        }

        $end = microtime(true);
        $elapsed = $end - $start;
        echo "Time: " . $this->formatDuration($elapsed) . "\n";
    }

    protected function fetchExec(array &$promises, &$counter)
    {
        $responses = Utils::settle($promises)->wait();

        foreach ($responses as $id => $result) {
            $counter++;

            if ($result['state'] === 'fulfilled') {
                $response = $result['value'];
                $status = $response->getStatusCode();
                echo "{$counter}: ATE-{$id} - Status: {$status}\n";
            } else {
                $reason = $result['reason'];
                echo "{$counter}: ATE-{$id} - ERROR: {$reason->getMessage()}\n";
            }
        }

        $promises = [];
    }

    protected function formatDuration($seconds)
    {
        if ($seconds < 60) {
            return number_format($seconds, 2) . ' seg';
        }

        $minutes = floor($seconds / 60);
        $seconds = $seconds % 60;

        if ($minutes < 60) {
            return "{$minutes} min " . number_format($seconds, 2) . ' seg';
        }

        $hours = floor($minutes / 60);
        $minutes = $minutes % 60;

        return "{$hours} h {$minutes} min " . number_format($seconds, 2) . ' seg';
    }
}
