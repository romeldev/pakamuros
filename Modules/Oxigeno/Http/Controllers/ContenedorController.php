<?php

namespace Modules\Oxigeno\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContenedorRequest;
use App\Models\Auditoria;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Movimiento;
use App\Models\Oxigeno\Servicio;
use App\Models\Oxigeno\TipoContenedor;
use Carbon\Carbon;
use Dompdf\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContenedorController extends Controller
{
    const defaultPageSize = 9;

    public function select(Request $request)
    {
        $consulta = $request->consulta;
        $contenedores = [];
        switch ($consulta) {
            case 'S': {
                    $tipoContenedorPlanta = TipoContenedor::where('produccion', 1)->where('estado', 1)->pluck('id');
                    $contenedores = Contenedor::with(['tipo_propietario'])
                        ->where('es_origen', 1)
                        ->where('estado', 1)
                        ->where('disponibilidad', '>', 0)
                        ->whereNotIn('id_tipo_contenedor', $tipoContenedorPlanta)->get();
                }
                break;
            case 'I': {
                    $tipoContenedorPlanta = TipoContenedor::where('produccion', 1)->where('estado', 1)->pluck('id');
                    $contenedores = Contenedor::with(['tipo_propietario'])
                        ->where('estado', 1)
                        ->where('es_origen', 1)
                        ->where('id_tipo_contenedor', '!=', 5)
                        ->whereRaw('disponibilidad < capacidad')
                        ->whereNotIn('id_tipo_contenedor', $tipoContenedorPlanta)->get();
                }
                break;
            case 'IP': {
                    $tipoContenedorPlanta = TipoContenedor::where('produccion', 1)->where('estado', 1)->pluck('id');
                    $contenedores = Contenedor::with(['tipo_propietario'])->where('estado', 1)->whereIn('id_tipo_contenedor', $tipoContenedorPlanta)->get();
                }
                break;
            case 'IPR': {
                    $contenedores = Contenedor::with(['tipo_propietario'])->whereRaw('disponibilidad < capacidad')->where('estado', 1)->whereIn('id_tipo_contenedor', [1, 5])->get();
                }
                break;
            case 'TRASIEGO-ABASTECIDO': {
                    $contenedores = Contenedor::with(['tipo_propietario'])
                        ->whereRaw('disponibilidad < capacidad')
                        ->where('es_origen', 1)
                        ->where('estado', 1)
                        ->whereIn('id_tipo_contenedor', [1])->get();
                }
                break;
            case 'TRASIEGO-ABASTECEDOR': {
                    $exceptoId = $request->id;
                    $contenedores = Contenedor::with(['tipo_propietario'])
                        ->whereRaw('disponibilidad > 0')
                        ->where('es_origen', 1)
                        ->where('estado', 1)
                        ->where('id', '!=', $exceptoId)
                        ->whereIn('id_tipo_contenedor', [1])->get();
                }
                break;
        }
        return $contenedores;
    }
    public function selectFromHospitalJaen(Request $request)
    {
        $contenedores = DB::table('ox_contenedor')
            ->select('ox_contenedor.id', 'id_tipo_contenedor', 'disponibilidad', 'capacidad', 'serie', 'n_iden_propietario', 'tc.descripcion as tipo')
            ->join('ox_tipo_contenedor as tc', 'id_tipo_contenedor', 'tc.id')
            ->whereRaw("ox_contenedor.estado = 1 AND n_iden_propietario = '20230089630' AND ox_contenedor.id_tipo_contenedor IN (1,5)")
            ->get();
        return $contenedores;
    }

    public function search(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::defaultPageSize;
        $resultados = null;
        $condicional = "";

        switch ($tipoBusqueda) {
            case 'serie': {
                    $condicional = "serie like '%$paramBusqueda%'";
                };
                break;
        }

        $resultados = Contenedor::with(['marca', 'tipo_contenedor', 'tipo_propietario'])
            ->whereRaw($condicional)
            ->orderBy('id', 'desc')
            ->paginate($pageSize);

        if (!$resultados->isEmpty()) {
            return ['status' => 200, 'message' => 'OK', 'respuesta' => $resultados];
        } else {
            return ['status' => 200, 'message' => 'No se encontraron registros', 'respuesta' => []];
        }
    }

    public function show(Request $request)
    {
        try {
            $contenedor = Contenedor::with('tipo_propietario', 'marca', 'tipo_contenedor')->find($request->id);
            if ($contenedor) {
                return ['status' => 200, 'message' => 'OK', 'respuesta' => $contenedor];
            } else {
                throw new Exception("No se encontró el registro");
            }
        } catch (\Exception $e) {
            return ['status' => 200, 'message' => $e->getMessage()];
        }
    }

    public function store(Request $request)
    {
        $request->merge($request->contenedor);
        switch ((int)$request->id_tipo_contenedor) {
            case 1:
            case 2:
            case 3:
                $this->validate($request, ContenedorRequest::rulesStoreOtros(), [], ContenedorRequest::attributesContenedor());
                break;
            case 4:
                $this->validate($request, ContenedorRequest::rulesStorePlantaProductora(), [], ContenedorRequest::attributesContenedor());
                break;
            default:
                return ['status' => 500, 'message' => "Seleccione un tipo de contenedor admitido."];
        }

        try {

            DB::beginTransaction();
            $requestContenedor = $request->contenedor;
            $requestContenedor["IdEmpleado"] = $request->IdEmpleado;
            $requestContenedor["estado"] = 1;
            $requestContenedor["capacidad"] = $requestContenedor["capacidad"] ?? 0;
            $requestContenedor["capacidad_produccion"] = $requestContenedor["capacidad_produccion"] ?? 0;
            $requestContenedor["ubicacion_actual"] = Servicio::find($requestContenedor["id_servicio_actual"])->Nombre;
            $contenedor = Contenedor::registrar($requestContenedor);
            Contenedor::registrarStockInicial($contenedor);

            DB::commit();
            return ['status' => 200, 'message' => 'Registro creado satisfactoriamente'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function update(Request $request)
    {
        $request->merge($request->contenedor);
        switch ((int)$request->id_tipo_contenedor) {
            case 1:
            case 2:
            case 3:
                $this->validate($request, ContenedorRequest::rulesUpdateOtros(), [], ContenedorRequest::attributesContenedor());
                break;
            case 4:
                $this->validate($request, ContenedorRequest::rulesUpdatePlantaProductora(), [], ContenedorRequest::attributesContenedor());
                break;
            default:
                return ['status' => 500, 'message' => "Seleccione un tipo de contenedor admitido."];
        }

        try {
            $request->request->remove('id_tipo_contenedor');
            $request->request->remove('disponibilidad');
            $request->request->remove('id_servicio_actual');
            $request->request->remove('id_servicio_origen');
            $request->request->remove('ubicacion_actual');
            $request->request->remove('es_origen');
            $request->request->remove('estado');


            DB::beginTransaction();
            $requestContenedor = $request->toArray();
            $contenedor = Contenedor::find($requestContenedor["id"]);
            $contenedor->fill($requestContenedor);
            $contenedor->save();

            Auditoria::Registrar($request->IdEmpleado, $contenedor->getTable(), 'Actualizar', $contenedor->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Registro actualizado satisfactoriamente'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function baja(Request $request)
    {
        try {
            DB::beginTransaction();
            $contenedor = Contenedor::find($request->id);
            $contenedor->fecha_baja = date('Y-m-d');
            $contenedor->motivo_baja = $request->motivo_baja;
            $contenedor->usuario_baja = $request->IdEmpleado;
            $contenedor->estado = 0;
            $contenedor->save();

            Auditoria::Registrar($request->IdEmpleado, $contenedor->getTable(), "BAJA", $contenedor->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Baja satisfactoria'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function ajuste(Request $request)
    {
        $this->validate($request, ContenedorRequest::rulesAjusteDisponibilidad(), [], ContenedorRequest::attributesContenedor());
        try {
            DB::beginTransaction();

            // Encontrar contenedor
            $contenedor = Contenedor::find($request->id_contenedor);

            // Calcular cantidad de ajuste
            $cantidadAjuste = $request->nueva_disponibilidad - $contenedor->disponibilidad;

            // Actualizar contenedor
            $contenedor->disponibilidad = $request->nueva_disponibilidad;
            $contenedor->save();

            // Registrar movimiento
            $movimiento = new Movimiento();
            $movimiento->id_tipo_movimiento = 11;
            $movimiento->id_contenedor = $contenedor->id;
            $movimiento->cantidad = $cantidadAjuste;
            $movimiento->saldo = $contenedor->disponibilidad;
            $movimiento->id_servicio_actual = $contenedor->id_servicio_actual;
            $movimiento->id_servicio_anterior = $contenedor->id_servicio_anterior;
            $movimiento->ubicacion_anterior = $contenedor->ubicacion_anterior;
            $movimiento->estado = 'ACTIVO';
            $movimiento->tipo_destino = "SIN MOVIMIENTO";
            $movimiento->setFechaHora();
            $movimiento->save();

            // Registro de auditoria
            Auditoria::Registrar($request->IdEmpleado, $contenedor->getTable(), "AJUSTE", $contenedor->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Ajuste satisfactorio'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
}
