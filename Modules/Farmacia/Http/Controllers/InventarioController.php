<?php
namespace Modules\Farmacia\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

//use Modules\Farmacia\Models\Almacen;
use App\Models\Farmacia\FarmAlmacen;

use Modules\Farmacia\Models\Inventario;

use Modules\Farmacia\Models\MovIngreso;

use Illuminate\Contracts\Support\Renderable;
use Modules\Farmacia\Http\Requests\InventarioRequest;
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

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    // public function store(InventarioRequest $request)
    // {
    //     DB::connection('sigh')->beginTransaction();
    //     try{
    //           //dd("hola");
    //          // die();
    //          //$nro = DB::table('sigh.dbo.farmInventario');

    //           $nro = DB::table('sigh.dbo.farmInventario')->select('numeroInventario')->orderBy('numeroInventario', 'desc')->value('numeroInventario');
    //           $valornum = intval($nro);
    //           $numeroInventario = ($nro != null ) ? ($valornum+1):1; 
    //           DB::table('sigh.dbo.farmInventario')->insert([
    //             //'idInventario'=>$idInventario,
    //            // 'IdAlmacenDestino'=>$request->IdAlmacenDestino,
    //             'idAlmacen'=>$request->idAlmacen,
    //             'numeroInventario'=>strval($numeroInventario),
    //             'FechaCierre'=>$request->FechaCierre,
    //             'FechaCreacion'=>$request->FechaCreacion,
    //             'FechaModificacion'=>$request->FechaModificacion,
    //             'idEstadoInventario'=>$request->idEstadoInventario,
    //             'idUsuario'=>$request->idUsuario,
    //             'idTipoInventario'=>$request->idTipoInventario
                
    //         ]);
            
    //         return response()->json([
    //             'success' => true,
    //             'status'  => 200,
    //             'message'=>'Procesado correctamente',       
    //         ],
    //         200);
           
    //        }catch(\Exception $e){
    //         DB::connection('sigh')->rollBack();
            
    //         return response()->json($e->getMessage(),500);
    //     }
    // }
          public function store(InventarioRequest $request)
         {
        DB::connection('sigh')->beginTransaction();
        try {
            $nro = DB::table('sigh.dbo.farmInventario')->select('numeroInventario')->orderBy('numeroInventario', 'desc')->value('numeroInventario');
            $valornum = intval($nro);
            $numeroInventario = ($nro != null ) ? ($valornum+1):1; 
            DB::table('sigh.dbo.farmInventario')->insert([
                'idAlmacen'=>$request->idAlmacen,
                'numeroInventario'=>strval($numeroInventario),
                'FechaCierre'=>$request->FechaCierre,
                'FechaCreacion'=>$request->FechaCreacion,
               // 'FechaCreacion'=>$request->FechaCreacion = Carbon::now()->format('Y-m-d H:i:s'),
                'FechaModificacion'=>$request->FechaModificacion,
                'idEstadoInventario'=>$request->idEstadoInventario,
                'idUsuario'=>$request->idUsuario,
                'idTipoInventario'=>$request->idTipoInventario
            ]);
    
            // Recuperar el nuevo registro insertado
            $newRecord = DB::table('sigh.dbo.farmInventario')->where('numeroInventario', $numeroInventario)->first();
    
            DB::connection('sigh')->commit();
            $formattedRecord = new InventarioResource($newRecord);

            //return redirect()->route('inventario.index')->with('success', 'Registro creado exitosamente');

    
            // Devolver el nuevo registro como parte de la respuesta JSON
            return response()->json([
                'success' => true,
                'status'  => 200,
                'message' => 'Procesado correctamente',
                'data'    => $newRecord // Aquí se incluye el nuevo registro en la respuesta
            ], 200);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }









      // return new InventarioResource($nro);
                // return redirect() ->route ('inventario.show');
               // $inventario = (new Inventario())->saveData($request);
              //return new InventarioResource($idInventario);

    // public function store(InventarioRequest $request)
    // {
    //     DB::connection('sigh')->beginTransaction();
    //     try {
    //         $inventario = Inventario::store($request);
    //         DB::connection('sigh')->commit();
    //     } catch (\Throwable $th) {
    //         DB::connection('sigh')->rollBack();
    //         return response()->json(['message' => $th->getMessage()], 500);
    //     }
    //     return response()->json('Ok', 200);
    // }   

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    // public function show($id)
    // {
    //     return view('common::show');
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

    public function update(Request $request, $id)
    {
        DB::connection('sigh')->beginTransaction();
        try{
       // dd("holaaaaa"); 
        $est = Inventario::findOrFail($id);

        $est->idAlmacen = $request->idAlmacen;
        $est->numeroInventario = $request->numeroInventario;
        $est->FechaCierre = $request->FechaCierre;
       // $est->FechaCreacion = date('Y-m-d H:i:s', strtotime($request->FechaCreacion));;
        $est->FechaModificacion = $request->FechaModificacion;
        $est->idEstadoInventario = ($request->idEstadoInventario == 'Registrado') ? 1 : $request->idEstadoInventario;
        $est->idUsuario = $request->idUsuario;
        $est->idTipoInventario = $request->idTipoInventario;
       
        $est->save();
        DB::connection('sigh')->commit();
   
       return new InventarioResource($est);
    }catch(\Exception $e){
        DB::connection('sigh')->rollBack();
        
        return response()->json($e->getMessage(),500);
    }
    }

    // public function destroy(Inventario $est, $id)
    //  {
    //      DB::connection('sigh')->beginTransaction();
    //      try {
    //          //dd($est);
    //          $result = DB::table('sigh.dbo.farmInventario')->where('idInventario', $id);
    //          $result->delete();
    //        //4  return response()->json(['deleted' => $result]);
        

    //      } catch (\Exception $e) {
    //          DB::connection('sigh')->rollBack();
             
    //         return response()->json($e->getMessage(), 500);
    //      }
    //  } 
    public function destroy(Inventario $inventario)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $inventario->deleteData();
            //auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }
   
    private function getData() {
        $query = Inventario::query();
        return $query;
    }
}

