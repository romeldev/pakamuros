<?php

namespace Modules\Susalud\Console;

use Illuminate\Console\Command;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AcreditacionService;

class AutorizarAcreditacion extends Command
{
    protected $signature = 'susalud:autorizar-acreditacion';

    protected $description = 'Autorizar acreditaciones SUSALUD pendientes';

    protected AcreditacionService $acreditacionService;

    public function __construct(AcreditacionService $acreditacionService)
    {
        parent::__construct();
        $this->acreditacionService = $acreditacionService;
    }

    public function handle()
    {
        $acreditaciones = Acreditacion::where('ESTADO', Acreditacion::ESTADO_PENDIENTE)
            // ->limit(10)
            ->get();

        // dd($acreditaciones->count());

        foreach ($acreditaciones as $acreditacion) {
            $id = $acreditacion->ID;
            $this->line("Procesando acreditación ID: {$id}");
            try {
                $this->acreditacionService->generateAutorizacion($acreditacion);

                $estado = $acreditacion->ESTADO;

                if ($estado === Acreditacion::ESTADO_AUTORIZADA) {
                    $this->info("Acreditación ID: {$id} autorizada exitosamente. Nro Autorización: {$acreditacion->NRO_AUTORIZACION}");
                } else {
                    $this->error("No se pudo autorizar la acreditación ID: {$id}. Status: {$estado}. Error: {$acreditacion->ESTADO_MENSAJE}");
                    continue;
                }
            } catch (\Exception $e) {
                $this->error("Error al autorizar acreditación ID: {$id}. Mensaje: {$e->getMessage()}");
            }
        }
    }
}
