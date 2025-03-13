<?php

namespace Modules\Caja\Jobs;

use App\Http\Controllers\Facturacion\IntegracionFacturacionController;
use App\Http\Controllers\Facturacion\IntegracionFacturacionFarmaciaController;
use App\Models\Facturacion\HGJFacturacionElectronicaControl;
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
        $control = HGJFacturacionElectronicaControl::query()
            ->where('idComprobantePago', $this->IdComprobantePago)
            ->where('tipo_operacion', 1)
            ->first();
        $control->sendInvoice();
        // if ($control && $control->enviado && $control->procesado) return;
        // try {
        //     $comprobante = CajaComprobantePago::find($this->IdComprobantePago);
        //     if (!$comprobante) {
        //         $control->ErrorMsg   =  "Comprobante no encontrado";
        //         $control->save();
        //     }
        //     if ($comprobante->idFarmacia) {
        //         $objetoFacturador = new IntegracionFacturacionFarmaciaController();
        //     } else {
        //         $objetoFacturador = new IntegracionFacturacionController();
        //     }
        //     $respuestaJSON = $objetoFacturador->newInvoice($this->IdComprobantePago);
        //     if (gettype($respuestaJSON) === "integer") {
        //         $respuestaJSON = (string) $respuestaJSON;
        //     }
        //     $control->respuesta   = (string) $respuestaJSON;
        //     $control->enviado     = 1;
        //     $control->save();
        //     if (($respuesta = json_decode($respuestaJSON)) && $respuesta->success) {
        //         $control->procesado     = 1;
        //         $control->save();
        //     }
        // } catch (\Throwable $th) {
        //     $control->ErrorMsg   = $th->getMessage();
        //     $control->save();
        //     $this->failed($th);
        // }
    }

    public function failed(\Throwable $exception)
    {
        echo $exception->getMessage() . "\n";
        // ComprobantePagoJob::dispatch($this->IdComprobantePago)->delay(Carbon::now()->addSeconds(5));
        // throw $exception;
    }
}
