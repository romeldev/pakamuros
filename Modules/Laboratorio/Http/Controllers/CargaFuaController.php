<?php

namespace Modules\Laboratorio\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Laboratorio\Http\Resources\CargaFuaResource;
use Modules\Laboratorio\Http\Resources\ExamenPlantillaResource;
use Modules\Laboratorio\Models\CargaFua;
use Modules\Laboratorio\Models\v1\ExamenPlantilla;

class CargaFuaController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {        
        $query=CargaFua::query()
                ->where('IdExamenPlantilla',$request->IdExamenPlantilla);
        $records=$query->paginate($request->itemsPerPage);        
        return CargaFuaResource::collection($records);
    }

    public function getExamenesPlantillas(Request $request){        
        $query=ExamenPlantilla::query()
        ->when($request->codigo,function($query,$value){
            $query->where('codigo','like',"%{$value}%");
        })
        ->when($request->Descripcion,function($query,$value){
            $query->where('Descripcion','like',"%{$value}%");
        })
        ->where('Estado','Activo');
        $records=$query->paginate($request->itemsPerPage);
        return ExamenPlantillaResource::collection($records);
    }   


    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('laboratorio::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {        
        DB::beginTransaction();
          try{
            $cargaFua=(new CargaFua())->saveData($request);
            DB::commit();  
            
            //return CargaFuaResource::collection($cargaFua);            
            return new CargaFuaResource($cargaFua);            
            
          }catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('laboratorio::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('laboratorio::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(CargaFua $cargafua)
    {        
        DB::beginTransaction();
          try{
            $deleted=$cargafua->deleteData();            
            DB::commit();            
            return response()->json([ 'deleted' => $deleted ]);                     
          }catch (\Exception $e) {
            DB::rollBack();
            return response()->json($e->getMessage(), 500);
        }
    }
}
