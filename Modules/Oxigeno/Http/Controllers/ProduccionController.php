<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProduccionRequest;
use App\Models\Auditoria;
use App\Models\OrdenLaboratorio;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Produccion;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProduccionController extends Controller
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

        $resultados = Produccion::whereRaw($condicional)->orderBy('fecha', 'desc')->paginate($pageSize);

        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron registros', 'respuesta' => []];
        }
    }

    public function store(Request $request)
    {
        // Datos del request
        $request->merge($request->produccion);
        $this->validate($request, ProduccionRequest::rulesStore(), [], ProduccionRequest::attributesProduccion());

        $contenedores = [];
        if($request->id_contenedor_red == 1)
        {
            $rules = [
                'cantidad_llenado' => 'required|gt:0',
            ];
            $this->validate($request, $rules, [], ProduccionRequest::attributesProduccion());
            $contenedores = Contenedor::where('id', $request->id_contenedor_red)->get();
        }
        else
        {
            $contenedores = $request->contenedores;
        }


        // Regla de validacion
        try {
            DB::beginTransaction();

            // Crear: Objeto produccion
            $produccion = new Produccion();
            $produccion->fill($request->toArray());
            $produccion->setFechaHora();
            $produccion->lote = '';
            $produccion->cantidad_llenado = $produccion->cantidad_llenado ?? 0;
            $produccion->estado = 1;
            $produccion->save();

            // Actualizar descripcion de lote
            $produccion->lote = $produccion->id;

            // Llenar contenedores
            $tempContadorLlenado = 0;
            foreach ($contenedores as $objContenedor) {
                $contenedor = Contenedor::find($objContenedor["id"]);
                $planta = Contenedor::find($request->id_contenedor);

                $cantidad = ($contenedor->id_tipo_contenedor ==5)?$produccion->cantidad_llenado:($contenedor->capacidad - $contenedor->disponibilidad);
                $requestMovimiento = new Request([
                    'IdEmpleado' => $request->IdEmpleado,
                    'movimiento' =>
                    [
                        'id_tipo_movimiento' => 4,
                        'guia_produccion' => $produccion->lote,
                        'id_contenedor' => $objContenedor["id"],
                        'cantidad' => $cantidad,
                        'saldo' => $contenedor->disponibilidad + $cantidad,
                        'mover_origen' => true,
                        'id_tipo_propietario' => $planta->id_tipo_propietario,
                        'n_iden_propietario' => $planta->n_iden_propietario,
                        'nom_propietario' => $planta->nom_propietario,
                    ]
                ]);

                $movController = new MovimientoController();
                $movController->storeIngreso($requestMovimiento);
                $tempContadorLlenado = $tempContadorLlenado + $cantidad;
            }

            // Actualizar infomracion de produccion
            $produccion->cantidad_llenado = $tempContadorLlenado;
            $produccion->save();

            // Auditoria
            Auditoria::Registrar($request->IdEmpleado, $produccion->getTable(), "Registrar", $produccion->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Registro creado satisfactoriamente'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }

    }

    public function export_guia_pdf(Produccion $produccion)
    {
        $pdf = PDF::loadView('pdf.oxigeno.pdfproduccion', compact('produccion'));
        $pdf_path = 'GUIA PRODUCCION - LOTE ' . $produccion->lote;
        Auditoria::Registrar(Auth::user()->IdEmpleado, $produccion->getTable(), 'Descargo', $produccion->id);

        return $pdf->stream($pdf_path . ' - ' . date('Y-m-d', strtotime($produccion->fecha)) . '.pdf');
    }
}
