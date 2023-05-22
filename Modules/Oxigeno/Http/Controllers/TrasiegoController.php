<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrasiegoRequest;
use App\Models\Auditoria;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Movimiento;
use App\Models\Oxigeno\Produccion;
use App\Models\Oxigeno\Trasiego;
use App\Models\Oxigeno\TrasiegoDetalle;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrasiegoController extends Controller
{
    const defaultPageSize = 9;

    public function search(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::defaultPageSize;
        $resultados = null;
        $condicional = "1 = 1";

        if (isset($paramBusqueda)) {
            switch ($tipoBusqueda) {
                case 'fecha':
                    {
                        $condicional = "fecha = '$paramBusqueda'";
                    };
                    break;
                default:
                    {
                        $condicional = "1 = 1";
                    };
            }
        }

        $resultados = Trasiego::whereRaw($condicional)->orderBy('fecha', 'desc')->paginate($pageSize);

        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron registros', 'respuesta' => []];
        }
    }

    private function convertirLitrosAMetros($litros)
    {
        return $litros / 1000.0;
    }

    public function store(Request $request)
    {
        $request->merge($request->trasiego);
        $this->validate($request, TrasiegoRequest::rulesStore(), [], TrasiegoRequest::attributesTrasiego());
        $request->merge(["cantidad_m3" => $this->convertirLitrosAMetros($request->cantidad_litros)]);
        $idEmpleado = $request->IdEmpleado;
        $trasiego = Trasiego::registrar($request->toArray(), $idEmpleado);

        try
        {
            DB::beginTransaction();

            $contenedorSumar = Contenedor::find($request->id_contenedor);
            $contenedorSumar->disponibilidad += $request->cantidad_m3;
            $contenedorSumar->save();

            // AJUSTE: ENTRADA (SOBRE LA CANTIDAD DE OXIGENO QUE SE AGREGA)
            $movimiento = new Movimiento();
            $movimiento->id_tipo_movimiento = 11;
            $movimiento->id_contenedor = $contenedorSumar->id;
            $movimiento->cantidad = $request->cantidad_m3;
            $movimiento->saldo = $contenedorSumar->disponibilidad;
            $movimiento->id_servicio_actual = $contenedorSumar->id_servicio_actual;
            $movimiento->id_servicio_anterior = $contenedorSumar->id_servicio_anterior;
            $movimiento->ubicacion_anterior = $contenedorSumar->ubicacion_anterior;
            $movimiento->estado = 'ACTIVO';
            $movimiento->tipo_destino = "SIN MOVIMIENTO";
            $movimiento->setFechaHora();
            $movimiento->save();


            Auditoria::Registrar($request->IdEmpleado, $contenedorSumar->getTable(), "AJUSTE - TRASIEGO {$trasiego->id}", $contenedorSumar->id);

            foreach ($request->detalle as $detalle)
            {
                $contenedorRestar       = Contenedor::find($detalle["id"]);
                $transferenciaMetros    = $this->convertirLitrosAMetros($detalle["cantidad_litros"]);
                $contenedorRestar->disponibilidad -= $transferenciaMetros;
                $contenedorRestar->save();

                // Registrar trasiego detalle
                $trasiegoDetalle = new TrasiegoDetalle();
                $trasiegoDetalle->id_trasiego = $trasiego->id;
                $trasiegoDetalle->id_contenedor = $detalle["id"];
                $trasiegoDetalle->anterior_litros = $detalle["anterior_litros"];
                $trasiegoDetalle->actual_litros = $detalle["actual_litros"];
                $trasiegoDetalle->cantidad_litros = $detalle["cantidad_litros"];
                $trasiegoDetalle->save();

                // AJUSTE: SALIDA (SOBRE LA CANTIDAD DE OXIGENO QUE SE TRANSIFERE)
                $movimiento = new Movimiento();
                $movimiento->id_tipo_movimiento = 11;
                $movimiento->id_contenedor = $contenedorRestar->id;
                $movimiento->cantidad = $transferenciaMetros * (-1);
                $movimiento->saldo = $contenedorRestar->disponibilidad;
                $movimiento->id_servicio_actual = $contenedorRestar->id_servicio_actual;
                $movimiento->id_servicio_anterior = $contenedorRestar->id_servicio_anterior;
                $movimiento->ubicacion_anterior = $contenedorRestar->ubicacion_anterior;
                $movimiento->estado = 'ACTIVO';
                $movimiento->tipo_destino = "SIN MOVIMIENTO";
                $movimiento->setFechaHora();
                $movimiento->save();

                Auditoria::Registrar($request->IdEmpleado, $contenedorRestar->getTable(), "AJUSTE - TRASIEGO {$trasiego->id}", $contenedorRestar->id);
            }

            DB::commit();
            return ['status' => 200, 'message' => 'Registro de trasiego satisfactorio'];
        } catch (\Exception $e)
        {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }

    }

    public function export_guia_pdf($id)
    {
        $trasiego = Trasiego::find($id);
        $pdf = PDF::loadView('pdf.oxigeno.pdftrasiego', compact('trasiego'));
        $pdf_path = 'TRASIEGO - ID ' . $trasiego->lote;
        Auditoria::Registrar(Auth::user()->IdEmpleado, $trasiego->getTable(), 'Descargo', $trasiego->id);

        return $pdf->stream($pdf_path . ' - ' . date('Y-m-d', strtotime($trasiego->fecha)) . '.pdf');
    }
}
