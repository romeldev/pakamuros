<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Pool;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Promise\PromiseInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;

use Illuminate\Http\Client\Response;

class ToolkitService
{
    protected string $baseUrl;

    protected Client $client;

    public function __construct(LoggerInterface $logger)
    {
        $this->baseUrl = param('CORE.URL_PKM_TOOLKIT', 'https://pktool.apps.dira.work');

        $stack = HandlerStack::create();

        // Middleware de logging (opcional)
        // $this->registerLog($stack, $logger);

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout'  => 30,
            'handler'  => $stack,
            'http_errors' => false,
        ]);
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getClient(): Client
    {
        return $this->client;
    }

    public function client()
    {
        return new Client([
            'base_uri' => param('CORE.URL_PKM_TOOLKIT', 'https://toolkit.pakamuros.com'),
            'timeout'  => 30,
            // cualquier otra opción Guzzle: 'verify' => false, 'http_errors' => false, etc.
        ]);
    }

    public function request(string $method, string $uri, array $options = []): Response
    {
        $response = $this->client->request($method, $uri, $options);
        return new Response($response);
    }

    public function get(string $uri, array $query = []): Response
    {
        return $this->request('GET', $uri, ['query' => $query]);
    }

    public function post(string $uri, array $data = []): Response
    {
        return $this->request('POST', $uri, ['json' => $data]);
    }

    public function put(string $uri, array $data = []): Response
    {
        return $this->request('PUT', $uri, ['json' => $data]);
    }

    public function delete(string $uri, array $data = []): Response
    {
        return $this->request('DELETE', $uri, ['json' => $data]);
    }

    /**
     * Ejecuta múltiples peticiones en paralelo usando Guzzle Pool
     *
     * @param array $tasks Lista de tareas: cada item es un array [method, uri, options]
     * @param int   $concurrency Límite de concurrencia
     * @return array Resultado indexado en el mismo orden de tasks
     */
    public function batchRequests(array $tasks, int $concurrency = 5): array
    {
        $results = [];
        $pool = new Pool($this->client, $this->generateRequests($tasks), [
            'concurrency' => $concurrency,
            'fulfilled'   => function ($response, $index) use (&$results, $tasks) {
                $results[$index] = json_decode($response->getBody()->getContents(), true);
            },
            'rejected'    => function ($reason, $index) use (&$results) {
                $results[$index] = ['error' => $reason instanceof \Exception ? $reason->getMessage() : (string)$reason];
            },
        ]);

        // Espera a que todas terminen
        $pool->promise()->wait();
        return $results;
    }

    /**
     * Generador de Request para el Pool
     *
     * @param array $tasks
     * @return \Generator
     */
    protected function generateRequests(array $tasks): \Generator
    {
        foreach ($tasks as $task) {
            [$method, $uri, $options] = $task;
            yield new Request($method, $uri, $options['headers'] ?? [], $options['body'] ?? null);
        }
    }

    /**
     * Petición asíncrona individual
     *
     * @param string $method
     * @param string $uri
     * @param array  $options
     * @return PromiseInterface
     */
    public function asyncRequest(string $method, string $uri, array $options = []): PromiseInterface
    {
        return $this->client
            ->requestAsync($method, $uri, $options)
            ->then(
                function (ResponseInterface $response) {
                    return new Response($response);
                },
                function (RequestException $e) {
                    if (!$e->hasResponse()) {
                        throw $e;
                    }
                    return new Response($e->getResponse());
                }
            );
    }

    private function registerLog($stack, LoggerInterface $logger): void
    {
        $stack->push(Middleware::tap(
            function ($request) use ($logger) {
                $logger->info('Guzzle Request', [
                    'method' => $request->getMethod(),
                    'uri'    => (string) $request->getUri(),
                ]);
            },
            function ($request, $options, $response) use ($logger) {
                // dd($response);
                if ($response instanceof ResponseInterface) {
                    $logger->info('Guzzle Response', [
                        'status' => $response->getStatusCode(),
                    ]);
                } else {
                    $logger->warning('Guzzle Response Failed or Rejected', [
                        'type' => get_class($response),
                    ]);
                }
            }
        ));
    }


    // public function exampleMultiple()
    // {
            // use GuzzleHttp\Promise;

    //      // Disparamos varias peticiones asíncronas
    //     $promises = [
    //         'uno'    => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'dos' => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'tres'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'cuatro'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'cinco'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'seis'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'siete'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'ocho'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'nueve'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //         'diez'   => $this->toolkit->asyncRequest('GET', '/api/ping'),
    //     ];

    //     // Esperamos todas con unwrap() (lanza excepción si alguna falla)
    //     $responses = Promise\unwrap($promises);

    //     // Si prefieres tolerar errores:
    //     // $responses = Promise\settle($promises)->wait();

    //     // Procesamos cada respuesta
    //     $result = [];
    //     foreach ($responses as $key => $response) {
    //         $result[$key] = $response->json();
    //     }

    //     return $result;
    // }
}
