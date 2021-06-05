<?php

namespace App\Http\Controllers\Oxigeno;

use App\Http\Controllers\Controller;
use App\Http\Requests\MovimientoRequest;
use App\Models\Auditoria;
use App\Models\Oxigeno\Contenedor;
use App\Models\Oxigeno\Movimiento;
use App\Models\Oxigeno\Servicio;
use App\Models\Oxigeno\TipoMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MovimientoController extends Controller
{
    const defaultPageSize = 9;

    public function search(Request $request)
    {
        $tipoBusqueda = $request->tipo;
        $paramBusqueda = $request->parametro;
        $pageSize = $request->pagesize ?? self::defaultPageSize;
        $resultados = null;
        $condicional            = "1 = 1";
        $condicionalContenedor  = "1 = 1";
        $movimiento = $request->movimiento;
        $idsTipoMovimiento = TipoMovimiento::where('tipo', $movimiento)->pluck('id');

        if(isset($paramBusqueda))
        {
            switch ($tipoBusqueda) {
                case 'tipo_movimiento':
                    {
                        $condicional = "id_tipo_movimiento = $paramBusqueda";
                    };
                    break;
                case 'tipo_contenedor':
                    {
                        $idContenedores = "0";
                        $contenedores = Contenedor::where('id_tipo_contenedor', $paramBusqueda)->pluck('id')->toArray();
                        if(count($contenedores)>0)
                        {
                            $idContenedores = implode(", ", $contenedores);
                        }

                        $condicional = "id_contenedor in ($idContenedores)";
                    };
                    break;
                case 'fecha':
                    {
                        $condicional = "fecha = '$paramBusqueda'";
                    };
                    break;
                case 'serie':
                    {
                        $contenedoresId = Contenedor::where('serie', 'like', '%'.$paramBusqueda.'%')->pluck('id');
                        $condicional = count($contenedoresId) == 0 ? $condicionalContenedor : "id_contenedor in (";
                        foreach ($contenedoresId as $id)
                        {
                            $condicional.=$id . ",";
                        }
                        $condicional.= count($contenedoresId) == 0 ? "":"0)";
                    };
                    break;
                default:
                    {
                        $condicional = "true = true";
                    };
            }
        }

        $resultados = Movimiento::with(['tipo_movimiento', 'contenedor'])
            ->whereIn('id_tipo_movimiento', $idsTipoMovimiento)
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
            $movimiento = Movimiento::with(['tipo_movimiento', 'contenedor', 'tipo_receta', 'carta_garantia'])->find($request->id);
            if($movimiento)
            {
                return ['status' => 200, 'message' => 'OK', 'output' => $movimiento];
            } else {
                throw new Exception("No se encontró el registro");
            }
        }
        catch (\Exception $e)
        {
            return ['status' => 200, 'message' => $e->getMessage()];
        }
    }

    public function storeConsumo(Request $request)
    {

        // Validaciones acorde al tipo de consumo
        $request->merge($request->movimiento);
        switch ((int)$request->id_tipo_movimiento) {
            // Consumo interno
            case 5:
                $this->validate($request, MovimientoRequest::rulesStoreConsumoInterno(), [], MovimientoRequest::attributesMovimiento());
                break;
            // Donación
            case 6:
                $this->validate($request, MovimientoRequest::rulesStoreConsumoDonacion(), [], MovimientoRequest::attributesMovimiento());
                $request->request->remove('cod_cie10');
                $request->request->remove('des_cie10');
                $request->request->remove('cmp_medico');
                $request->request->remove('nom_medico');
                break;
            // Venta
            case 7:
                $this->validate($request, MovimientoRequest::rulesStoreConsumoVenta(), [], MovimientoRequest::attributesMovimiento());
                break;
            // Transferencia
            case 8:
                $this->validate($request, MovimientoRequest::rulesStoreConsumoTransferencia(), [], MovimientoRequest::attributesMovimiento());
                $request->request->remove('cod_cie10');
                $request->request->remove('des_cie10');
                $request->request->remove('cmp_medico');
                $request->request->remove('nom_medico');
                break;
            // otros
            default:
                throw new \Exception("Verifique: Tipos de movimiento no conincide con consumo");
        }

        // Validar tipo de destino
        switch($request->tipo_destino)
        {
            case 'INTERNO':
                $rules = [
                    'id_servicio_actual' => 'required'
                ];
                $this->validate($request, $rules, [], MovimientoRequest::attributesMovimiento());
                $request->request->remove('ubicacion_actual');
                break;
            case 'EXTERNO':
                $rules = [
                    'ubicacion_actual' => 'required',
                ];
                $this->validate($request, $rules, [], MovimientoRequest::attributesMovimiento());
                $request->merge(['id_servicio_actual' => 1277]);
                break;
            case 'SIN MOVIMIENTO':
                $request->request->remove('id_servicio_actual');
                $request->request->remove('ubicacion_actual');
                break;
            default:
                throw new \Exception("Tipo de destino indicado no es válido");
        }

        // Validar si registra carta
        if ($request->registra_carta)
        {
            $rules = [
                'id_carta_garantia' => "required",
            ];
            $this->validate($request, $rules, [], MovimientoRequest::attributesMovimiento());
        }

        // Cantidad sea menor o igual que la disponibilidad del contenedor
        $cantidadContenedor = Contenedor::find($request->id_contenedor)->disponibilidad;
        $rules = [
            'cantidad' => "required|gt:0|lte:$cantidadContenedor",
        ];
        $this->validate($request, $rules, MovimientoRequest::messagesMovimiento(), MovimientoRequest::attributesMovimiento());
        try
        {
            DB::beginTransaction();

            // Registrar datos
            $movimiento = Movimiento::registrar($request->toArray());

            // Actualizar stock en base a movimiento
            Movimiento::actualizarStockContenedor($movimiento);

            // Actualizar ubicacion en base al movimiento
            Movimiento::actualizarUbicacionContenedor($movimiento);

            DB::commit();
            return ['status' => 200, 'message' => 'Registro creado satisfactoriamente'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function bajaConsumo(Request $request)
    {
        try
        {
            DB::beginTransaction();
            $movimiento = Movimiento::find($request->id);

            // VERIFICAR QUE ESTE HAYA SIDO EL ULTIMO MOVIMIENTO EN EL CONTENEDOR, PARA REVERTIR
            $validaciones = Movimiento::where('id_contenedor', $movimiento->id_contenedor)->orderBy('id', 'desc')->first();
            if ($movimiento->id != $validaciones->id)
            {
                throw new \Exception("El contenedor ha tenido movimientos de consumo/ingreso más recientes, por lo que ya no puede realizar esta operación");
            }

            $movimiento->observacion = $request->observacion;
            $movimiento->fecha_baja = date('Y-m-d');
            $movimiento->estado = 'BAJA';
            $movimiento->save();

            // Revertir consumo y ubicación de cilindro
            Movimiento::revertirStockContenedor($movimiento);
            Movimiento::revertirUbicacionContenedor($movimiento);

            Auditoria::Registrar($request->IdEmpleado, $movimiento->getTable(), "BAJA", $movimiento->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Devolución satisfactoria'];
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function retornar(Request $request)
    {
        try
        {
            DB::beginTransaction();
            $movimiento = Movimiento::find($request->id);

            // VERIFICAR QUE ESTE HAYA SIDO EL ULTIMO MOVIMIENTO EN EL CONTENEDOR, PARA REVERTIR
            $validaciones = Movimiento::where('id_contenedor', $movimiento->id_contenedor)->orderBy('id', 'desc')->first();
            if ($movimiento->id != $validaciones->id)
            {
                throw new \Exception("El contenedor ha tenido movimientos de consumo/ingreso más recientes, por lo que ya no puede realizar esta operación");
            }

            Movimiento::revertirUbicacionContenedor($movimiento);
            Auditoria::Registrar($request->IdEmpleado, $movimiento->getTable(), "RETORNAR", $movimiento->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Retorno satisfactorio'];
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    public function devolucionConsumo(Request $request)
    {
        try
        {
            DB::beginTransaction();
            $movimiento = Movimiento::find($request->id);

            // VERIFICAR QUE ESTE HAYA SIDO EL ULTIMO MOVIMIENTO EN EL CONTENEDOR, PARA REVERTIR
            $validaciones = Movimiento::where('id_contenedor', $movimiento->id_contenedor)->orderBy('id', 'desc')->first();
            if ($movimiento->id != $validaciones->id)
            {
                throw new \Exception("El contenedor ha tenido movimientos de consumo/ingreso más recientes, por lo que ya no puede realizar esta operación");
            }

            $movimiento->observacion = $request->observacion;
            $movimiento->fecha_devolucion = date('Y-m-d');
            $movimiento->estado = 'DEVOLUCIÓN';
            $movimiento->save();

            // Revertir consumo y ubicación de cilindro
            Movimiento::revertirStockContenedor($movimiento);
            Movimiento::revertirUbicacionContenedor($movimiento);

            Auditoria::Registrar($request->IdEmpleado, $movimiento->getTable(), "DEVOLUCION", $movimiento->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Devolución satisfactoria'];
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    // INGRESOS
    public function storeIngreso(Request $request)
    {

        // Validaciones acorde al tipo de consumo
        $request->merge($request->movimiento);

        switch ((int)$request->id_tipo_movimiento)
        {
            // Orden de compra
            case 1:
                $this->validate($request, MovimientoRequest::rulesStoreIngresoOrdenCompra(), [], MovimientoRequest::attributesMovimiento());
                break;
            // Donacion
            case 2:
                $this->validate($request, MovimientoRequest::rulesStoreIngresoDonacion(), [], MovimientoRequest::attributesMovimiento());
                break;
            // Transferencia
            case 3:
                $this->validate($request, MovimientoRequest::rulesStoreIngresoTransferencia(), [], MovimientoRequest::attributesMovimiento());
                break;
            // Produccion
            case 4:
                $this->validate($request, MovimientoRequest::rulesStoreIngresoProduccion(), [], MovimientoRequest::attributesMovimiento());
                break;
            // otros
            default:
                throw new \Exception("Verifique: Tipos de movimiento no coninciden con ingreso.");
        }

        // Validar capacidad a llenar no supere el total
        $contenedor = Contenedor::find($request->id_contenedor);
        $maximoLlenar = $contenedor->capacidad - $contenedor->disponibilidad;
        $rules = [
            'cantidad' => "gt:0|lte:{$maximoLlenar}"
        ];
        $this->validate($request, $rules, [], MovimientoRequest::attributesMovimiento());

        try
        {
            DB::beginTransaction();

            // Registrar datos
            $movimiento = new Movimiento();
            $movimiento->fill($request->toArray());
            $movimiento->setFechaHora();
            $movimiento->save();

            // Actualizar stock de contenedor
            $contenedor->disponibilidad = $contenedor->disponibilidad + $movimiento->cantidad;
            $contenedor->save();

            // Guardar ubicacion anterior
            $movimiento->id_servicio_anterior           = $contenedor->id_servicio_actual;
            $movimiento->ubicacion_anterior             = $contenedor->ubicacion_actual;

            // Actualizar ubicacion del contenedor
            if($request->mover_origen)
            {
                $contenedor->es_origen                      = 1;
                $contenedor->id_servicio_actual             = $contenedor->id_servicio_origen;
                $contenedor->ubicacion_actual               = Servicio::find($contenedor->id_servicio_actual)->Nombre;
                $contenedor->save();
            }

            // Guardar ubicacion actual
            $movimiento->id_servicio_actual           = $contenedor->id_servicio_actual;
            $movimiento->ubicacion_actual             = $contenedor->ubicacion_actual;
            $movimiento->save();


            // *******************************************************

            // Auditoria
            Auditoria::Registrar($request->IdEmpleado, $movimiento->getTable(), "Registrar", $movimiento->id);
            DB::commit();

            return ['status' => 200, 'message' => 'Registro creado satisfactoriamente'];
        } catch (\Exception $e) {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }

    // BAJA
    public function bajaIngreso(Request $request)
    {
        try
        {
            DB::beginTransaction();
            $movimiento = Movimiento::find($request->id);

            // VERIFICAR QUE ESTE HAYA SIDO EL ULTIMO MOVIMIENTO EN EL CONTENEDOR, PARA REVERTIR
            $validaciones = Movimiento::where('id_contenedor', $movimiento->id_contenedor)->orderBy('id', 'desc')->first();
            if ($movimiento->id != $validaciones->id)
            {
                throw new \Exception("El contenedor ha tenido movimientos de consumo/ingreso más recientes, por lo que ya no puede realizar esta operación");
            }

            $movimiento->observacion = $request->observacion;
            $movimiento->fecha_baja = date('Y-m-d');
            $movimiento->estado = 'BAJA';
            $movimiento->save();

            // Revertir consumo y ubicación de cilindro
            $contenedor = Contenedor::find($movimiento->id_contenedor);

            $contenedor->id_servicio_actual     = $movimiento->id_servicio_anterior;
            $contenedor->ubicacion_actual       = $movimiento->ubicacion_anterior;

            if($movimiento->mover_origen)
            {
                $contenedor->es_origen = false;
            }

            $contenedor->disponibilidad = $contenedor->disponibilidad - $movimiento->cantidad;
            $contenedor->fecha_baja = date('Y-m-d');
            $contenedor->save();

            Auditoria::Registrar($request->IdEmpleado, $movimiento->getTable(), "BAJA", $movimiento->id);

            DB::commit();
            return ['status' => 200, 'message' => 'Baja satisfactoria'];
        }
        catch (\Exception $e)
        {
            DB::rollBack();
            return ['status' => 500, 'message' => $e->getMessage()];
        }
    }
}
