<?php
namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;




use Modules\Farmacia\Models\Inventario;

use Modules\Common\Models\Establecimiento;



use Illuminate\Contracts\Support\Renderable;


use Modules\Common\Http\Requests\EstaRequest;
use Modules\Farmacia\Http\Requests\InventarioRequest;

use Modules\Common\Http\Resources\InventarioResource;
use Modules\Programacion\Http\Resources\TurnoResource;
use Modules\General\Http\Resources\DiagnosticoResource;
use Modules\Common\Http\Requests\EstablecimientoRequest;


class InventarioController extends Controller
{
    // public function index(Request $request)
    // {
    //     $query = $this->getData();
    //     $records = $query->paginate($request->itemsPerPage);
    //     return EstablecimientoResource::collection($records);
    // }
    public function index(Request $request)
    {
        $data = Inventario::query()
           
            ->when($request->numeroInventario, function($q, $value){
                $q->where("numeroInventario", "like", "%{$value}%");
            })
         
        //    ->where("Estado", $request->Estado)

          
          //  ->orderBy('Nombre')
            ->paginate($request->itemsPerPage?? 10);

        
        return InventarioResource::collection($data);
    }
    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(InventarioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try{
// dd("hola");
// die();
            $nro = DB::table('sigh.dbo.farmInventario');
         //   $idInventario = ($nro != null ) ? ($nro+1):1; 
            DB::table('sigh.dbo.farmInventario')->insert([
                'idInventario'=>$idInventario,
                'idAlmacen'=>$request->idAlmacen,
                'numeroInventario'=>$request->numeroInventario,
                'FechaCierre'=>$request->FechaCierre,
                'FechaCreacion'=>$request->FechaCreacion,
                'FechaModificacion'=>$request->FechaModificacion,
                'idEstadoInventario'=>$request->idEstadoInventario,
                'idUsuario'=>$request->idUsuario,
                'idTipoInventario'=>$request->idTipoInventario
            ]);
            // $establecimiento= (new Establecimiento())->saveData($request);
            //return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
       
            // return response()->json([
            //     'success' => true,
            //     'status'  => 200,
            //     'message'=>'Procesado correctamente',       
            // ],
            // 200);
            return new InventarioResource($idInventario);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            
            return response()->json($e->getMessage(),500);
        }
    }


    
  


    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    // public function show($id)
    // {
    //     return view('common::show');
    // }
     
    public function show(Establecimiento $establecimiento)
    {
        return new EstablecimientoResource($establecimiento);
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
        $est = Establecimiento::findOrFail($id);
    
        $est->Codigo = $request->Codigo;
        $est->Nombre = $request->Nombre;
        $est->Dirección = $request->Dirección;
        $est->Estado = $request->Estado;
        $est->IdDistrito = $request->IdDistrito;
        $est->IdTipo = $request->IdTipo;
        $est->IdTipoSubsector = $request->IdTipoSubsector;
    
        $est->save();
        DB::connection('sigh')->commit();
      
       
       // return redirect ('establecimientos');
       return new EstablecimientoResource($est);
    }catch(\Exception $e){
        DB::connection('sigh')->rollBack();
        
        return response()->json($e->getMessage(),500);
    }
    }
  
   


     public function destroy(Establecimiento $est, $id)
     {
         DB::connection('sigh')->beginTransaction();
         try {
             //dd($est);
           $result = DB::table('sigh.dbo.Establecimientos')->where('IdEstablecimiento', $id);
             // $result = Establecimiento::where('IdEstablecimiento', $id);
             $result->delete();
            //  return response()->json(['deleted' => $result]);
            //  $deleted = $est->deleteData();
            //  return response()->json(['deleted' => $deleted]);
            //  DB::connection('sigh')->commit();
            //  return response()->json(['deleted' => $deleted]);
         } catch (\Exception $e) {
             DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(), 500);
         }
     } 
   
    // private function getData() {
    //     $query = Establecimiento::query()->where('Estado','1') ;
    //     return $query;
    // }
}

