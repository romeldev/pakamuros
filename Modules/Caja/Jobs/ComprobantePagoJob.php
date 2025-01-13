<?php

namespace Modules\Caja\Jobs;

use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Modules\Caja\Models\CajaComprobantePago;

class ComprobantePagoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private String $IdComprobantePago;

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
        $comprobante = CajaComprobantePago::find($this->IdComprobantePago);
        $objFacturacionControl = $comprobante->facturacionElectronicaEmitida;
        try {
            if ($comprobante->idFarmacia) {
                $objetoFacturador = new IntegracionFacturacionFarmaciaController();
            } else {
                $objetoFacturador = new IntegracionFacturacionController();
            }
            $respuestaJSON = $objetoFacturador->newInvoice($this->IdComprobantePago);
            if (gettype($respuestaJSON) === "integer") {
                $respuestaJSON = (string) $respuestaJSON;
            }
            $objFacturacionControl->respuesta   = (string) $respuestaJSON;
            $objFacturacionControl->enviado     = 1;
            $objFacturacionControl->save();
            if (($respuesta = json_decode($respuestaJSON)) && $respuesta->success) {
                $objFacturacionControl->procesado     = 1;
            }
            $objFacturacionControl->save();
        } catch (\Throwable $th) {
            $objFacturacionControl->ErrorMsg   = $th->getMessage();
            $objFacturacionControl->save();
            $this->failed($th);
        }
    }

    public function failed($exception)
    {
        echo $exception->getMessage() . "\n";
        ComprobantePagoJob::dispatch($this->IdComprobantePago)->delay(Carbon::now()->addSeconds(5));
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
