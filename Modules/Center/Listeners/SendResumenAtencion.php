<?php

namespace Modules\Center\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Center\Events\AtencionFinalizada;
use Modules\Center\Models\ResumenAtencion;
use Illuminate\Support\Facades\Http;
use romanzipp\QueueMonitor\Traits\IsMonitored;

class SendResumenAtencion
implements ShouldQueue
{
    // use InteractsWithQueue;

    use IsMonitored;

    // public $connection = 'database';

    public $queue = 'resumenes';

    // public $delay = 10; // segundos

    public function handle(AtencionFinalizada $event)
    {
        
        $resumenAtencion = ResumenAtencion::where('IdAtencion', $event->atencion->IdAtencion)->first();
        $resumen = $resumenAtencion->Resumen;

        $estado = null;
        $codigo = null;
        $respuesta = null;


        try {
            $res = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])
            ->post('http://pkcenter.test/api/repo/atenciones/registrar', $resumen);

            $codigo = $res->status();
            $data = $res->json();

            if ($res->successful()) {
                $estado = ResumenAtencion::ESTADO_COMPLETADO;
                $respuesta = $data['data']?? null;
                $resumenAtencion->Uuid = $data['data']['uuid']?? null;
            } else {
                $estado = ResumenAtencion::ESTADO_FALLIDO;
                $respuesta = is_array($data) ? $data : [ 'message' => $data ];
            }

        } catch (\Exception $e) {
            $estado = ResumenAtencion::ESTADO_FALLIDO;
            $codigo = 'EXC';
            $respuesta = [ 'message' => $e->getMessage() ];
        }

        $resumenAtencion->Estado = $estado;
        $resumenAtencion->ResCodigo = $codigo;
        $resumenAtencion->ResData = $respuesta;
        $resumenAtencion->FechaEnvio = now();
        $resumenAtencion->save();

        // dd($resumenAtencion->only([
        //     'Estado',
        //     'ResCodigo',
        //     'ResData',
        //     'FechaEnvio',
        // ]));
    }
}

