<?php
namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
//use Modules\Farmacia\Models\Almacen;
//use App\Models\Farmacia\FarmAlmacen;

use Modules\Farmacia\Models\Inventario;

//use Modules\Farmacia\Models\MovIngreso;

use Illuminate\Contracts\Support\Renderable;
use Modules\Farmacia\Models\InventarioCabecera;
use Modules\Farmacia\Http\Requests\InventarioRequest;
use Modules\Farmacia\Models\InventarioCabeceraDetalle;
use Modules\Farmacia\Http\Resources\InventarioResource;


class InventarioController extends Controller
{

    public function index(Request $request)
    {
        $data = Inventario::with(['almacen', 'estadoInventario'])

        ->paginate($request->itemsPerPage?? 10);
        return InventarioResource::collection($data);
    }

    public function store(InventarioRequest $request)
        {
            DB::connection('sigh')->beginTransaction();
            try {

                 $inventario = Inventario::store($request);
                 DB::connection('sigh')->commit();
            } catch (\Throwable $th) {
                 DB::connection('sigh')->rollBack();
                 return response()->json(['message' => $th->getMessage()], 500);
            }
            return response()->json('Ok', 200);
        }

    public function show(Inventario $inventario)
    {
        return new InventarioResource($inventario);
    }

        public function update(Request $request, $id): Inventario
        {
            DB::beginTransaction(); // Inicia una transacción en la base de datos
            try {
                // Encuentra el registro existente en la tabla 'farmInventario'
                $inventario = Inventario::findOrFail($id);

                // Actualiza los atributos del modelo 'farmInventario' con los datos proporcionados en la solicitud
                $inventario->idAlmacen = $request->idAlmacen ?? $inventario->idAlmacen;
              //  $inventario->FechaModificacion = Carbon::now()->format('Y-m-d');
                $inventario->FechaModificacion = $request->FechaModificacion ?? $inventario->FechaModificacion;
                $inventario->FechaCierre = $request->FechaCierre ?? $inventario->FechaCierre;
                $inventario->idEstadoInventario = $request->idEstadoInventario ?? $inventario->idEstadoInventario;
                $inventario->idUsuario = $request->idUsuario ?? $inventario->idUsuario;
                $inventario->idTipoInventario = $request->idTipoInventario ?? $inventario->idTipoInventario;

                // Guarda los cambios en la tabla 'farmInventario'
                $inventario->save();

                // Encuentra el registro correspondiente en la tabla 'farmInventarioCabecera'
                $cabecera = $request->Detalles;

                foreach ($cabecera as $cab) {
                    InventarioCabecera::where('idCabecera', $cab['idCabecera'])->update([
                        'idProducto' => $cab['idProducto'],
                        'Cantidad' => $cab['Cantidad'],
                        'Precio' => $cab['Precio'],
                        'Total' => $cab['Total'],
                      //  'IdTipoSalidaBienInsumo' => $cab['IdTipoSalidaBienInsumo'],
                        'Precio' => $cab['Precio'],
                     //   'RegistroSanitario' => $cab['RegistroSanitario'],
                    ]);
                }
                // Encuentra el registro correspondiente en la tabla 'farmInventarioCabeceraDetalle'
                $cabeceraDetalles = $request->DetallesProductos;

                foreach ($cabeceraDetalles as $det) {
                    InventarioCabeceraDetalle::where('idCabeceraDetalle', $det['idCabeceraDetalle'])->update([
                        'FechaVencimiento' => $det['FechaVencimiento'],
                        'Cantidad' => $det['Cantidad'],
                        'idProducto' => $det['idProducto'],
                        'Lote' => $det['Lote'],
                        'IdTipoSalidaBienInsumo' => $det['idTipoSalidaBienInsumo'],
                        'Precio' => $det['Precio'],
                        'RegistroSanitario' => $det['RegistroSanitario'],
                    ]);

                }

                DB::commit(); // Confirma los cambios en la base de datos
                return $inventario; // Devuelve el objeto 'Inventario' actualizado
            } catch (\Exception $e) {
                DB::rollBack(); // Revierte cualquier cambio en la base de datos si ocurre una excepción
                // Puedes manejar la excepción aquí, por ejemplo, registrándola o devolviendo un mensaje de error
                throw new \Exception("Error al actualizar el inventario: " . $e->getMessage());
            }
        }


                public function destroy(Inventario $est, $id)
                    {
                        DB::connection('sigh')->beginTransaction();
                        try {
                            // Obtenemos el registro que queremos eliminar
                            $inventario = DB::table('sigh.dbo.farmInventario')->where('idInventario', $id)->first();

                            // Verificamos si el registro existe antes de intentar eliminarlo
                            if ($inventario) {
                                // Eliminamos el registro
                                DB::table('sigh.dbo.farmInventario')->where('idInventario', $id)->delete();
                                DB::connection('sigh')->commit();
                                return response()->json(['message' => 'Registro eliminado correctamente']);
                            } else {
                                // Si el registro no existe, lanzamos un error
                                throw new \Exception("El registro con ID $id no existe.");
                            }
                        } catch (\Exception $e) {
                            DB::connection('sigh')->rollBack();
                            return response()->json($e->getMessage(), 500);
                        }
                }

            // public function destroyD(InventarioCabeceraDetalle $inventarioC, $id)
            // {
            //     DB::connection('sigh')->beginTransaction();
            //     try {
            //         // Realizar una selección para obtener el registro que se va a eliminar
            //         $result = DB::table('sigh.dbo.farmInventarioDetalle')->where('idCabeceraDetalle', $id)->first();
                    
            //         // Verificar si se encontró el registro antes de intentar eliminarlo
            //         if ($result) {
            //             // Eliminar el registro
            //             DB::table('sigh.dbo.farmInventarioDetalle')->where('idCabeceraDetalle', $id)->delete();
            //         } else {
            //             // Si el registro no se encuentra, lanzar una excepción o manejar el error según sea necesario
            //             throw new \Exception("El registro con ID $id no existe.");
            //         }
            
            //         // Confirmar la transacción si la operación de eliminación fue exitosa
            //         DB::connection('sigh')->commit();
            
            //         // Devolver una respuesta JSON indicando que se eliminó el registro correctamente
            //         return response()->json(['message' => 'Registro eliminado correctamente']);
            //     } catch (\Exception $e) {
            //         // Revertir la transacción en caso de error
            //         DB::connection('sigh')->rollBack();
            
            //         // Devolver una respuesta JSON con el mensaje de error
            //         return response()->json($e->getMessage(), 500);
            //     }
            //   }

            public function destroyD($id)
            {
                DB::connection('sigh')->beginTransaction();
                try {
                    // Realizar una selección para obtener el registro que se va a eliminar
                    $result = DB::table('sigh.dbo.farmInventarioDetalle')->where('idCabeceraDetalle', $id)->first();

                    // Verificar si se encontró el registro antes de intentar eliminarlo
                    if ($result) {
                        // Eliminar el registro
                        DB::table('sigh.dbo.farmInventarioDetalle')->where('idCabeceraDetalle', $id)->delete();
                    } else {
                        // Si el registro no se encuentra, lanzar una excepción o manejar el error según sea necesario
                        throw new \Exception("El registro con ID $id no existe.");
                    }

                    // Confirmar la transacción si la operación de eliminación fue exitosa
                    DB::connection('sigh')->commit();

                    // Devolver una respuesta JSON indicando que se eliminó el registro correctamente
                    return response()->json(['message' => 'Registro eliminado correctamente']);
                } catch (\Exception $e) {
                    // Revertir la transacción en caso de error
                    DB::connection('sigh')->rollBack();

                    // Devolver una respuesta JSON con el mensaje de error
                    return response()->json($e->getMessage(), 500);
                }
              }

              public function detalle_del($id){
                DB::connection('sigh')->beginTransaction();
                try {
                    // Realizar una selección para obtener el registro que se va a eliminar
                    $result = DB::table('sigh.dbo.farmInventarioCabecera')->where('idCabecera', $id)->first();

                    // Verificar si se encontró el registro antes de intentar eliminarlo
                    if ($result) {
                        // Eliminar el registro
                        DB::table('sigh.dbo.farmInventarioCabecera')->where('idCabecera', $id)->delete();
                    } else {
                        // Si el registro no se encuentra, lanzar una excepción o manejar el error según sea necesario
                        throw new \Exception("El registro con ID $id no existe.");
                    }

                    // Confirmar la transacción si la operación de eliminación fue exitosa
                    DB::connection('sigh')->commit();

                    return response()->json(['response' => 'success','message' => 'Registro eliminado correctamente']);
                } catch (\Exception $e) {
                    // Revertir la transacción en caso de error
                    DB::connection('sigh')->rollBack();

                    // Devolver una respuesta JSON con el mensaje de error
                    return response()->json(['response' => 'error','message' => $e->getMessage()]);
                }

              }

        }

