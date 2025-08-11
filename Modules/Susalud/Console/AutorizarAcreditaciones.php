<?php

namespace Modules\Susalud\Console;

use Illuminate\Console\Command;
use Modules\Susalud\Jobs\AutorizarAcreditacionJob;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AcreditacionService;

class AutorizarAcreditaciones extends Command
{
    protected $signature = 'susalud:autorizar-acreditaciones';

    protected $description = 'Autorizar acreditaciones SUSALUD pendientes';

    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        parent::__construct();
        $this->acreditacionService = $acreditacionService;
        
    }

    public function handle()
    {
        $fechaAtencion = now();
        $this->info("Iniciando autorizacion de acreditaciones para el dia de hoy {$fechaAtencion->toDateString()}");

        // dd(now()->toDateTimeString());
        $acreditaciones = Acreditacion::query()
            ->where('ESTADO', Acreditacion::ESTADO_PENDIENTE)
            ->whereDate('FECHA_ATENCION', '=', now())
            ->orderBy('PRIORIDAD', 'asc')
            ->get();
        // dd($acreditaciones->count());

        foreach ($acreditaciones as $acreditacion) {
            $id = $acreditacion->ID;
            try {
                AutorizarAcreditacionJob::dispatch($id);
                $this->info("Autorizacion de acreditacion ({$id}) enviada a la cola de procesamiento");
            } catch (\Exception $e) {
                $this->error("Error al autorizar acreditación ID: {$id}. Mensaje: {$e->getMessage()}");
            }
        }
    }
}
