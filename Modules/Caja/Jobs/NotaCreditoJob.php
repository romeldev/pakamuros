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
use Modules\Caja\Models\CajaDevoluciones;
use Modules\Common\Models\Parametro;

class NotaCreditoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private String $IdDevolucion;
    private String $IdTipoNota;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(int $IdDevolucion)
    {
        $this->IdDevolucion = $IdDevolucion;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $control = HGJFacturacionElectronicaControl::query()
                ->where('IdDevolucion', $this->IdDevolucion)
                ->where('tipo_operacion', 2)
                ->first();

            $devolucion = CajaDevoluciones::find($this->IdDevolucion);
            $comprobante = $devolucion->comprobante;
            if ($comprobante->idFarmacia) {
                $objetoFacturador = new IntegracionFacturacionFarmaciaController();
            } else {
                $objetoFacturador = new IntegracionFacturacionController();
            }
            $respuestaJSON = $objetoFacturador->newCreditNote($this->IdDevolucion);
            if (gettype($respuestaJSON) === "integer") {
                $respuestaJSON = (string) $respuestaJSON;
            }
            $control->respuesta = (string) $respuestaJSON;
            $control->enviado = 1;
            if (($respuesta = json_decode($respuestaJSON)) && $respuesta->success) {
                $control->procesado = 1;
                $respuesta->url = Parametro::findKey('FACTURACION.URL');
                $control->respuesta = json_encode($respuesta);
                $devolucion->external_id = $respuesta->data->external_id;
                $devolucion->save();
            }
            $control->save();
        } catch (\Throwable $th) {
            $control->ErrorMsg   = $th->getMessage();
            $this->failed($th);
        }
    }

    public function failed($exception)
    {
        echo $exception->getMessage() . "\n";
        NotaCreditoJob::dispatch($this->IdDevolucion, $this->IdTipoNota)->delay(Carbon::now()->addSeconds(60));
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
