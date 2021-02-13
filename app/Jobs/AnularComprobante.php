<?php

namespace App\Jobs;

use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Models\ExamenPlantilla;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AnularComprobante implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private string $IdComprobantePago;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $IdComprobantePago)
    {
        $this->IdComprobantePago = $IdComprobantePago;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $objIntegracion                            = new IntegracionFacturacionController();
            $respuestaJSON                             = $objIntegracion->voidInvoice($this->IdComprobantePago);
            $objFacturacionControl                     = HGJFacturacionElectronicaControl::where([
                ['idComprobantePago', $this->IdComprobantePago], ['tipo_operacion', 2]
            ])->firstOrFail();

            if (gettype($respuestaJSON) === "integer") {
                $respuestaJSON = (string) $respuestaJSON;
            }
            $objFacturacionControl->respuesta          = $respuestaJSON;
            $objFacturacionControl->enviado            = 1;
            $objFacturacionControl->save();
            /*
            $objFacturacionControl                     = new HGJFacturacionElectronicaControl();
            $objFacturacionControl->idComprobantePago  = $this->IdComprobantePago;
            $objFacturacionControl->tipo_operacion     = 2;
            $objFacturacionControl->enviado            = 0;
            $objFacturacionControl->respuesta          = null;
            $objFacturacionControl->save();*/
        } catch (Exception $e) {
            $this->failed($e);
        }
    }
    public function failed($exception)
    {
        echo ($exception->getMessage());
    }
}
