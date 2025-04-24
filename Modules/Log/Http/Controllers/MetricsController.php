<?php

namespace Modules\Log\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Log\Prometheus\SQLServerAdapter;
use Prometheus\CollectorRegistry;
use Prometheus\RenderTextFormat;

class MetricsController extends Controller
{
    public function index(Request $request)
    {
        $registry = new CollectorRegistry(new SQLServerAdapter());
        $renderer = new RenderTextFormat();
        return response($renderer->render($registry->getMetricFamilySamples()))
            ->header('Content-Type', RenderTextFormat::MIME_TYPE);
    }

    public function test(Request $request)
    {
        $registry = new CollectorRegistry(new SQLServerAdapter());

        // oficial samples
        $counter = $registry->getOrRegisterCounter('test', 'some_counter', 'it increases', ['type']);
        $counter->incBy(3, ['blue']);

        $gauge = $registry->getOrRegisterGauge('test', 'some_gauge', 'it sets', ['type']);
        $gauge->set(2.5, ['blue']);

        $histogram = $registry->getOrRegisterHistogram('test', 'some_histogram', 'it observes', ['type'], [0.1, 1, 2, 3.5, 4, 5, 6, 7, 8, 9]);
        $histogram->observe(3.5, ['blue']);

        $summary = $registry->getOrRegisterSummary('test', 'some_summary', 'it observes a sliding window', ['type'], 84600, [0.01, 0.05, 0.5, 0.95, 0.99]);
        $summary->observe(5, ['blue']);


        // COUNTER
        $counter = $registry->getOrRegisterCounter(
            'log', 'errors_total', 'Errores en el sistema', ['type']
        );
        $counter->inc(['timeout']);
        $counter->incBy(2, ['db']);

        // GAUGE
        $gauge = $registry->getOrRegisterGauge(
            'log', 'users_online', 'Usuarios activos en el sistema', ['area']
        );
        $gauge->set(5, ['dashboard']);
        $gauge->set(2, ['admin']);

        // SUMMARY
        $summary = $registry->getOrRegisterSummary(
            'log', 'request_duration_seconds', 'Duración de solicitudes HTTP', ['route']
        );
        $summary->observe(0.35, ['/home']);
        $summary->observe(0.91, ['/admin']);
        $summary->observe(0.20, ['/admin']);


        $gauge = $registry->getOrRegisterGauge('log', 'users_online', 'Usuarios activos', ['area']);
        $gauge->set(5, ['area' => 'dashboard']);

        return '✅ Métricas generadas con éxito';
    }
}
