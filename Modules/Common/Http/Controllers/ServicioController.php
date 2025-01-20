<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Requests\ServicioRequest;
use Modules\Common\Http\Resources\ServicioResource;
use Modules\Common\Models\Servicio;

class ServicioController extends Controller
{

    public function index(Request $request)
    {
        $query =  Servicio::query()
        ->when($request->IdTipoServicio,function($query, $value){
            $query->where('IdTipoServicio',$value);
        })
        ->when($request->IdDepartamento,function($query, $value){
            $query->where('IdDepartamento',$value);
        })
        ->when($request->IdServicioCatalogo,function($query, $value){
            $query->where('IdServicioCatalogo',$value);
        })
        ->when($request->Nombre, function($query, $value){
            $query->where("Nombre", "like", "%{$value}%");
        });
        $query
            ->orderBy('IdDepartamento')
            ->orderBy('Nombre');

        $records = $query->paginate($request->itemsPerPage);
        return ServicioResource::collection($records);
    }

    public function store(ServicioRequest $request)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $turno= (new Servicio())->saveData($request);
            DB::connection('sigh')->commit();
            return new ServicioResource($turno);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function show($id)
    {
        return view('common::show');
    }

    public function update(ServicioRequest $request, Servicio $servicio)
    {
        // $data = $request->all();

        // Verifica que el valor de IdUpsHis esté presente en los datos
        // dd($data);

        DB::connection('sigh')->beginTransaction();
        try{
            $servicio->saveData($request);
            DB::connection('sigh')->commit();
            return new ServicioResource($servicio);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    public function destroy(Servicio $servicio)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $servicio->deleteData();
            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }
}
