<?php

namespace Modules\Susalud\Console;

use Illuminate\Console\Command;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AcreditacionService;
use Modules\Susalud\Support\ExecutionTimer;
use Spatie\Async\Pool;

class AutorizarAcreditacionPool extends Command
{
    protected $signature = 'susalud:autorizar-acreditacion-pool';

    protected $description = 'Autorizar acreditaciones SUSALUD pendientes';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        ExecutionTimer::begin('AutorizarAcreditacionPool');

        $acreditaciones = Acreditacion::where('ESTADO', Acreditacion::ESTADO_PENDIENTE)
            ->limit(500)
            ->get();

        $chunks = $acreditaciones->chunk(500);

        $service = app(AcreditacionService::class);


        foreach ($chunks as $items) {
            $pool = Pool::create()->concurrency(20);

            foreach ($items as $acreditacion) {
                $id = $acreditacion->ID;
                $pool->add(function () use ($acreditacion, $service) {
                    $service->generateAutorizacion($acreditacion);
                    return $acreditacion->ID;
                })->then(function ($id) {
                    echo "✔ Acreditación {$id} autorizada correctamente.\n";
                })->catch(function (\Throwable $e) use ($id) {
                    echo "❌ Error al autorizar acreditación {$id}: " . $e->getMessage() . "\n";
                });
            }

            $pool->wait(); // bloquea hasta que termine el grupo
        }

        $this->info('Todos los procesos han finalizado.');
        ExecutionTimer::commit('AutorizarAcreditacionPool');
    }
}
