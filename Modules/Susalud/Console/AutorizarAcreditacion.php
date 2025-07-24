<?php

namespace Modules\Susalud\Console;

use Illuminate\Console\Command;
use Modules\Susalud\Models\Acreditacion;
use Modules\Susalud\Services\AutorizacionService;

class AutorizarAcreditacion extends Command
{
    protected $signature = 'susalud:autorizar-acreditacion';

    protected $description = 'Autorizar acreditaciones SUSALUD pendientes';

    protected AutorizacionService $autorizacionService;

    public function __construct(AutorizacionService $autorizacionService)
    {
        parent::__construct();
        $this->autorizacionService = $autorizacionService;
    }

    public function handle()
    {
        $acreditaciones = Acreditacion::where('status', Acreditacion::ESTADO_PENDIENTE)
            // ->limit(10)
            ->get();

        // foreach ($acreditaciones as $acreditacion) {
        //     $id = $acreditacion->ID;
        //     $this->line("Procesando acreditación ID: {$id}");
        //     try {
        //         $this->autorizacionService->generate($acreditacion);

        //         $status = $acreditacion->STATUS;

        //         if ($status === Acreditacion::ESTADO_AUTORIZADA) {
        //             $this->info("Acreditación ID: {$id} autorizada exitosamente. Nro Autorización: {$acreditacion->NRO_AUTORIZACION}");
        //         } else {
        //             $this->error("No se pudo autorizar la acreditación ID: {$id}. Status: {$status}. Error: {$acreditacion->STATUS_MESSAGE}");
        //             continue;
        //         }
        //     } catch (\Exception $e) {
        //         $this->error("Error al autorizar acreditación ID: {$id}. Mensaje: {$e->getMessage()}");
        //     }
        // }
    }
}
