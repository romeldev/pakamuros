<?php

namespace Modules\Susalud\Console;

use Illuminate\Console\Command;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AcreditacionService;
use Modules\Susalud\Support\ExecutionTimer;
use Spatie\Async\Pool;

class AutorizarAcreditacionSec extends Command
{
    protected $signature = 'susalud:autorizar-acreditacion-sec';

    protected $description = 'Autorizar acreditaciones SUSALUD pendientes';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        ExecutionTimer::begin('AutorizarAcreditacionSec');

        $items = Acreditacion::where('ESTADO', Acreditacion::ESTADO_PENDIENTE)
            ->limit(100)
            ->get();


        $service = app(AcreditacionService::class);



        foreach ($items as $acreditacion) {
            $id = $acreditacion->ID;

            try {
                $service->generateAutorizacion($acreditacion);
                echo "✔ Acreditación {$id} autorizada correctamente.\n";
            } catch (\Throwable $e) {
                echo "❌ Error al autorizar acreditación {$id}: " . $e->getMessage() . "\n";
            }
        }

        $this->info('Todos los procesos han finalizado.');
        ExecutionTimer::commit('AutorizarAcreditacionSec');
    }
}
