<?php

namespace App\Console\Commands;

use GuzzleHttp\Client as ClientGuzzleHttp;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Parametro;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;

class CerrarCuentaCESinPago extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cerrar-cuenta-ce-sin-pago';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cerrar cuentas de paciente de ce que al llegar las 00:00 no tengan pago registrado';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        try {
            $fuentesFinancimiento = Parametro::findKey('CE_ATENCION.CerrarSinPagoFuenteF') ?? '1';
            $fuentesFinancimiento = explode(',', $fuentesFinancimiento);
            ini_set('memory_limit', '-1');
            $query = CuentaAtencion::query()
                ->select('FacturacionCuentasAtencion.*', 'Atenciones.IdAtencion')
                ->join('Atenciones', 'Atenciones.IdCuentaAtencion', '=', 'FacturacionCuentasAtencion.IdCuentaAtencion')
                ->join('Servicios', 'Servicios.IdServicio', '=', 'Atenciones.IdServicioIngreso')
                ->join('Citas', 'Citas.IdAtencion', '=', 'Atenciones.IdAtencion')
                ->join('FactOrdenServicio', 'FactOrdenServicio.IdCuentaAtencion', '=', 'FacturacionCuentasAtencion.IdCuentaAtencion')
                ->join('FactOrdenServicioPagos', 'FactOrdenServicioPagos.idOrden', '=', 'FactOrdenServicio.IdOrden')
                ->leftJoin('CajaComprobantesPago', 'CajaComprobantesPago.IdComprobantePago', '=', 'FactOrdenServicioPagos.idComprobantePago')
                ->join('FacturacionServicioDespacho', function (JoinClause $join) {
                    $join->on('FactOrdenServicio.IdOrden', '=', 'FacturacionServicioDespacho.idOrden')
                        ->on('FacturacionServicioDespacho.IdProducto', '=', 'Citas.IdProducto');
                })
                ->whereDate('Citas.Fechasolicitud', Carbon::now()->subDays(1)->format('Y-m-d'))
                ->where('FacturacionCuentasAtencion.IdEstado', 1)
                ->where('Atenciones.idtiposervicio', 1)
                ->where('Atenciones.idEstadoAtencion', 1)
                ->whereNull('Servicios.CostoCeroCE')
                ->whereIn('Atenciones.idFuenteFinanciamiento', $fuentesFinancimiento)
                ->where(function (Builder $query) {
                    $query->where(function (Builder $q) {
                        $q->whereIn('FactOrdenServicio.IdEstadoFacturacion', [1, 3, 6, 9, 15, 16])
                            ->whereNull('FactOrdenServicioPagos.idComprobantePago');
                    })
                        ->orWhere(function (Builder $q) {
                            $q->whereNotNull('FactOrdenServicioPagos.idComprobantePago')
                                ->where('CajaComprobantesPago.IdEstadoComprobante', '!=', 4);
                        });
                });

            $records = $query->get();

            //CREDENCIALES PARA CONSUMIR API
            $token = Parametro::findKey('CE_ATENCION.CerrarSinPagoToken');
            if (!$token || trim($token) == '') {
                $this->error('No se ha configurado el token en el parametro CerrarSinPagoToken para cerrar cuentas sin pago');
                return;
            }


            $app_url = env('APP_URL');
            if (!preg_match('/^http/', $app_url)) {
                $app_url = 'http://' . $app_url;
            }
            $constructor_params = [
                'base_uri' => $app_url,
                'verify' => false,
            ];
            $guzzleCliente = new ClientGuzzleHttp($constructor_params);
            foreach ($records as $row) {
                $response = $guzzleCliente->delete("/api/externa/admisiones/$row->IdAtencion", [
                    'http_errors' => false,
                    'headers' => [
                        'Authorization' => "Bearer $token",
                        'Accept' => 'application/json',
                    ],
                ]);

                $res = json_decode($response->getBody()->getContents(), true);
                if ($res['data'] && $res["data"]["success"]) $this->info("({$row->IdCuentaAtencion} Eliminado)");
                else $this->error("({$row->IdCuentaAtencion} Error al eliminar)");
            }

            $this->info('Proceso finalizado');
        } catch (\Throwable $th) {
            $this->error($th->getMessage());
        }
    }
    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return [];
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return [];
    }
}
