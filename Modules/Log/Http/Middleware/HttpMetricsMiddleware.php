<?php

namespace Modules\Log\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Prometheus\CollectorRegistry;
use Modules\Log\Prometheus\SQLServerAdapter;

class HttpMetricsMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $duration = microtime(true) - $start;

        $status = $response->getStatusCode();
        $method = $request->getMethod();
        $route = $request->route() ? $request->route()->uri() : 'unknown';

        // Limpia el route para evitar parámetros dinámicos
        $normalizedRoute = preg_replace('/\{[^}]+\}/', '{param}', $route);

        $registry = new CollectorRegistry(new SQLServerAdapter());

        $counter = $registry->getOrRegisterCounter(
            'http', // namespace
            'requests_total',
            'Conteo de solicitudes HTTP',
            ['method', 'route', 'status']
        );

        $counter->inc([
            $method,
            $normalizedRoute,
            (string) $status
        ]);


        // Histograma de duración
        $histogram = collectorRegistry()->getOrRegisterHistogram(
            'http',
            'request_duration_seconds',
            'Duración de la solicitud HTTP en segundos',
            ['method', 'route', 'status'],
            [0.1, 0.25, 0.5, 1, 1.5, 2, 3, 5, 10]  // buckets
        );
        $histogram->observe($duration, [$method, $normalizedRoute, (string) $status]);

        return $response;
    }
}
