<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
// use DepartamentoHospitalRequest;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\Support\Renderable;
use Modules\Common\Models\DepartamentoHospital;
use Modules\Common\Http\Requests\DepartamentoHospitalRequest;
use Modules\Common\Http\Resources\DepartamentoHospitalResource;


class DepartamentoHospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    // public function index()
    // {
    //     $query = DepartamentoHospital::query();
    //     $records=$query->get();
        
    //      orderBy('Nombre')
    //     ->paginate($request->itemsPerPage?? 10);
    //     return DepartamentoHospitalResource::collection($records);
    // }
            public function index(Request $request)
            {
                $query = DepartamentoHospital::query();
                $records = $query

                ->when($request->Nombre, function($q, $value){
                    $q->where("Nombre", "like", "%{$value}%");
                })
                ->orderBy('IdDepartamento')
               
                ->paginate($request->itemsPerPage ?? 10);

                return DepartamentoHospitalResource::collection($records);
            }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('programacion::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
            public function store(DepartamentoHospitalRequest $request)
            {
                DB::connection('sigh')->beginTransaction();
                try{
        // dd("hola");
        // die();
                    $nro = DB::table('sigh.dbo.DepartamentosHospital')->max('IdDepartamento');
                    $id_departamento = ($nro != null ) ? ($nro+1):1; 
                    DB::table('sigh.dbo.DepartamentosHospital')->insert([
                        'IdDepartamento'=>$id_departamento,
                        'Nombre'=>$request->Nombre
                    ]);
                    // $establecimiento= (new Establecimiento())->saveData($request);
                    //return new TurnoResource($turno);
                    // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");            
            
                    return response()->json([
                        'success' => true,
                        'status'  => 200,
                        'message'=>'Procesado correctamente',       
                    ],
                    200);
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
    public function show($id)
    {
        return view('programacion::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('programacion::edit');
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
                $est = DepartamentoHospital::findOrFail($id);
            
                $est->Nombre = $request->Nombre;
            
                $est->save();
                DB::connection('sigh')->commit();
            
            
            // return redirect ('establecimientos');
            return new DepartamentoHospitalResource($est);
            }catch(\Exception $e){
                DB::connection('sigh')->rollBack();
                
                return response()->json($e->getMessage(),500);
            }
        }
  
   
        public function destroy(DepartamentoHospital $est, $id)
        {
            DB::connection('sigh')->beginTransaction();
            try {
                //dd($est);
            $result = DB::table('sigh.dbo.DepartamentosHospital')->where('IdDepartamento', $id);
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
}
