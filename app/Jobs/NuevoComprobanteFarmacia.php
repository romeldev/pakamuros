<?php

namespace App\Jobs;

use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class NuevoComprobanteFarmacia implements ShouldQueue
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
        try
        {
            $objIntegracion                     = new IntegracionFacturacionFarmaciaController();
            $respuestaJSON                      = $objIntegracion->newInvoice($this->IdComprobantePago);
            $objFacturacionControl              = HGJFacturacionElectronicaControl::where([
                                                   ['idComprobantePago', $this->IdComprobantePago],['tipo_operacion',1],['origen','FARMACIA']])->firstOrFail();
            if (gettype($respuestaJSON) === "integer") {
                $respuestaJSON = (string) $respuestaJSON;
            }
            $objFacturacionControl->respuesta   = (string) $respuestaJSON;
            $objFacturacionControl->enviado     = 1;
            if (($respuesta = json_decode($respuestaJSON)) && $respuesta->success) {
                $objFacturacionControl->procesado     = 1;
            }
            $objFacturacionControl->save();
        } catch (Exception $e)
        {
            $this->failed($e);
        }
    }

    public function failed($exception)
    {
        echo $exception->getMessage() . "\n";
        NuevoComprobanteFarmacia::dispatch($this->IdComprobantePago)->delay(Carbon::now()->addSeconds(60));
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
