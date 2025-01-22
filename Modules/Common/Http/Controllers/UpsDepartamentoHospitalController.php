<?php

namespace Modules\Common\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Common\Http\Resources\UpsDepartamentoHospitalResource;
use Modules\Common\Models\UpsDepartamentoHospital;

class UpsDepartamentoHospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        $query = UpsDepartamentoHospital::query()
        ->when($request->NombreDepartamento, function ($q, $value) {
            $q->whereHas('DepartamentoHospital', function ($q) use ($value) {
                $q->where('Nombre', 'like', "%{$value}%");
            });
        })
        ->when($request->NombreUps, function ($q, $value) {
            $q->whereHas('Ups', function ($q) use ($value) {
                $q->where('Denominacion', 'like', "%{$value}%");
            });
        });
        $query->orderBy('IdDepartamentosHospital');
        $records=$query->paginate($request->itemsPerPage);
        return UpsDepartamentoHospitalResource::collection($records);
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
    public function store(Request $request)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $turno= (new UpsDepartamentoHospital())->saveData($request);
            //return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");
            DB::connection('sigh')->commit();
            return new UpsDepartamentoHospitalResource($turno);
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
    public function update(Request $request, UpsDepartamentoHospital $UpsDepartamentoHospital)
    {
        DB::connection('sigh')->beginTransaction();
        try{
            $UpsDepartamentoHospital->saveData($request);
           // return new TurnoResource($turno);
            // auditoria(ModelsTurno::tableName(), $turno->IdTurno, Auditoria::AGREGAR, "IdTurno: $turno->IdTurno");
            DB::connection('sigh')->commit();
            return new UpsDepartamentoHospitalResource($UpsDepartamentoHospital);
        }catch(\Exception $e){
            DB::connection('sigh')->rollBack();
            return response()->json($e->getMessage(),500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy(UpsDepartamentoHospital $UpsDepartamentoHospital)
    {
        DB::connection('sigh')->beginTransaction();
        try {
            $deleted = $UpsDepartamentoHospital->deleteData();
            //auditoria(Triaje::tableName(), $triaje->idAtencion, Auditoria::ELIMINAR, "IdAtencion: $triaje->idAtencion");
            // return response()->json([ 'deleted' => $deleted ]);

            DB::connection('sigh')->commit();
            return response()->json([ 'deleted' => $deleted ]);
        } catch (\Exception $e) {
            DB::connection('sigh')->rollBack();

            return response()->json($e->getMessage(), 500);
        }
    }
}
