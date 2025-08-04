<?php

namespace Modules\Susalud\Console;

use Illuminate\Console\Command;
use Modules\Susalud\Models\Acreditacion;
use GuzzleHttp\Client;
use GuzzleHttp\Promise;
use Modules\Susalud\Support\ExecutionTimer;

class AutorizarAcreditacionFetch extends Command
{
    protected $signature = 'susalud:autorizar-acreditacion-fetch';

    protected $description = 'Autorizar acreditaciones SUSALUD pendientes';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        ExecutionTimer::begin('AutorizarAcreditacionFetch');

        $acreditaciones = Acreditacion::where('ESTADO', Acreditacion::ESTADO_PENDIENTE)
            ->limit(100)
            ->get();

        $client = new Client([
            'base_uri' => config('app.url'),
            'timeout'  => 30,
            'http_errors' => false,
        ]);

        $chunks = $acreditaciones->chunk(10);

        foreach($chunks as $items)
        {
            $tasks = [];
            foreach ($items as $acreditacion) {
                $id = $acreditacion->ID;
                $tasks[$id] = function () use ($client, $id) {
                    return $client->requestAsync("POST", "/api/susalud/acreditaciones/{$id}/genera-autorizacion");
                };
            }


            // Ejecutar cada task (closure) y obtener su promesa
            $promises = [];
            foreach ($tasks as $id => $task) {
                $promises[$id] = $task(); // 🔁 importante
                // $this->info("Acreditación {$id} en proceso...");
            }

            $responses = Promise\unwrap($promises);

            foreach ($responses as $key => $response) {
                $status = (int) $response->getStatusCode();

                if($status === 200) {
                    $body = (string) $response->getBody();
                    $this->info("Acreditación {$key} autorizada correctamente.");
                } else {
                    $this->error("Error al autorizar acreditación {$key}: {$status}");
                }

                $this->info("Acreditación {$key} procesada con estado {$status}");
            }

        }

        $this->info('Todos los procesos han finalizado.');

        ExecutionTimer::commit('AutorizarAcreditacionFetch');
    }
}
