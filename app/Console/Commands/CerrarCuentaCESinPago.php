<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\SIGH\Models\Common\CuentaAtencion;
use App\SIGH\Models\Common\Parametro;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Modules\ConsultaExterna\Http\Requests\AdmisionDestroyRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Modules\ConsultaExterna\Http\Controllers\AdmisionController;
use Modules\ConsultaExterna\Models\Admision;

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
            Auth::login(User::first());
            foreach ($records as $row) {
                $json = [ 'IdCuenta' => $row->IdCuentaAtencion, 'success' => true ];
                $admision = Admision::find($row->IdAtencion);
                $controller = new AdmisionController();
                $request = $this->buildRequest($admision);
                $errors = $this->validateAdmisionErrors($admision);
                if (count($errors) > 0) {
                    $json['success'] = false;
                    $json['errors'] = $errors;
                    $this->error(json_encode($json));
                    continue;
                }
                $res = $controller->destroy($request, $admision);
                $res = json_decode($res->getContent(), true);
                if ($res && $res['data'] && $res["data"]["success"]) $this->info(json_encode($json));
                else $json['success'] = false && $this->error(json_encode($json));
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

    private function buildRequest(Admision $admision)
    {
        // Crear una instancia de la request
        $request = new AdmisionDestroyRequest();

        // Asignar el valor de admision
        $request->admision = $admision;

        return $request;
    }

    private function validateAdmisionErrors($admision)
    {
        // Crear una instancia de la request
        $request = new AdmisionDestroyRequest();

        // Reglas de validación
        $rules = $request->rules();

        // Asignar el valor de admision
        $request->admision = $admision;

        // Crear el validador con las reglas
        $validator = Validator::make([], $rules);

        // Llamar al validador personalizado
        $request->withValidator($validator);

        // Mostrar los errores de validación si los hay
        if ($validator->fails()) {
            return $validator->errors()->all();
        } else {
            return [];
        }
    }
}
