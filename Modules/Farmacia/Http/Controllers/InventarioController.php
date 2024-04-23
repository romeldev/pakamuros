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


    // public function __construct()
    // {
    //     //lock saldos on store and destroy
    //     $this->middleware('farm.request:inventario,api', ['only' => ['store', 'destroy']]);
    // }


    // public function index(Request $request)
    // {
        
    //     $records = $this->getData($request)->paginate($request->per_page ?? 10);
   
    //     return InventarioResource::collection($records);
       
    // }
       public function index(Request $request)
       {
    //    $data = Inventario::query()
         $data = Inventario::with(['almacen', 'estadoInventario'])
    //    $data = Inventario::query()
    //    ->with(['Almacen'])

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
    //       public function store(InventarioRequest $request)
    //      {
    //     DB::connection('sigh')->beginTransaction();
    //     try {
    //         $nro = DB::table('sigh.dbo.farmInventario')->select('numeroInventario')->orderBy('numeroInventario', 'desc')->value('numeroInventario');
    //         $valornum = intval($nro);
    //         $numeroInventario = ($nro != null ) ? ($valornum+1):1; 
    //         DB::table('sigh.dbo.farmInventario')->insert([
    //             'idAlmacen'=>$request->idAlmacen,
    //             'numeroInventario'=>strval($numeroInventario),
    //             'FechaCierre'=>$request->FechaCierre,
    //             'FechaCreacion'=>$request->FechaCreacion,
    //            // 'FechaCreacion'=>$request->FechaCreacion = Carbon::now()->format('Y-m-d H:i:s'),
    //             'FechaModificacion'=>$request->FechaModificacion,
    //             'idEstadoInventario'=>$request->idEstadoInventario,
    //             'idUsuario'=>$request->idUsuario,
    //             'idTipoInventario'=>$request->idTipoInventario
    //         ]);
    
    //         // Recuperar el nuevo registro insertado
    //         $newRecord = DB::table('sigh.dbo.farmInventario')->where('numeroInventario', $numeroInventario)->first();
    
    //         DB::connection('sigh')->commit();
    //         $formattedRecord = new InventarioResource($newRecord);

    //         //return redirect()->route('inventario.index')->with('success', 'Registro creado exitosamente');

    
    //         // Devolver el nuevo registro como parte de la respuesta JSON
    //         return response()->json([
    //             'success' => true,
    //             'status'  => 200,
    //             'message' => 'Procesado correctamente',
    //             'data'    => $newRecord // Aquí se incluye el nuevo registro en la respuesta
    //         ], 200);
    //     } catch (\Exception $e) {
    //         DB::connection('sigh')->rollBack();
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }


    public function show(Inventario $inventario)
    {
        // $ingreso = MovIngreso::where('MovNumero', $ingreso)->first();
        // $idAlmacen = $ingreso->idAlmacenDestino;
        // $ingreso->load([
        //     'notaIngreso.atencion.cuenta',
        //     'notaIngreso.comprobante',
        //     'estado',
        //     'tipoConcepto',
        //     'tipoDocumento',
        //     'origen',
        //     'destino',
        //     'detalles.bien',
        //     "detalles.SaldosLoteView" => function ($q) use ($idAlmacen) {
        //         $q->where('Cantidad', '>', 0)->where('idAlmacen', $idAlmacen);
        //     },
        // ]);
        // return response()->json(NotaIngresoShowResource::make($ingreso));

        return new InventarioResource($inventario);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */

    // public function update(Request $request, $id)
    // {
    //     DB::connection('sigh')->beginTransaction();
    //     try{
    //    // dd("holaaaaa"); 
    //     $est = Inventario::findOrFail($id);

    //     $est->idAlmacen = $request->idAlmacen;
    //     $est->numeroInventario = $request->numeroInventario;
    //     $est->FechaCierre = $request->FechaCierre;
    //    // $est->FechaCreacion = date('Y-m-d H:i:s', strtotime($request->FechaCreacion));;
    //     $est->FechaModificacion = $request->FechaModificacion;
    //     $est->idEstadoInventario = ($request->idEstadoInventario == 'Registrado') ? 1 : $request->idEstadoInventario;
    //     $est->idUsuario = $request->idUsuario;
    //     $est->idTipoInventario = $request->idTipoInventario;
       
    //     $est->save();
    //     DB::connection('sigh')->commit();
   
    //    return new InventarioResource($est);
    // }catch(\Exception $e){
    //     DB::connection('sigh')->rollBack();
        
    //     return response()->json($e->getMessage(),500);
    // }
    // }

//     public function update(Request $request, $id)
// {
//     DB::connection('sigh')->beginTransaction();
//     try {
//           // dd("holaaaaa"); 
//         $est = Inventario::findOrFail($id);

//         // Actualiza los atributos del modelo Inventario
//         $est->idAlmacen = $request->idAlmacen;
//         $est->numeroInventario = $request->numeroInventario;
//         $est->FechaCierre = $request->FechaCierre;
//         // $est->FechaCreacion = date('Y-m-d H:i:s', strtotime($request->FechaCreacion));;
//         $est->FechaModificacion = $request->FechaModificacion;
//         $est->idEstadoInventario = ($request->idEstadoInventario == 'Registrado') ? 1 : $request->idEstadoInventario;
//         $est->idUsuario = $request->idUsuario;
//         $est->idTipoInventario = $request->idTipoInventario;

//         return;


//         // Accede a datos del otro modelo (OtroModelo)
//         $otroDato = InventarioCabecera::findOrFail($request->idInventario);
//         // Integra los datos del otro modelo en el proceso de actualización
//        // $est->atributoRelacionado = $otroDato->atributoRelacionado;
//         $est->idProducto = $otroDato->idProducto;
//         $est->Cantidad = $otroDato->Cantidad;
//         $est->Precio = $otroDato->Precio;
//         $est->Total = $otroDato->Total;
//         $est->CantidadSaldo = $otroDato->CantidadSaldo;
//         $est->CantidadFaltante = $otroDato->CantidadFaltante;
//         $est->CantidadSobrante = $otroDato->CantidadSobrante;

//         //Accede a los datos del iventarioCabeceraDetalle
//         $inventarioCD = InventarioCabeceraDetalle::findOrFail($request->idInventario);
//           // Integra los datos del otro modelo en el proceso de actualización
//           $est->idProducto = $inventarioCD->idProducto;
//           $est->Lote = $inventarioCD->Lote;
//           $est->FechaVencimiento = $inventarioCD->FechaVencimiento;
//           $est->IdTipoSalidaBienInsumo = $inventarioCD->IdTipoSalidaBienInsumo;
//           $est->Cantidad = $inventarioCD->Cantidad;
//           $est->Precio = $inventarioCD->Precio;
//           $est->RegistroSanitario = $inventarioCD->RegistroSanitario;
//           $est->CantidadSaldo = $inventarioCD->CantidadSaldo;
//           $est->CantidadFaltante = $inventarioCD->CantidadFaltante;
//           $est->CantidadSobrante = $inventarioCD->CantidadSobrante;
//           $est->EsHistoricoSaldo = $inventarioCD->EsHistoricoSaldo;



//         $est->save();
//         DB::connection('sigh')->commit();

//         return new InventarioResource($est);
//     } catch(\Exception $e) {
//         DB::connection('sigh')->rollBack();
        
//         return response()->json($e->getMessage(),500);
//     }
// }

// public function update(Request $request, $id): Inventario
// {
//     // Encuentra el registro existente en la tabla 'farmInventario'
//     $inventario = Inventario::findOrFail($id);

//     // Actualiza los atributos del modelo 'farmInventario' con los datos proporcionados en la solicitud
//     $inventario->idAlmacen = $request->idAlmacen?? $inventario->idAlmacen;
//     $inventario->FechaModificacion = Carbon::now()->format('Y-m-d');
//     $inventario->FechaCierre = $request->FechaCierre?? $inventario->FechaCierre;
//     $inventario->idEstadoInventario = $request->idEstadoInventario?? $inventario->idEstadoInventario;
//     $inventario->idUsuario = $request->idUsuario?? $inventario->idUsuario;
//     $inventario->idTipoInventario = $request->idTipoInventario?? $inventario->idTipoInventario;

//     // Guarda los cambios en la tabla 'farmInventario'
//     $inventario->save();

//     // Encuentra el registro correspondiente en la tabla 'farmInventarioCabecera'
//     $inventarioCabecera = InventarioCabecera::findOrFail($inventario->idInventario);
//     $inventarioCabecera->idProducto = $inventarioCabecera->idProducto;
//     $inventarioCabecera->Cantidad = $inventarioCabecera->Cantidad;
//     $inventarioCabecera->Precio = $inventarioCabecera->Precio;
//     $inventarioCabecera->Total = $inventarioCabecera->Total;
//     $inventarioCabecera->CantidadSaldo = $inventarioCabecera->CantidadSaldo;
//     $inventarioCabecera->CantidadFaltante = $inventarioCabecera->CantidadFaltante;
//     $inventarioCabecera->CantidadSobrante = $inventarioCabecera->CantidadSobrante;

   
//     $inventarioCabecera->save();

 
//     $inventarioCabeceraDetalle = InventarioCabeceraDetalle::findOrFail($inventario->idInventario);
//     $inventarioCabeceraDetalle->idProducto = $inventarioCabeceraDetalle->idProducto;
//     $inventarioCabeceraDetalle->Lote = $inventarioCabeceraDetalle->Lote;
//     $inventarioCabeceraDetalle->FechaVencimiento = $inventarioCabeceraDetalle->FechaVencimiento;
//     $inventarioCabeceraDetalle->IdTipoSalidaBienInsumo = $inventarioCabeceraDetalle->IdTipoSalidaBienInsumo;
//     $inventarioCabeceraDetalle->Cantidad = $inventarioCabeceraDetalle->Cantidad;
//     $inventarioCabeceraDetalle->Precio = $inventarioCabeceraDetalle->Precio;
//     $inventarioCabeceraDetalle->RegistroSanitario = $inventarioCabeceraDetalle->RegistroSanitario;
//     $inventarioCabeceraDetalle->CantidadSaldo = $inventarioCabeceraDetalle->CantidadSaldo;
//     $inventarioCabeceraDetalle->CantidadFaltante = $inventarioCabeceraDetalle->CantidadFaltante;
//     $inventarioCabeceraDetalle->CantidadSobrante = $inventarioCabeceraDetalle->CantidadSobrante;
//     $inventarioCabeceraDetalle->EsHistoricoSaldo = $inventarioCabeceraDetalle->EsHistoricoSaldo;


   
//     $inventarioCabeceraDetalle->save();

//     return $inventario;
// }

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
                    // // Obtener el modelo del registro a editar
                    // $inventarioCabeceraDetalle = InventarioCabeceraDetalle::where('idCabeceraDetalle', $det['idCabeceraDetalle'])->get();
                
                    // // Actualizar los atributos del modelo
                    // $inventarioCabeceraDetalle->idProducto = $det['idProducto'];
                    // $inventarioCabeceraDetalle->Lote = $det['Lote'];
                    // $inventarioCabeceraDetalle->FechaVencimiento = $det['FechaVencimiento'];
                    // $inventarioCabeceraDetalle->IdTipoSalidaBienInsumo = $det['idTipoSalidaBienInsumo'];
                    // $inventarioCabeceraDetalle->Cantidad = $det['Cantidad'];
                    // $inventarioCabeceraDetalle->Precio = $det['Precio'];
                    // $inventarioCabeceraDetalle->RegistroSanitario = $det['RegistroSanitario'];
                    // // Continuar con otras actualizaciones según sea necesario
                
                    // // Guardar el modelo actualizado
                    // $inventarioCabeceraDetalle->save();
                }

                DB::commit(); // Confirma los cambios en la base de datos
                return $inventario; // Devuelve el objeto 'Inventario' actualizado
            } catch (\Exception $e) {
                DB::rollBack(); // Revierte cualquier cambio en la base de datos si ocurre una excepción
                // Puedes manejar la excepción aquí, por ejemplo, registrándola o devolviendo un mensaje de error
                throw new \Exception("Error al actualizar el inventario: " . $e->getMessage());
            }
        }

            // public function destroyI(Inventario $est, $id)
            //     {
            //         DB::connection('sigh')->beginTransaction();
            //         try {
            //             //dd($est);
            //             $result = DB::table('sigh.dbo.farmInventario')->where('idInventario', $id);
            //             $result->delete();
            //         //4  return response()->json(['deleted' => $result]);
                    

            //         } catch (\Exception $e) {
            //             DB::connection('sigh')->rollBack();
                        
            //             return response()->json($e->getMessage(), 500);
            //         }
            // } 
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
             
        
   
    // private function getData() {
    //     $query = Inventario::query();
    //     return $query;
    // }

            // public function destroy(Inventario $inventario)
            // {
            // DB::beginTransaction();
            // try {
            //     // Elimina el registro de Inventario
           

            //     // Elimina los registros de InventarioCabecera asociados al inventario
            //     $inventario->InventarioCabecera()->delete();

            //     // Recorre todos los InventarioCabecera relacionados con el inventario y elimina los InventarioCabeceraDetalle asociados
            //     $inventario->InventarioCabecera->each(function ($inventarioCabecera) {
            //         $inventarioCabecera->InventarioCabeceraDetalle()->delete();
            //     });
            //     $inventario->delete();

            //     DB::commit();
            //     return response()->json([ 'message' => 'Los registros han sido eliminados correctamente.' ]);
            // } catch (\Exception $e) {
            //     DB::rollBack();
            //     return response()->json($e->getMessage(), 500);
            // }
            // }
           
         
        }

